<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'candidate_id',
        'name',
        'template_type',
        'generation_status',
        'content',
        'intake_data',
        'html_content',
        'settings',
        'generated_at',
        'generation_sources',
        'source_documents',
        'created_by',
        'updated_by',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'content' => 'array',
        'intake_data' => 'array',
        'settings' => 'array',
        'generated_at' => 'datetime',
        'generation_sources' => 'array',
        'source_documents' => 'array',
    ];
    
    /**
     * Get the candidate this profile belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
    
    /**
     * Get the documents used for this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sourceDocuments(): HasMany
    {
        if (empty($this->source_documents)) {
            return new \Illuminate\Database\Eloquent\Collection();
        }
        
        return Document::whereIn('id', $this->source_documents);
    }
    
    /**
     * Get the user who created this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get the user who last updated this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    /**
     * Check if this profile uses the brief template.
     *
     * @return bool
     */
    public function isBrief(): bool
    {
        return $this->template_type === 'brief';
    }
    
    /**
     * Check if this profile uses the detailed template.
     *
     * @return bool
     */
    public function isDetailed(): bool
    {
        return $this->template_type === 'detailed';
    }
    
    /**
     * Check if this profile is in draft status.
     *
     * @return bool
     */
    public function isDraft(): bool
    {
        return $this->generation_status === 'draft';
    }
    
    /**
     * Check if this profile is generated.
     *
     * @return bool
     */
    public function isGenerated(): bool
    {
        return $this->generation_status === 'generated';
    }
    
    /**
     * Check if this profile is currently being generated.
     *
     * @return bool
     */
    public function isGenerating(): bool
    {
        return $this->generation_status === 'generating';
    }
    
    /**
     * Get the intake call questions with their answers.
     *
     * @return array
     */
    public function getIntakeQuestionsAttribute(): array
    {
        return $this->intake_data ?? [];
    }
    
    /**
     * Get status badge color based on generation status.
     *
     * @return string
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->generation_status) {
            'draft' => 'gray',
            'generating' => 'yellow',
            'generated' => 'green',
            'manual' => 'blue',
            default => 'gray'
        };
    }
    
    /**
     * Get formatted status text.
     *
     * @return string
     */
    public function getStatusTextAttribute(): string
    {
        return match($this->generation_status) {
            'draft' => 'Draft',
            'generating' => 'Generating...',
            'generated' => 'Generated',
            'manual' => 'Manual',
            default => 'Unknown'
        };
    }
}
