<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Candidate;
use App\Models\Document;
use App\Models\IntakeQuestion;
use App\Models\ProfileIntakeResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\OpenAIProfileService;
use App\Models\DocumentExtraction;
use App\Models\ProfileSection;
use App\Models\ProfileSectionContent;

class CandidateProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $profiles = Profile::with(['candidate', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $candidates = Candidate::orderBy('first_name')->get();
        $step = $request->get('step', 'candidate');
        $candidateId = $request->get('candidate_id');
        $profileId = $request->get('profile_id');
        
        // If we have a profile_id, we're continuing with an existing draft
        $profile = null;
        if ($profileId) {
            $profile = Profile::findOrFail($profileId);
            $candidateId = $profile->candidate_id;
        }
        
        // If we have a candidate_id, load the candidate
        $candidate = null;
        if ($candidateId) {
            $candidate = Candidate::findOrFail($candidateId);
        }
        
        // Load additional data based on step
        $intakeQuestions = null;
        $existingResponses = null;
        $existingDocuments = null;
        
        if ($step === 'intake' && $profile) {
            $intakeQuestions = IntakeQuestion::active()->ordered()->get();
            $existingResponses = ProfileIntakeResponse::where('profile_id', $profile->id)
                ->get()
                ->keyBy('intake_question_id');
        }
        
        if (in_array($step, ['documents', 'generation']) && $profile) {
            $existingDocuments = Document::where('candidate_id', $profile->candidate_id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        return view('profiles.create', compact(
            'candidates', 
            'step', 
            'candidate', 
            'profile', 
            'intakeQuestions', 
            'existingResponses', 
            'existingDocuments'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $step = $request->input('step', 'candidate');
        
        switch ($step) {
            case 'candidate':
                return $this->handleCandidateStep($request);
            case 'documents':
                return $this->handleDocumentsStep($request);
            case 'intake':
                return $this->handleIntakeStep($request);
            case 'generation':
                return $this->handleGenerationStep($request);
            default:
                return $this->handleCandidateStep($request);
        }
    }
    
    /**
     * Handle candidate selection step.
     */
    private function handleCandidateStep(Request $request): RedirectResponse
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'template_type' => 'required|in:comprehensive',
            'name' => 'required|string|max:255',
        ]);
        
        // Create a draft profile
        $profile = Profile::create([
            'candidate_id' => $request->candidate_id,
            'name' => $request->name,
            'template_type' => $request->template_type,
            'generation_status' => 'draft',
            'content' => $this->getDefaultContent($request->template_type),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.create', ['step' => 'documents', 'profile_id' => $profile->id])
            ->with('success', 'Profile started! Now let\'s upload any relevant documents.');
    }
    
    /**
     * Handle intake questions step.
     */
    private function handleIntakeStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        
        // Check if user wants to skip this step
        if ($request->has('skip_intake')) {
            return redirect()
                ->route('profiles.create', ['step' => 'generation', 'profile_id' => $profile->id])
                ->with('success', 'Skipped intake questions. Ready to generate profile with available data.');
        }
        
        // Get all active intake questions
        $intakeQuestions = IntakeQuestion::active()->get();
        
        $answeredCount = 0;
        
        // Only validate and save if user chose to fill out intake questions
        if ($request->has('fill_intake')) {
            // Save responses to the database
            foreach ($intakeQuestions as $question) {
                $responseValue = $request->input('question_' . $question->id);
                
                if ($responseValue !== null && $responseValue !== '') {
                    ProfileIntakeResponse::updateOrCreate(
                        [
                            'profile_id' => $profile->id,
                            'intake_question_id' => $question->id,
                        ],
                        [
                            'response' => $responseValue,
                        ]
                    );
                    $answeredCount++;
                }
            }
            
            $message = $answeredCount > 0 
                ? "Intake questions completed! Ready to generate your comprehensive profile."
                : "Intake step completed. Ready to generate profile with available data.";
        } else {
            // This shouldn't happen with the new UI, but handle gracefully
            $message = "Ready to generate profile with available data.";
        }
        
        return redirect()
            ->route('profiles.create', ['step' => 'generation', 'profile_id' => $profile->id])
            ->with('success', $message);
    }
    
    /**
     * Handle documents upload step.
     */
    private function handleDocumentsStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        
        // Check if user wants to skip this step
        if ($request->has('skip_documents')) {
            return redirect()
                ->route('profiles.create', ['step' => 'intake', 'profile_id' => $profile->id])
                ->with('success', 'Skipped document upload. Let\'s continue with intake questions.');
        }
        
        // Validate file uploads
        $request->validate([
            'linkedin_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // 10MB max
        ]);
        
        $uploadedCount = 0;
        
        // Handle LinkedIn PDF upload
        if ($request->hasFile('linkedin_pdf')) {
            $this->storeDocument($request->file('linkedin_pdf'), $profile, 'linkedin');
            $uploadedCount++;
        }
        
        // Handle Resume upload
        if ($request->hasFile('resume')) {
            $this->storeDocument($request->file('resume'), $profile, 'resume');
            $uploadedCount++;
        }
        
        $message = $uploadedCount > 0 
            ? "Documents uploaded successfully! Now let's continue with intake questions."
            : "No documents uploaded. Let's continue with intake questions.";
        
        return redirect()
            ->route('profiles.create', ['step' => 'intake', 'profile_id' => $profile->id])
            ->with('success', $message);
    }
    
    /**
     * Store an uploaded document.
     */
    private function storeDocument($file, $profile, $type): Document
    {
        // Store file with unique name
        $filename = time() . '_' . $type . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('documents', $filename, 'public');
        
        // Create document record
        $document = Document::create([
            'candidate_id' => $profile->candidate_id,
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'type' => $type,
            'uploaded_by' => Auth::id(),
        ]);
        
        // Track this document as a source for the profile
        $sourceDocuments = $profile->source_documents ?? [];
        if (!in_array($document->id, $sourceDocuments)) {
            $sourceDocuments[] = $document->id;
            $profile->update(['source_documents' => $sourceDocuments]);
        }
        
        return $document;
    }
    
    /**
     * Handle profile generation step.
     */
    private function handleGenerationStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        
        // Mark as generating
        $profile->update([
            'generation_status' => 'generating',
            'updated_by' => Auth::id(),
        ]);
        
        // For now, simulate generation by populating with sample data
        // In the future, this would integrate with AI services
        $generatedContent = $this->generateProfileContent($profile);
        
        $profile->update([
            'content' => $generatedContent,
            'generation_status' => 'generated',
            'generated_at' => now(),
            'generation_sources' => $this->getGenerationSources($profile),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.show', $profile)
            ->with('success', 'Profile generated successfully! You can now edit individual sections.');
    }
    
    /**
     * Get default content structure for profile template.
     */
    private function getDefaultContent(string $templateType): array
    {
        // Comprehensive profile includes all sections
        return [
            'personal_summary' => '',
            'key_skills' => '',
            'experience_highlights' => '',
            'education' => '',
            'contact_preferences' => '',
            'career_objectives' => '',
            'achievements' => '',
            'certifications' => '',
            'additional_information' => '',
        ];
    }
    
    /**
     * Get intake questions structure.
     */
    private function getIntakeQuestions(): array
    {
        return [
            'candidate_name' => 'Candidate name:',
            'motivation' => 'Motivation for making a change:',
            'currently_working' => 'Currently working?',
            'what_you_want' => 'What do you want that you don\'t have?:',
            'relocation_commute' => 'Relocation/Commute:',
            'salary_expectations' => 'Realistic Salary Expectations:',
            'salary_range' => 'Keep the lights on to Running Toward Range:',
            'benefits_needs' => 'Benefits needs:',
            'unique_accomplishment' => 'Unique Accomplishment/Sell Yourself:',
            'interview_availability' => 'Interview availability:',
            'company_knowledge' => 'If about a specific role: Do they know of the company, have they applied in the last 12 months?',
            'current_offers' => 'Any current offers or late stage interviews:',
            'target_companies' => 'Companies to target:',
            'target_roles' => 'Roles to target:',
            'three_year_goals' => '3 Year Goals:',
            'computer_skills' => 'Computer/Other Skills or Certifications:',
            'language_skills' => 'Language Skills:',
        ];
    }
    
    /**
     * Generate profile content from intake data and documents.
     */
    private function generateProfileContent(Profile $profile): array
    {
        // For now, return a sample generated profile based on the provided example
        // In the future, this would use AI to generate content from intake data and documents
        $content = $this->getDefaultContent($profile->template_type);
        
        // Populate with intake data where applicable
        $intake = $profile->intake_data ?? [];
        
        if (!empty($intake['candidate_name'])) {
            $content['personal_summary'] = "Professional with strong motivation: " . ($intake['motivation'] ?? 'Seeking new opportunities for growth and development.');
        }
        
        if (!empty($intake['unique_accomplishment'])) {
            $content['key_skills'] = $intake['unique_accomplishment'];
        }
        
        if (!empty($intake['computer_skills'])) {
            $content['certifications'] = $intake['computer_skills'];
        }
        
        return $content;
    }
    
    /**
     * Get generation sources for tracking.
     */
    private function getGenerationSources(Profile $profile): array
    {
        $sources = ['intake'];
        
        if (!empty($profile->source_documents)) {
            $documents = Document::whereIn('id', $profile->source_documents)->get();
            foreach ($documents as $doc) {
                if (!in_array($doc->type, $sources)) {
                    $sources[] = $doc->type;
                }
            }
        }
        
        return $sources;
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile): View
    {
        $profile->load(['candidate', 'creator']);
        
        // Load source documents if any
        $sourceDocuments = [];
        if (!empty($profile->source_documents)) {
            $sourceDocuments = Document::whereIn('id', $profile->source_documents)->get();
        }
        
        return view('profiles.show', compact('profile', 'sourceDocuments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile): View
    {
        $candidates = Candidate::orderBy('first_name')->get();
        return view('profiles.edit', compact('profile', 'candidates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'template_type' => 'required|in:comprehensive',
        ]);

        $content = [];
        $templateFields = ['personal_summary', 'key_skills', 'experience_highlights', 'education', 'contact_preferences', 'career_objectives', 'achievements', 'certifications', 'additional_information'];

        foreach ($templateFields as $field) {
            $content[$field] = $request->input($field, '');
        }

        $profile->update([
            'name' => $request->name,
            'template_type' => $request->template_type,
            'content' => $content,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('profiles.show', $profile)->with('success', 'Profile updated successfully.');
    }
    


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile): RedirectResponse
    {
        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }

    /**
     * Generate profile content using OpenAI.
     */
    public function generateProfile(Profile $profile)
    {
        try {
            // Generate profile sections - use all comprehensive sections
            $profileSections = ProfileSection::forTemplate('comprehensive')
                ->ordered()
                ->get();
                
            foreach ($profileSections as $section) {
                $this->generateSectionContent($profile, $section);
            }
            
            // Update profile generation timestamp
            $profile->update([
                'generated_at' => now(),
                'generation_status' => 'generated',
            ]);
            
            return response()->json(['success' => true, 'message' => 'Profile generated successfully']);
            
        } catch (\Exception $e) {
            Log::error('Profile generation failed', [
                'profile_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Regenerate a specific section.
     */
    public function regenerateSection(Profile $profile, ProfileSection $section)
    {
        try {
            $this->generateSectionContent($profile, $section);
            
            return response()->json(['success' => true, 'message' => 'Section regenerated successfully']);
            
        } catch (\Exception $e) {
            Log::error('Section regeneration failed', [
                'profile_id' => $profile->id,
                'section_id' => $section->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Update section content manually.
     */
    public function updateSection(Profile $profile, ProfileSection $section, Request $request)
    {
        try {
            $request->validate([
                'content' => 'required|string',
            ]);
            
            $sectionContent = ProfileSectionContent::updateOrCreate(
                [
                    'profile_id' => $profile->id,
                    'profile_section_id' => $section->id,
                ],
                [
                    'content' => $request->content,
                    'is_manually_edited' => true,
                ]
            );
            
            return response()->json(['success' => true, 'message' => 'Section updated successfully']);
            
        } catch (\Exception $e) {
            Log::error('Section update failed', [
                'profile_id' => $profile->id,
                'section_id' => $section->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Finalize profile.
     */
    public function finalizeProfile(Profile $profile)
    {
        try {
            $profile->update([
                'generation_status' => 'complete',
                'finalized_at' => now(),
                'finalized_by' => Auth::id(),
            ]);
            
            return response()->json(['success' => true, 'message' => 'Profile finalized successfully']);
            
        } catch (\Exception $e) {
            Log::error('Profile finalization failed', [
                'profile_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Generate content for a specific section.
     */
    private function generateSectionContent(Profile $profile, ProfileSection $section)
    {
        try {
            $openAIService = app(OpenAIProfileService::class);
            
            // Use the service's regenerateSection method which handles everything
            $result = $openAIService->regenerateSection($profile, $section);
            
            // The regenerateSection method returns the ProfileSectionContent model
            // and handles saving to the database, so we don't need to do anything else
            
        } catch (\Exception $e) {
            Log::warning('Section generation failed, using fallback', [
                'profile_id' => $profile->id,
                'section_id' => $section->id,
                'error' => $e->getMessage()
            ]);
            
            // Generate fallback content
            $contextData = $this->getBasicContextData($profile);
            $content = $this->getFallbackContent($section, $contextData);
            
            // Store the fallback content manually since the service failed
            ProfileSectionContent::updateOrCreate(
                [
                    'profile_id' => $profile->id,
                    'profile_section_id' => $section->id,
                ],
                [
                    'content' => $content,
                    'ai_generated_content' => $content,
                    'last_generated_at' => now(),
                    'generation_metadata' => [
                        'ai_model' => 'fallback',
                        'tokens_used' => 0,
                        'cost' => 0,
                        'processing_time_ms' => 0,
                        'generated_by' => Auth::id(),
                    ],
                ]
            );
        }
    }
    
    /**
     * Get basic context data for fallback generation
     */
    private function getBasicContextData(Profile $profile): array
    {
        return [
            'candidate' => [
                'name' => $profile->candidate->first_name . ' ' . $profile->candidate->last_name,
                'email' => $profile->candidate->email,
                'phone' => $profile->candidate->phone,
            ],
        ];
    }
    
    /**
     * Get fallback content when AI generation fails
     */
    private function getFallbackContent(ProfileSection $section, array $contextData): string
    {
        $candidateName = $contextData['candidate']['name'] ?? 'Candidate';
        
        return match($section->key) {
            'personal_summary' => "Professional summary for {$candidateName}. [To be completed based on candidate interview and document review]",
            'key_skills' => "Key skills and expertise for {$candidateName}. [To be detailed based on experience and qualifications]",
            'experience_highlights' => "Notable experience and achievements for {$candidateName}. [To be expanded with specific examples]",
            'education' => "Educational background for {$candidateName}. [To be completed with degrees and certifications]",
            'contact_preferences' => "Contact information and availability preferences for {$candidateName}.",
            'career_objectives' => "Career goals and objectives for {$candidateName}. [To be detailed based on candidate discussion]",
            'achievements' => "Key achievements and recognition for {$candidateName}. [To be specified with measurable results]",
            'certifications' => "Professional certifications and licenses for {$candidateName}. [To be listed with current status]",
            'additional_information' => "Additional relevant information for {$candidateName}. [To be added as needed]",
            default => "Content for {$section->title} section. [To be completed]"
        };
    }
    
    /**
     * Get the color for a template type.
     */
    public static function getTemplateColor(string $templateType): string
    {
        return match($templateType) {
            'comprehensive' => 'blue',
            'brief' => 'green', 
            'detailed' => 'purple',
            default => 'gray'
        };
    }
    
    /**
     * Get the available template options.
     */
    public static function getTemplateOptions(): array
    {
        return [
            'comprehensive' => 'Comprehensive Profile',
            'brief' => 'Brief Profile',
            'detailed' => 'Detailed Profile'
        ];
    }

    /**
     * Generate an AI tip for a specific intake question for this profile.
     */
    public function getAITip(Profile $profile, IntakeQuestion $question)
    {
        try {
            $openAIService = app(\App\Services\OpenAIProfileService::class);
            $tip = $openAIService->generateIntakeTip($question, $profile->candidate, $profile);
            return response()->json(['success' => true, 'tip' => $tip]);
        } catch (\Exception $e) {
            \Log::error('Failed to generate AI tip', [
                'profile_id' => $profile->id,
                'question_id' => $question->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to generate tip.'], 500);
        }
    }
} 