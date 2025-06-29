# GRMV System Patterns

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