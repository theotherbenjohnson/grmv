<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\IntakeCall;
use App\Models\IntakeQuestion;
use App\Models\Profile;
use App\Models\ProfileIntakeResponse;
use App\Services\IntakeCoachingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class IntakeCallController extends Controller
{
    protected IntakeCoachingService $coachingService;

    public function __construct(IntakeCoachingService $coachingService)
    {
        $this->coachingService = $coachingService;
    }

    /**
     * Display a listing of intake calls.
     */
    public function index(): View
    {
        $calls = IntakeCall::with(['candidate', 'profile', 'recruiter'])
            ->forRecruiter(Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('intake-calls.index', compact('calls'));
    }

    /**
     * Start a new intake call for a candidate.
     */
    public function startForCandidate(Candidate $candidate): RedirectResponse
    {
        // Check if there's already an active call for this candidate
        $activeCall = $candidate->intakeCalls()
            ->active()
            ->forRecruiter(Auth::id())
            ->first();

        if ($activeCall) {
            return redirect()->route('intake-calls.show', $activeCall)
                ->with('info', 'Resuming existing intake call for ' . $candidate->full_name);
        }

        // Create new intake call
        $call = IntakeCall::create([
            'candidate_id' => $candidate->id,
            'recruiter_id' => Auth::id(),
            'status' => 'not_started',
        ]);

        return redirect()->route('intake-calls.show', $call)
            ->with('success', 'Started new intake call for ' . $candidate->full_name);
    }

    /**
     * Start a new intake call for a profile.
     */
    public function startForProfile(Profile $profile): RedirectResponse
    {
        // Check if there's already an active call for this profile
        $activeCall = $profile->intakeCalls()
            ->active()
            ->forRecruiter(Auth::id())
            ->first();

        if ($activeCall) {
            return redirect()->route('intake-calls.show', $activeCall)
                ->with('info', 'Resuming existing intake call for profile');
        }

        // Create new intake call
        $call = IntakeCall::create([
            'candidate_id' => $profile->candidate_id,
            'profile_id' => $profile->id,
            'recruiter_id' => Auth::id(),
            'status' => 'not_started',
        ]);

        return redirect()->route('intake-calls.show', $call)
            ->with('success', 'Started new intake call for profile');
    }

    /**
     * Display the intake call interface.
     */
    public function show(IntakeCall $call): View
    {
        $call->load(['candidate', 'profile', 'recruiter']);
        
        // Get all questions and current progress
        $questions = IntakeQuestion::active()->ordered()->get();
        $currentQuestion = $call->getCurrentQuestion();
        
        // If no current question set, start with first question
        if (!$currentQuestion && $questions->isNotEmpty()) {
            $call->update([
                'current_question_state' => [
                    'current_index' => 0,
                    'last_updated' => now()->toISOString(),
                ]
            ]);
            $currentQuestion = $questions->first();
        }

        // Get existing responses for this call/profile
        $existingResponses = [];
        if ($call->profile_id) {
            $existingResponses = ProfileIntakeResponse::where('profile_id', $call->profile_id)
                ->join('intake_questions', 'profile_intake_responses.intake_question_id', '=', 'intake_questions.id')
                ->pluck('profile_intake_responses.response', 'intake_questions.key')
                ->toArray();
        }

        return view('intake-calls.show', compact('call', 'questions', 'currentQuestion', 'existingResponses'));
    }

    /**
     * Start or resume the intake call.
     */
    public function start(IntakeCall $call): JsonResponse
    {
        try {
            if ($call->status === 'not_started') {
                $call->start();
                $message = 'Intake call started successfully';
            } elseif ($call->status === 'paused') {
                $call->resume();
                $message = 'Intake call resumed successfully';
            } else {
                return response()->json(['success' => false, 'message' => 'Call cannot be started in current status']);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $call->getStatusName(),
                'duration' => $call->calculateDuration(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to start intake call', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to start call'], 500);
        }
    }

    /**
     * Pause the intake call.
     */
    public function pause(IntakeCall $call): JsonResponse
    {
        try {
            $call->pause();

            return response()->json([
                'success' => true,
                'message' => 'Intake call paused successfully',
                'status' => $call->getStatusName(),
                'duration' => $call->calculateDuration(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to pause intake call', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to pause call'], 500);
        }
    }

    /**
     * Save a response during the call.
     */
    public function saveResponse(IntakeCall $call, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'question_id' => 'required|exists:intake_questions,id',
                'response' => 'required|string',
            ]);

            // Ensure we have a profile to save responses to
            if (!$call->profile_id) {
                // Create a profile for this candidate if needed
                $profile = Profile::create([
                    'candidate_id' => $call->candidate_id,
                    'name' => $call->candidate->full_name . ' - Professional Profile',
                    'template_type' => 'comprehensive',
                    'generation_status' => 'draft',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                
                $call->update(['profile_id' => $profile->id]);
            }

            // Save or update the response
            ProfileIntakeResponse::updateOrCreate(
                [
                    'profile_id' => $call->profile_id,
                    'intake_question_id' => $request->question_id,
                ],
                [
                    'response' => $request->response,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Response saved successfully',
                'auto_saved' => true,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save intake response', [
                'call_id' => $call->id,
                'question_id' => $request->question_id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to save response'], 500);
        }
    }

    /**
     * Move to the next question.
     */
    public function nextQuestion(IntakeCall $call): JsonResponse
    {
        try {
            $hasNext = $call->moveToNextQuestion();
            
            if ($hasNext) {
                $currentQuestion = $call->getCurrentQuestion();
                return response()->json([
                    'success' => true,
                    'current_question' => $currentQuestion,
                    'question_number' => $call->getCurrentQuestionNumber(),
                    'progress' => $call->getProgressPercentage(),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No more questions available',
                    'at_end' => true,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to move to next question', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to navigate questions'], 500);
        }
    }

    /**
     * Move to the previous question.
     */
    public function previousQuestion(IntakeCall $call): JsonResponse
    {
        try {
            $hasPrevious = $call->moveToPreviousQuestion();
            
            if ($hasPrevious) {
                $currentQuestion = $call->getCurrentQuestion();
                return response()->json([
                    'success' => true,
                    'current_question' => $currentQuestion,
                    'question_number' => $call->getCurrentQuestionNumber(),
                    'progress' => $call->getProgressPercentage(),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Already at first question',
                    'at_beginning' => true,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to move to previous question', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to navigate questions'], 500);
        }
    }

    /**
     * Get AI coaching tips for a question.
     */
    public function getAITips(IntakeCall $call, IntakeQuestion $question): JsonResponse
    {
        try {
            // Ensure relations are loaded for the service
            $call->load(['candidate', 'profile.sections']);
            
            $tips = $this->coachingService->generateCoachingTips($question, $call->candidate, $call->profile);
            
            // Log the usage of the AI tip feature
            $call->increment('ai_tips_used');
            
            $history = $call->ai_coaching_history ?? [];
            $history[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'timestamp' => now()->toIso8601String(),
            ];
            $call->update(['ai_coaching_history' => $history]);

            return response()->json([
                'success' => true,
                'tips' => $tips,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get AI coaching tips', [
                'call_id' => $call->id,
                'question_id' => $question->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to retrieve AI coaching tips.'], 500);
        }
    }

    /**
     * Complete the intake call.
     */
    public function complete(IntakeCall $call, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'completion_status' => 'required|in:full,partial,interrupted',
                'call_notes' => 'nullable|string',
                'follow_up_required' => 'boolean',
                'follow_up_date' => 'nullable|date',
                'follow_up_notes' => 'nullable|string',
            ]);

            DB::transaction(function () use ($call, $request) {
                // Update call notes and follow-up info
                $call->update([
                    'call_notes' => $request->call_notes,
                    'follow_up_required' => $request->boolean('follow_up_required'),
                    'follow_up_date' => $request->follow_up_date,
                    'follow_up_notes' => $request->follow_up_notes,
                ]);

                // Complete the call
                $call->complete($request->completion_status);
            });

            return response()->json([
                'success' => true,
                'message' => 'Intake call completed successfully',
                'status' => $call->getStatusName(),
                'duration' => $call->calculateDuration(),
                'redirect_url' => $call->profile_id 
                    ? route('profiles.show', $call->profile_id)
                    : route('candidates.show', $call->candidate_id),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to complete intake call', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to complete call'], 500);
        }
    }

    /**
     * Cancel the intake call.
     */
    public function cancel(IntakeCall $call, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'reason' => 'required|string',
            ]);

            $call->update([
                'call_notes' => $request->reason,
            ]);

            $call->cancel();

            return response()->json([
                'success' => true,
                'message' => 'Intake call cancelled',
                'status' => $call->getStatusName(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to cancel intake call', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to cancel call'], 500);
        }
    }

    /**
     * Update call notes during the call.
     */
    public function updateNotes(IntakeCall $call, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'notes' => 'required|string',
                'type' => 'required|in:call_notes,recruiter_observations',
            ]);

            $call->update([
                $request->type => $request->notes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notes updated successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update call notes', [
                'call_id' => $call->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to update notes'], 500);
        }
    }
}
