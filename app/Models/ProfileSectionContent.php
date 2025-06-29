<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileSectionContent extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'profile_id',
        'profile_section_id',
        'content',
        'ai_generated_content',
        'is_manually_edited',
        'last_generated_at',
        'generation_metadata',
    ];
    
    protected $casts = [
        'is_manually_edited' => 'boolean',
        'last_generated_at' => 'datetime',
        'generation_metadata' => 'array',
    ];
    
    /**
     * Get the profile this content belongs to.
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
    
    /**
     * Get the profile section this content belongs to.
     */
    public function profileSection(): BelongsTo
    {
        return $this->belongsTo(ProfileSection::class);
    }
    
    /**
     * Check if this content has been manually edited.
     */
    public function isManuallyEdited(): bool
    {
        return $this->is_manually_edited;
    }
    
    /**
     * Check if this content was AI generated.
     */
    public function isAiGenerated(): bool
    {
        return !empty($this->ai_generated_content);
    }
    
    /**
     * Check if content has been modified since AI generation.
     */
    public function hasBeenModified(): bool
    {
        return $this->isAiGenerated() && $this->content !== $this->ai_generated_content;
    }
    
    /**
     * Mark content as manually edited.
     */
    public function markAsEdited(): void
    {
        $this->update(['is_manually_edited' => true]);
    }
    
    /**
     * Get the content to display (current content).
     */
    public function getDisplayContent(): string
    {
        return $this->content ?? '';
    }
    
    /**
     * Get the original AI generated content.
     */
    public function getOriginalContent(): string
    {
        return $this->ai_generated_content ?? '';
    }
} 