<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JobListing extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'company_name',
        'location',
        'salary_min',
        'salary_max',
        'salary_type',
        'requirements',
        'benefits',
        'status',
        'deadline',
        'created_by',
        'updated_by',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'deadline' => 'date',
    ];
    
    /**
     * Get the salary range as a formatted string.
     *
     * @return string
     */
    public function getSalaryRangeAttribute(): string
    {
        if ($this->salary_min && $this->salary_max) {
            $format = $this->salary_type === 'hourly' ? '$%s - $%s/hour' : '$%s - $%s/year';
            return sprintf($format, number_format($this->salary_min, 0), number_format($this->salary_max, 0));
        } elseif ($this->salary_min) {
            $format = $this->salary_type === 'hourly' ? '$%s/hour' : '$%s/year';
            return sprintf($format, number_format($this->salary_min, 0));
        } elseif ($this->salary_max) {
            $format = $this->salary_type === 'hourly' ? 'Up to $%s/hour' : 'Up to $%s/year';
            return sprintf($format, number_format($this->salary_max, 0));
        } else {
            return 'Not specified';
        }
    }
    
    /**
     * Get the user who created this job listing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get the user who last updated this job listing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    /**
     * Get the candidates associated with this job listing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function candidates(): BelongsToMany
    {
        return $this->belongsToMany(Candidate::class, 'candidate_job_listing')
            ->withPivot(['status', 'notes'])
            ->withTimestamps();
    }
}
