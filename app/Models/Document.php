<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'candidate_id',
        'type',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'extracted_data',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'extracted_data' => 'array',
    ];
    
    /**
     * Get the candidate this document belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
    
    /**
     * Get the extractions for this document.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function extractions(): HasMany
    {
        return $this->hasMany(DocumentExtraction::class);
    }
    
    /**
     * Get the latest extraction for this document.
     *
     * @return DocumentExtraction|null
     */
    public function latestExtraction(): ?DocumentExtraction
    {
        return $this->extractions()->latest('processed_at')->first();
    }
    
    /**
     * Check if this document is a resume.
     *
     * @return bool
     */
    public function isResume(): bool
    {
        return $this->type === 'resume';
    }
    
    /**
     * Check if this document is a LinkedIn profile.
     *
     * @return bool
     */
    public function isLinkedIn(): bool
    {
        return $this->type === 'linkedin';
    }
    
    /**
     * Check if this document has been processed.
     *
     * @return bool
     */
    public function hasBeenProcessed(): bool
    {
        return $this->extractions()->count() > 0;
    }
    
    /**
     * Get the file size in a human readable format.
     *
     * @return string
     */
    public function getReadableFileSizeAttribute(): string
    {
        $size = $this->file_size;
        
        if ($size < 1024) {
            return $size . ' bytes';
        } elseif ($size < 1048576) {
            return round($size / 1024, 2) . ' KB';
        } else {
            return round($size / 1048576, 2) . ' MB';
        }
    }
    
    /**
     * Get the document type name.
     *
     * @return string
     */
    public function getTypeNameAttribute(): string
    {
        return ucfirst($this->type);
    }
    
    /**
     * Get the total processing cost for this document.
     *
     * @return float
     */
    public function getTotalProcessingCost(): float
    {
        return $this->extractions()->sum('processing_cost') ?? 0;
    }
    
    /**
     * Get the total tokens used for this document.
     *
     * @return int
     */
    public function getTotalTokensUsed(): int
    {
        return $this->extractions()->sum('tokens_used') ?? 0;
    }
}
