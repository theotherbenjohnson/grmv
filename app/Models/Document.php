<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
