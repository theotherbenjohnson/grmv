<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class IntakeCall extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'profile_id',
        'recruiter_id',
        'status',
        'started_at',
        'paused_at',
        'completed_at',
        'duration_minutes',
        'call_notes',
        'recruiter_observations',
        'current_question_state',
        'follow_up_required',
        'follow_up_date',
        'follow_up_notes',
        'ai_tips_used',
        'ai_coaching_history',
        'questions_completed',
        'total_questions',
        'completion_status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'paused_at' => 'datetime',
        'completed_at' => 'datetime',
        'follow_up_date' => 'datetime',
        'follow_up_required' => 'boolean',
        'current_question_state' => 'array',
        'ai_coaching_history' => 'array',
        'ai_tips_used' => 'integer',
        'questions_completed' => 'integer',
        'total_questions' => 'integer',
    ];

    /**
     * Relationships
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function recruiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    /**
     * Status management methods
     */
    public function start(): void
    {
        $this->update([
            'status' => 'in_progress',
            'started_at' => now(),
            'total_questions' => IntakeQuestion::active()->count(),
        ]);
    }

    public function pause(): void
    {
        $this->update([
            'status' => 'paused',
            'paused_at' => now(),
            'duration_minutes' => $this->calculateDuration(),
        ]);
    }

    public function resume(): void
    {
        $this->update([
            'status' => 'in_progress',
            'paused_at' => null,
        ]);
    }

    public function complete(string $completionStatus = 'full'): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completion_status' => $completionStatus,
            'duration_minutes' => $this->calculateDuration(),
        ]);

        // Update candidate status if this is their first completed intake
        if ($this->candidate->status === 'new_lead') {
            $this->candidate->update(['status' => 'intake_complete']);
        }
    }

    public function cancel(): void
    {
        $this->update([
            'status' => 'cancelled',
            'completion_status' => 'interrupted',
            'duration_minutes' => $this->calculateDuration(),
        ]);
    }

    /**
     * Progress tracking
     */
    public function getCurrentQuestion(): ?IntakeQuestion
    {
        $state = $this->current_question_state ?? [];
        $currentIndex = $state['current_index'] ?? 0;
        
        $questions = IntakeQuestion::active()->ordered()->get();
        return $questions->get($currentIndex);
    }

    public function moveToNextQuestion(): bool
    {
        $state = $this->current_question_state ?? ['current_index' => 0];
        $currentIndex = $state['current_index'] ?? 0;
        $totalQuestions = IntakeQuestion::active()->count();
        
        if ($currentIndex < $totalQuestions - 1) {
            $this->update([
                'current_question_state' => [
                    'current_index' => $currentIndex + 1,
                    'last_updated' => now()->toISOString(),
                ],
                'questions_completed' => $currentIndex + 1,
            ]);
            return true;
        }
        
        return false;
    }

    public function moveToPreviousQuestion(): bool
    {
        $state = $this->current_question_state ?? ['current_index' => 0];
        $currentIndex = $state['current_index'] ?? 0;
        
        if ($currentIndex > 0) {
            $this->update([
                'current_question_state' => [
                    'current_index' => $currentIndex - 1,
                    'last_updated' => now()->toISOString(),
                ],
            ]);
            return true;
        }
        
        return false;
    }

    /**
     * AI coaching tracking
     */
    public function recordAITipUsed(string $questionKey, string $tipType, string $tipContent): void
    {
        $history = $this->ai_coaching_history ?? [];
        $history[] = [
            'question_key' => $questionKey,
            'tip_type' => $tipType,
            'tip_content' => $tipContent,
            'used_at' => now()->toISOString(),
        ];

        $this->update([
            'ai_coaching_history' => $history,
            'ai_tips_used' => $this->ai_tips_used + 1,
        ]);
    }

    /**
     * Helper methods
     */
    public function calculateDuration(): int
    {
        if (!$this->started_at) {
            return 0;
        }

        $endTime = $this->completed_at ?? now();
        $pausedTime = 0;

        // Calculate paused time if applicable
        if ($this->paused_at && !$this->completed_at) {
            $pausedTime = $this->paused_at->diffInMinutes($this->started_at);
        }

        return max(0, $endTime->diffInMinutes($this->started_at) - $pausedTime);
    }

    public function getProgressPercentage(): float
    {
        if (!$this->total_questions || $this->total_questions == 0) {
            return 0;
        }
        
        return min(100, round(($this->questions_completed / $this->total_questions) * 100, 1));
    }

    public function getCurrentQuestionNumber(): int
    {
        $state = $this->current_question_state ?? [];
        return ($state['current_index'] ?? 0) + 1;
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function canBeResumed(): bool
    {
        return in_array($this->status, ['paused', 'not_started']);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['in_progress', 'paused']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForRecruiter($query, $recruiterId)
    {
        return $query->where('recruiter_id', $recruiterId);
    }

    public function scopeRequiringFollowUp($query)
    {
        return $query->where('follow_up_required', true)
                    ->whereNull('follow_up_date')
                    ->orWhere('follow_up_date', '<=', now());
    }

    /**
     * Get the status badge color for display.
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'not_started' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
            'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
            'paused' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
        };
    }

    /**
     * Get the status display name.
     */
    public function getStatusName(): string
    {
        return match($this->status) {
            'not_started' => 'Not Started',
            'in_progress' => 'In Progress',
            'paused' => 'Paused',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
