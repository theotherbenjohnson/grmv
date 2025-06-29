<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentExtraction extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'document_id',
        'extraction_type',
        'extracted_data',
        'ai_model_used',
        'tokens_used',
        'processing_cost',
        'processed_at',
    ];
    
    protected $casts = [
        'extracted_data' => 'array',
        'processing_cost' => 'decimal:4',
        'processed_at' => 'datetime',
    ];
    
    /**
     * Get the document this extraction belongs to.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
    
    /**
     * Check if this extraction contains data.
     */
    public function hasData(): bool
    {
        return !empty($this->extracted_data);
    }
    
    /**
     * Get the extracted data.
     */
    public function getExtractedData(): array
    {
        return $this->extracted_data ?? [];
    }
    
    /**
     * Get a specific field from the extracted data.
     */
    public function getDataField(string $field): mixed
    {
        return $this->extracted_data[$field] ?? null;
    }
    
    /**
     * Get the processing cost formatted as currency.
     */
    public function getFormattedCost(): string
    {
        if ($this->processing_cost === null) {
            return 'N/A';
        }
        
        return '$' . number_format($this->processing_cost, 4);
    }
    
    /**
     * Get the AI model used for extraction.
     */
    public function getModelUsed(): string
    {
        return $this->ai_model_used ?? 'Unknown';
    }
    
    /**
     * Get the tokens used for extraction.
     */
    public function getTokensUsed(): int
    {
        return $this->tokens_used ?? 0;
    }
    
    /**
     * Scope to get extractions for a specific type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('extraction_type', $type);
    }
    
    /**
     * Scope to get recent extractions.
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('processed_at', '>=', now()->subDays($days));
    }
} 