<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LeadInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_type',
        'lead_id',
        'lead_list_id',
        'channel',
        'subject',
        'message',
        'outbound',
        'contacted_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'outbound' => 'boolean',
        'contacted_at' => 'datetime',
    ];

    public function lead(): MorphTo
    {
        return $this->morphTo();
    }

    public function leadList(): BelongsTo
    {
        return $this->belongsTo(LeadList::class);
    }
}


