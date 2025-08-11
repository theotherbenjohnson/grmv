<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CandidateLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_list_id',
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'current_company',
        'current_title',
        'notes',
        'raw_data',
        'status',
        'last_contacted_at',
        'contact_count',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'raw_data' => 'array',
        'last_contacted_at' => 'datetime',
    ];

    public function leadList(): BelongsTo
    {
        return $this->belongsTo(LeadList::class);
    }

    public function interactions(): MorphMany
    {
        return $this->morphMany(LeadInteraction::class, 'lead');
    }
}


