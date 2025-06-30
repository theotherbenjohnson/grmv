<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Document;
use App\Models\DocumentExtraction;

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
        'generated_at',
        'generation_sources',
        'source_documents',
        'html_content',
        'settings',
        'created_by',
        'updated_by',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'generated_at' => 'datetime',
        'generation_sources' => 'array',
        'source_documents' => 'array',
        'settings' => 'array',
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
     * Get the intake responses for this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function intakeResponses()
    {
        return $this->hasMany(ProfileIntakeResponse::class);
    }
    
    /**
     * Get the section contents for this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sectionContents(): HasMany
    {
        return $this->hasMany(ProfileSectionContent::class);
    }
    
    /**
     * Get the source documents for this profile through the candidate.
     */
    public function sourceDocuments()
    {
        return $this->candidate->documents();
    }
    
    /**
     * Get the document extractions for this profile through the candidate's documents.
     */
    public function documentExtractions()
    {
        return $this->hasManyThrough(
            DocumentExtraction::class,
            Document::class,
            'candidate_id', // Foreign key on documents table (relates to candidate)
            'document_id',  // Foreign key on document_extractions table
            'candidate_id', // Local key on profiles table (candidate_id)
            'id'            // Local key on documents table
        );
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
     * Get the intake calls for this profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function intakeCalls(): HasMany
    {
        return $this->hasMany(IntakeCall::class);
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
    
    /**
     * Get intake responses as key-value array.
     *
     * @return array
     */
    public function getIntakeDataAttribute(): array
    {
        return $this->intakeResponses()
            ->join('intake_questions', 'profile_intake_responses.intake_question_id', '=', 'intake_questions.id')
            ->pluck('profile_intake_responses.response', 'intake_questions.key')
            ->toArray();
    }
    
    /**
     * Get section content as key-value array.
     *
     * @return array
     */
    public function getContentAttribute(): array
    {
        return $this->sectionContents()
            ->join('profile_sections', 'profile_section_contents.profile_section_id', '=', 'profile_sections.id')
            ->pluck('profile_section_contents.content', 'profile_sections.key')
            ->toArray();
    }
    
    /**
     * Get sections for this profile's template type.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAvailableSections()
    {
        return ProfileSection::forTemplate($this->template_type)->ordered()->get();
    }
    
    /**
     * Get the content for a specific section.
     *
     * @param string $sectionKey
     * @return ProfileSectionContent|null
     */
    public function getSectionContent(string $sectionKey): ?ProfileSectionContent
    {
        $section = ProfileSection::where('key', $sectionKey)->first();
        
        if (!$section) {
            return null;
        }
        
        return $this->sectionContents()
            ->where('profile_section_id', $section->id)
            ->first();
    }
    
    /**
     * Check if profile has any content.
     *
     * @return bool
     */
    public function hasContent(): bool
    {
        return $this->sectionContents()->count() > 0;
    }
    
    /**
     * Check if profile has intake responses.
     *
     * @return bool
     */
    public function hasIntakeData(): bool
    {
        return $this->intakeResponses()->count() > 0;
    }
    
    /**
     * Get completion percentage based on required sections.
     *
     * @return int
     */
    public function getCompletionPercentage(): int
    {
        $availableSections = $this->getAvailableSections();
        $requiredSections = $availableSections->where('is_required', true);
        
        if ($requiredSections->count() === 0) {
            return 100;
        }
        
        $completedSections = $this->sectionContents()
            ->whereIn('profile_section_id', $requiredSections->pluck('id'))
            ->whereNotNull('content')
            ->where('content', '!=', '')
            ->count();
        
        return round(($completedSections / $requiredSections->count()) * 100);
    }
}
