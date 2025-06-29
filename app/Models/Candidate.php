<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'summary',
        'skills',
        'status',
        'intake_data',
        'notes',
        'created_by',
        'updated_by',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'intake_data' => 'array',
    ];
    
    /**
     * Get the full name of the candidate.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
    
    /**
     * Get the user who created this candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get the user who last updated this candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    /**
     * Get the job listings associated with this candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function jobListings(): BelongsToMany
    {
        return $this->belongsToMany(JobListing::class, 'candidate_job_listing')
            ->withPivot(['status', 'notes'])
            ->withTimestamps();
    }
    
    /**
     * Get the documents associated with this candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
    
    /**
     * Get the profiles associated with this candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class);
    }

    /**
     * Get the intake calls for the candidate.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function intakeCalls(): HasMany
    {
        return $this->hasMany(IntakeCall::class);
    }
    
    /**
     * Get the resume document for this candidate.
     *
     * @return \App\Models\Document|null
     */
    public function getResumeAttribute(): ?Document
    {
        return $this->documents()->where('type', 'resume')->latest()->first();
    }
    
    /**
     * Get the LinkedIn document for this candidate.
     *
     * @return \App\Models\Document|null
     */
    public function getLinkedInAttribute(): ?Document
    {
        return $this->documents()->where('type', 'linkedin')->latest()->first();
    }
}
