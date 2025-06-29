<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntakeQuestion extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'key',
        'question_text',
        'field_type',
        'options',
        'required',
        'order',
        'is_active',
    ];
    
    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the intake responses for this question.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ProfileIntakeResponse::class);
    }
    
    /**
     * Scope to get only active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    /**
     * Scope to get questions ordered by their order field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
    
    /**
     * Check if this question is required.
     */
    public function isRequired(): bool
    {
        return $this->required;
    }
    
    /**
     * Check if this question has options (select field).
     */
    public function hasOptions(): bool
    {
        return $this->field_type === 'select' && !empty($this->options);
    }
    
    /**
     * Get the field type for form rendering.
     */
    public function getInputType(): string
    {
        return match($this->field_type) {
            'textarea' => 'textarea',
            'select' => 'select',
            'number' => 'number',
            'email' => 'email',
            default => 'text'
        };
    }
} 