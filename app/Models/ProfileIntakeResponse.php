<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileIntakeResponse extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'profile_id',
        'intake_question_id',
        'response',
    ];
    
    /**
     * Get the profile this response belongs to.
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
    
    /**
     * Get the intake question this response answers.
     */
    public function intakeQuestion(): BelongsTo
    {
        return $this->belongsTo(IntakeQuestion::class);
    }
    
    /**
     * Check if this response has content.
     */
    public function hasResponse(): bool
    {
        return !empty(trim($this->response));
    }
    
    /**
     * Get the response text.
     */
    public function getResponseText(): string
    {
        return $this->response ?? '';
    }
    
    /**
     * Get the question key for this response.
     */
    public function getQuestionKey(): string
    {
        return $this->intakeQuestion->key ?? '';
    }
    
    /**
     * Get the question text for this response.
     */
    public function getQuestionText(): string
    {
        return $this->intakeQuestion->question_text ?? '';
    }
} 