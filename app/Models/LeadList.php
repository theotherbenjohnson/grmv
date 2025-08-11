<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadList extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_label',
        'imported_file_name',
        'notes',
        'imported_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'imported_at' => 'datetime',
    ];

    public function companyLeads(): HasMany
    {
        return $this->hasMany(CompanyLead::class);
    }

    public function candidateLeads(): HasMany
    {
        return $this->hasMany(CandidateLead::class);
    }
}


