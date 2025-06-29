<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfileSection extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'key',
        'title',
        'description',
        'template_types',
        'order',
        'is_required',
        'is_regeneratable',
        'ai_prompt_template',
    ];
    
    protected $casts = [
        'is_required' => 'boolean',
        'is_regeneratable' => 'boolean',
    ];
    
    /**
     * Get the section contents for this section.
     */
    public function contents(): HasMany
    {
        return $this->hasMany(ProfileSectionContent::class);
    }
    
    /**
     * Scope to get sections for a specific template type.
     */
    public function scopeForTemplate($query, string $templateType)
    {
        return $query->where('template_types', 'like', "%{$templateType}%");
    }
    
    /**
     * Scope to get sections ordered by their order field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
    
    /**
     * Check if this section is required.
     */
    public function isRequired(): bool
    {
        return $this->is_required;
    }
    
    /**
     * Check if this section can be regenerated.
     */
    public function isRegeneratable(): bool
    {
        return $this->is_regeneratable;
    }
    
    /**
     * Check if this section applies to a specific template type.
     */
    public function appliesToTemplate(string $templateType): bool
    {
        return str_contains($this->template_types, $templateType);
    }
    
    /**
     * Get the AI prompt template with placeholders.
     */
    public function getPromptTemplate(): string
    {
        return $this->ai_prompt_template ?? '';
    }
} 