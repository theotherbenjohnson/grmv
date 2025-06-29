# System Patterns - Technical Implementation Guide

## Database Architecture Patterns

### Profile Management - Structured Schema Design
**Implementation**: Normalized database design for flexible profile generation
- **Tables**: `intake_questions`, `profile_sections`, `profile_intake_responses`, `profile_section_contents`, `document_extractions`
- **Benefits**: Better querying, validation, analytics, individual section regeneration
- **Pattern**: Separate configuration (questions/sections) from user data (responses/content)

**Key Design Principles**:
```php
// Dynamic question configuration
IntakeQuestion::active()->ordered()->get();

// Template-specific sections
ProfileSection::forTemplate('brief')->ordered()->get();

// Section-level content management
ProfileSectionContent::where('profile_id', $id)
    ->where('profile_section_id', $sectionId)
    ->first();
```

### OpenAI Integration Patterns
**Service Layer**: `App\Services\OpenAIProfileService`
- **Document Processing**: Extract structured data from PDFs using GPT-4
- **Content Generation**: Section-specific prompts with variable substitution
- **Cost Tracking**: Monitor tokens and costs per operation
- **Error Handling**: Comprehensive logging and fallback mechanisms

**Key Methods**:
```php
// Process documents with AI
$service->processDocument($document);

// Generate all profile sections
$service->generateProfileContent($profile);

// Regenerate individual sections
$service->regenerateSection($profile, $section);
```

## Model Relationship Patterns

### Profile Content Architecture
```php
Profile::class
├── intakeResponses() -> ProfileIntakeResponse
├── sectionContents() -> ProfileSectionContent  
├── sourceDocuments() -> Document (collection)
└── candidate() -> Candidate

ProfileSectionContent::class
├── profile() -> Profile
├── profileSection() -> ProfileSection
└── generation_metadata (JSON tracking)
```

### Document Processing Flow
```php
Document::class
├── extractions() -> DocumentExtraction
├── latestExtraction() -> DocumentExtraction
└── candidate() -> Candidate

DocumentExtraction::class
├── document() -> Document
├── extracted_data (JSON structured data)
└── processing metrics (cost, tokens, model)
```

## Migration Cleanup Patterns
**Approach**: Clean slate with structured schema
- ✅ **Removed**: Old JSON-based profile enhancement migration
- ✅ **Updated**: Core profiles table to remove `content` jsonb field
- ✅ **Added**: Structured schema with proper relationships
- ✅ **Seeded**: Configurable questions and sections

## AI Prompt Engineering Patterns

### Section-Specific Prompts
**Template Variables**: Use `{field_name}` for intake response substitution
```php
// Example prompt template
"Create a compelling 2-3 sentence professional summary for a legal professional 
based on their motivation: \"{motivation}\" and unique accomplishments: 
\"{unique_accomplishment}\". Focus on their value proposition and career objectives."
```

### Document Context Integration
**Pattern**: Combine intake responses with extracted document data
```php
$prompt = $section->ai_prompt_template;
// Replace intake variables
foreach ($intakeResponses as $key => $response) {
    $prompt = str_replace('{' . $key . '}', $response, $prompt);
}
// Add document context
$prompt .= "\n\nAdditional context from documents:\n" . 
           json_encode($documentData, JSON_PRETTY_PRINT);
```

## Data Flow Patterns

### Profile Creation Workflow
1. **Candidate Selection** → Create draft profile
2. **Intake Responses** → Store structured answers
3. **Document Upload** → Process with AI extraction
4. **Content Generation** → AI creates section content
5. **Manual Editing** → Track modifications vs AI content

### Section Management
- **Individual Regeneration**: Update single sections without affecting others
- **Edit Tracking**: Distinguish AI-generated vs manually edited content
- **Version Control**: Store original AI content alongside current content

## Intake Call Management Patterns

### Call Lifecycle Management
**Pattern**: State machine approach for intake call status management
- **States**: not_started → in_progress → paused/completed/cancelled
- **Transitions**: Controlled via model methods (start(), pause(), resume(), complete())
- **Tracking**: Duration calculation, progress percentage, question navigation

**Key Implementation**:
```php
// State transitions with business logic
public function start(): void {
    $this->update([
        'status' => 'in_progress',
        'started_at' => now(),
        'total_questions' => IntakeQuestion::active()->count(),
    ]);
}

// Progress tracking
public function getProgressPercentage(): float {
    return min(100, round(($this->questions_completed / $this->total_questions) * 100, 1));
}
```

### AI Coaching Service Architecture
**Service Layer**: `App\Services\IntakeCoachingService`
- **Contextual Coaching**: Generate tips based on question type and candidate context
- **Structured Output**: Parse AI responses into organized coaching sections
- **Fallback Systems**: Provide backup tips when AI service unavailable
- **Usage Tracking**: Record which AI tips were used during calls

**Key Methods**:
```php
// Generate contextual coaching tips
$service->generateCoachingTips($question, $candidate);

// Get fallback tips by question type
$service->getFallbackTips($question);

// Specialized tips by question category
$service->getExperienceTips(); // experience-specific coaching
$service->getMotivationTips(); // motivation-specific coaching
```

### Question Navigation Patterns
**State Tracking**: JSON-based current question state management
```php
// Navigate between questions with state persistence
$call->moveToNextQuestion(); // Updates current_question_state
$call->moveToPreviousQuestion(); // Maintains progress tracking
$call->getCurrentQuestion(); // Retrieves current IntakeQuestion model
```

### AI Coaching Response Parsing
**Pattern**: Structured parsing of AI responses with fallbacks
```php
// Primary: JSON parsing for structured responses
if (preg_match('/\{.*\}/s', $content, $jsonMatch)) {
    $jsonData = json_decode($jsonMatch[0], true);
}

// Fallback: Manual parsing of unstructured content
$this->parseUnstructuredResponse($content);
```

**Response Structure**:
```json
{
    "conversation_starters": ["Opening line 1", "..."],
    "follow_up_questions": ["Follow-up 1", "..."],
    "good_answers_include": ["Positive sign 1", "..."],
    "red_flags": ["Warning sign 1", "..."],
    "example_scenarios": ["Scenario 1", "..."]
}
```

### Real-time UI Patterns
**Split-screen Layout**: Questions on left, AI coaching on right
- **Auto-save**: Debounced response saving (2-second delay)
- **Progress Tracking**: Visual progress bars with percentage
- **Status Management**: Real-time call status updates
- **Navigation**: Seamless question navigation with validation

**JavaScript Patterns**:
```javascript
// Auto-save with debouncing
responseInput.addEventListener('input', function() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(saveCurrentResponse, 2000);
});

// Real-time AI tip generation
function getAITips() {
    fetch(`/intake-calls/${callId}/ai-tips/${currentQuestionId}`)
    .then(response => response.json())
    .then(data => displayAITips(data.tips));
}
```

## Configuration Patterns

### IntakeCoachingService Configuration
```php
// Service registration in AppServiceProvider
$this->app->singleton(\App\Services\IntakeCoachingService::class);

// OpenAI integration for coaching
'openai' => [
    'api_key' => env('OPENAI_API_KEY'),
    'default_model' => env('OPENAI_DEFAULT_MODEL', 'gpt-4'),
    'temperature' => env('OPENAI_TEMPERATURE', 0.7), // Higher for creative coaching
    'max_tokens' => env('OPENAI_MAX_TOKENS', 1000),
],
```

### OpenAI Service Configuration
```php
// config/services.php
'openai' => [
    'api_key' => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'),
    'default_model' => env('OPENAI_DEFAULT_MODEL', 'gpt-4'),
    'max_tokens' => env('OPENAI_MAX_TOKENS', 2000),
    'temperature' => env('OPENAI_TEMPERATURE', 0.3),
],
```

### Environment Variables Required
```env
OPENAI_API_KEY=your_api_key_here
OPENAI_ORGANIZATION=your_org_id (optional)
OPENAI_DEFAULT_MODEL=gpt-4
OPENAI_MAX_TOKENS=2000
OPENAI_TEMPERATURE=0.3
```

## Error Handling Patterns

### OpenAI Request Handling
```php
try {
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->apiKey,
        'Content-Type' => 'application/json',
    ])->post($this->baseUrl . '/chat/completions', $payload);
    
    if ($response->failed()) {
        throw new \Exception('OpenAI API request failed: ' . $response->body());
    }
    
    return $response->json();
} catch (\Exception $e) {
    Log::error('Profile generation failed', [
        'profile_id' => $profile->id,
        'error' => $e->getMessage()
    ]);
    throw $e;
}
```

## Performance Optimization Patterns

### Eager Loading for Profile Data
```php
// Load all related data efficiently
$profile = Profile::with([
    'candidate',
    'intakeResponses.intakeQuestion',
    'sectionContents.profileSection'
])->findOrFail($id);
```

### Caching Expensive Operations
- **Document Extraction**: Cache processed results
- **Section Templates**: Cache section configurations
- **AI Responses**: Consider caching for similar inputs

## Testing Patterns

### AI Service Testing
- **Mock OpenAI responses** for consistent testing
- **Test document processing** with sample files
- **Validate prompt generation** with known inputs
- **Test error scenarios** and fallback behavior

### Database Testing
- **Test relationships** between all models
- **Validate constraints** and foreign keys
- **Test cascade deletes** for data integrity
- **Performance test** with large datasets

## UI Framework Integration
**TailwindCSS + Flowbite**: Consistent component patterns
- Form validation with real-time feedback
- Multi-step wizard with progress indicators
- Section-based editing with regeneration controls
- File upload with progress tracking

## Background Job Patterns
**Future Implementation**: Async processing for expensive operations
- Queue document processing jobs
- Batch profile generation
- Scheduled cost reporting
- Cleanup old extraction data

## Architecture Patterns

### Application Structure
- Laravel MVC architecture
- Livewire for dynamic frontend components
- TailwindCSS for styling
- Flowbite for UI components
- AWS S3 for file storage

### Database Patterns
- MySQL database
- Eloquent ORM for database interactions
- Many-to-many relationships for candidates and jobs
- Polymorphic relationships for attachments (resumes, LinkedIn PDFs)

## Design Patterns

### Repository Pattern
For separating business logic from data access logic:
```php
// Example implementation
namespace App\Repositories;

class CandidateRepository
{
    public function findByStatus(string $status)
    {
        return \App\Models\Candidate::where('status', $status)->get();
    }
    
    public function findWithDocuments(int $id)
    {
        return \App\Models\Candidate::with('documents')->findOrFail($id);
    }
}
```

### Service Pattern
For handling complex business logic:
```php
// Example implementation
namespace App\Services;

class ProfileGenerationService
{
    public function generateFromCandidate(\App\Models\Candidate $candidate, string $templateType)
    {
        // Logic for generating a profile from candidate data
    }
}
```

### Model-View-Controller (MVC)
- Controllers: App/Http/Controllers
- Models: App/Models
- Views: Resources/views

### Livewire Component Pattern
For reactive UI components:
```php
// Example implementation
namespace App\Http\Livewire;

use Livewire\Component;

class CandidateForm extends Component
{
    public $candidate;
    public $formData = [
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        // other fields
    ];
    
    public function mount($candidateId = null)
    {
        if ($candidateId) {
            $this->candidate = \App\Models\Candidate::findOrFail($candidateId);
            $this->formData = $this->candidate->only([
                'first_name',
                'last_name',
                'email',
                // other fields
            ]);
        }
    }
    
    public function save()
    {
        // Validation and saving logic
    }
    
    public function render()
    {
        return view('livewire.candidate-form');
    }
}
```

### Flowbite UI Component Pattern
For consistent UI elements using Blade components:
```blade
<!-- Example implementation -->
<x-flowbite.card>
    <x-slot name="title">Card Title</x-slot>
    <x-slot name="icon">
        <!-- SVG icon here -->
    </x-slot>
    Card content goes here
    <x-slot name="footer">
        <x-flowbite.button>Action Button</x-flowbite.button>
    </x-slot>
</x-flowbite.card>

<x-flowbite.button color="blue" size="lg">Large Blue Button</x-flowbite.button>

<x-flowbite.modal id="example-modal" title="Modal Title">
    <x-slot name="trigger">
        <x-flowbite.button>Open Modal</x-flowbite.button>
    </x-slot>
    Modal content here
    <x-slot name="footer">
        <x-flowbite.button data-modal-hide="example-modal" color="gray">Cancel</x-flowbite.button>
        <x-flowbite.button data-modal-hide="example-modal">Confirm</x-flowbite.button>
    </x-slot>
</x-flowbite.modal>
```

## File Structure

### Models
- User.php - Authentication and user management
  - Role-based authorization (admin/recruiter)
  - Relations to candidates, jobs, and profiles
- Candidate.php - Candidate information
  - Status tracking
  - Relations to documents, jobs, and profiles
- JobListing.php - Job posting information
  - Many-to-many relationship with candidates
- Profile.php - Generated candidate profiles
  - Template types (brief, detailed)
- Document.php - Uploaded documents (resumes, LinkedIn PDFs)
  - Type-specific methods (isResume, isLinkedIn)

### Controllers
- Auth controllers
- CandidateController.php
- JobListingController.php
- CandidateProfileController.php (Profile management)
- ProfileController.php (User account management)
- DocumentController.php
- DashboardController.php

### Livewire Components
- Dashboard components
- Candidate form components
- Job form components
- Profile builder components
- File upload components

### Blade Components
- Flowbite UI components
  - Card components
  - Button components
  - Modal components
  - Form components
  - Table components
  - Navigation components

## Common Code Patterns

### Form Handling
```php
// Standard controller form handling pattern
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'candidate_id' => 'required|exists:candidates,id',
        'name' => 'required|string|max:255',
        'template_type' => 'required|string|in:brief,detailed',
        'content' => 'nullable|array',
    ]);

    $profile = Profile::create(array_merge($validated, [
        'created_by' => Auth::id(),
        'updated_by' => Auth::id(),
    ]));

    return redirect()->route('profiles.show', $profile)
        ->with('success', 'Profile created successfully.');
}
```

### Template/Status Helper Methods
```php
// Template color helper pattern (used by candidates, jobs, profiles)
public static function getTemplateColor(string $template): string
{
    return match($template) {
        'brief' => 'bg-blue-100 text-blue-800',
        'detailed' => 'bg-purple-100 text-purple-800',
        default => 'bg-gray-100 text-gray-800',
    };
}

// Status options pattern
public static function getTemplateOptions(): array
{
    return [
        'brief' => 'Brief Profile',
        'detailed' => 'Detailed Profile',
    ];
}
```

### Content Structure Pattern
```php
// Default content structure for profiles
private function getDefaultContent(string $templateType): array
{
    $baseContent = [
        'personal_summary' => '',
        'key_skills' => '',
        'experience_highlights' => '',
        'education' => '',
        'contact_preferences' => '',
    ];

    if ($templateType === 'detailed') {
        $baseContent = array_merge($baseContent, [
            'career_objectives' => '',
            'achievements' => '',
            'certifications' => '',
            'additional_information' => '',
        ]);
    }

    return $baseContent;
}
```

### Authentication & Authorization
```php
// Role-based authorization example
public function store(Request $request)
{
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Only administrators can create new users');
    }
    
    // Create user logic
}
```

### File Upload & Processing
```php
// Example implementation to be added as project develops
```

### Document Generation
```php
// Example implementation to be added as project develops
```

## API Structures
- RESTful API design for internal service communication
- JSON response format

## Testing Strategy
- Feature tests for user flows
- Unit tests for business logic
- Browser tests for UI interaction

## Database Schema
- Users table with role field
- Candidates table with status field
- Job_listings table for job postings
- candidate_job_listing pivot table with status and notes
- Documents table for file storage
- Profiles table for generated profiles

## Eloquent Relationship Examples

### One-to-Many
```php
// In Candidate model
public function documents(): HasMany
{
    return $this->hasMany(Document::class);
}
```

### Many-to-Many
```php
// In Candidate model
public function jobListings(): BelongsToMany
{
    return $this->belongsToMany(JobListing::class, 'candidate_job_listing')
        ->withPivot(['status', 'notes'])
        ->withTimestamps();
}
```

### Accessors & Mutators
```php
// In Candidate model
public function getFullNameAttribute(): string
{
    return "{$this->first_name} {$this->last_name}";
}
```

*Note: This document will be updated as patterns emerge during development* 