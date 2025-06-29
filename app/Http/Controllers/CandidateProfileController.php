<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Candidate;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CandidateProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $profiles = Profile::with(['candidate', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $candidates = Candidate::orderBy('first_name')->get();
        $step = $request->get('step', 'candidate');
        $candidateId = $request->get('candidate_id');
        $profileId = $request->get('profile_id');
        
        // If we have a profile_id, we're continuing with an existing draft
        $profile = null;
        if ($profileId) {
            $profile = Profile::findOrFail($profileId);
            $candidateId = $profile->candidate_id;
        }
        
        // If we have a candidate_id, load the candidate
        $candidate = null;
        if ($candidateId) {
            $candidate = Candidate::findOrFail($candidateId);
        }
        
        return view('profiles.create', compact('candidates', 'step', 'candidate', 'profile'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $step = $request->input('step', 'candidate');
        
        switch ($step) {
            case 'candidate':
                return $this->handleCandidateStep($request);
            case 'intake':
                return $this->handleIntakeStep($request);
            case 'documents':
                return $this->handleDocumentsStep($request);
            case 'generate':
                return $this->handleGenerateStep($request);
            default:
                return $this->handleCandidateStep($request);
        }
    }
    
    /**
     * Handle candidate selection step.
     */
    private function handleCandidateStep(Request $request): RedirectResponse
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'template_type' => 'required|in:brief,detailed',
            'name' => 'required|string|max:255',
        ]);
        
        // Create a draft profile
        $profile = Profile::create([
            'candidate_id' => $request->candidate_id,
            'name' => $request->name,
            'template_type' => $request->template_type,
            'generation_status' => 'draft',
            'content' => $this->getDefaultContent($request->template_type),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.create', ['step' => 'intake', 'profile_id' => $profile->id])
            ->with('success', 'Profile started! Now let\'s complete the intake questions.');
    }
    
    /**
     * Handle intake questions step.
     */
    private function handleIntakeStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        
        // Get intake questions data
        $intakeData = $this->getIntakeQuestions();
        $answers = [];
        
        // Collect answers from the request
        foreach ($intakeData as $key => $question) {
            $answers[$key] = $request->input($key, '');
        }
        
        // Update profile with intake data
        $profile->update([
            'intake_data' => $answers,
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.create', ['step' => 'documents', 'profile_id' => $profile->id])
            ->with('success', 'Intake questions saved! Now let\'s upload any documents.');
    }
    
    /**
     * Handle document upload step.
     */
    private function handleDocumentsStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        $documentIds = $profile->source_documents ?? [];
        
        // Handle LinkedIn PDF upload
        if ($request->hasFile('linkedin_pdf')) {
            $documentIds[] = $this->uploadDocument($request->file('linkedin_pdf'), 'linkedin', $profile->candidate_id);
        }
        
        // Handle Resume upload
        if ($request->hasFile('resume')) {
            $documentIds[] = $this->uploadDocument($request->file('resume'), 'resume', $profile->candidate_id);
        }
        
        // Update profile with document references
        $profile->update([
            'source_documents' => array_unique($documentIds),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.create', ['step' => 'generate', 'profile_id' => $profile->id])
            ->with('success', 'Documents uploaded! Ready to generate the profile.');
    }
    
    /**
     * Handle profile generation step.
     */
    private function handleGenerateStep(Request $request): RedirectResponse
    {
        $profile = Profile::findOrFail($request->profile_id);
        
        // Mark as generating
        $profile->update([
            'generation_status' => 'generating',
            'updated_by' => Auth::id(),
        ]);
        
        // For now, simulate generation by populating with sample data
        // In the future, this would integrate with AI services
        $generatedContent = $this->generateProfileContent($profile);
        
        $profile->update([
            'content' => $generatedContent,
            'generation_status' => 'generated',
            'generated_at' => now(),
            'generation_sources' => $this->getGenerationSources($profile),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()
            ->route('profiles.show', $profile)
            ->with('success', 'Profile generated successfully! You can now edit individual sections.');
    }
    
    /**
     * Upload and store a document.
     */
    private function uploadDocument($file, $type, $candidateId): int
    {
        $originalName = $file->getClientOriginalName();
        $filename = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents', $filename, 'public');
        
        $document = Document::create([
            'candidate_id' => $candidateId,
            'type' => $type,
            'original_filename' => $originalName,
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'extracted_data' => [], // TODO: Implement document parsing
        ]);
        
        return $document->id;
    }
    
    /**
     * Get default content structure for profile template.
     */
    private function getDefaultContent(string $templateType): array
    {
        $briefContent = [
            'personal_summary' => '',
            'key_skills' => '',
            'experience_highlights' => '',
            'education' => '',
            'contact_preferences' => '',
        ];
        
        $detailedContent = array_merge($briefContent, [
            'career_objectives' => '',
            'achievements' => '',
            'certifications' => '',
            'additional_information' => '',
        ]);
        
        return $templateType === 'brief' ? $briefContent : $detailedContent;
    }
    
    /**
     * Get intake questions structure.
     */
    private function getIntakeQuestions(): array
    {
        return [
            'candidate_name' => 'Candidate name:',
            'motivation' => 'Motivation for making a change:',
            'currently_working' => 'Currently working?',
            'what_you_want' => 'What do you want that you don\'t have?:',
            'relocation_commute' => 'Relocation/Commute:',
            'salary_expectations' => 'Realistic Salary Expectations:',
            'salary_range' => 'Keep the lights on to Running Toward Range:',
            'benefits_needs' => 'Benefits needs:',
            'unique_accomplishment' => 'Unique Accomplishment/Sell Yourself:',
            'interview_availability' => 'Interview availability:',
            'company_knowledge' => 'If about a specific role: Do they know of the company, have they applied in the last 12 months?',
            'current_offers' => 'Any current offers or late stage interviews:',
            'target_companies' => 'Companies to target:',
            'target_roles' => 'Roles to target:',
            'three_year_goals' => '3 Year Goals:',
            'computer_skills' => 'Computer/Other Skills or Certifications:',
            'language_skills' => 'Language Skills:',
        ];
    }
    
    /**
     * Generate profile content from intake data and documents.
     */
    private function generateProfileContent(Profile $profile): array
    {
        // For now, return a sample generated profile based on the provided example
        // In the future, this would use AI to generate content from intake data and documents
        $content = $this->getDefaultContent($profile->template_type);
        
        // Populate with intake data where applicable
        $intake = $profile->intake_data ?? [];
        
        if (!empty($intake['candidate_name'])) {
            $content['personal_summary'] = "Professional with strong motivation: " . ($intake['motivation'] ?? 'Seeking new opportunities for growth and development.');
        }
        
        if (!empty($intake['unique_accomplishment'])) {
            $content['key_skills'] = $intake['unique_accomplishment'];
        }
        
        if (!empty($intake['computer_skills'])) {
            $content['certifications'] = $intake['computer_skills'];
        }
        
        return $content;
    }
    
    /**
     * Get generation sources for tracking.
     */
    private function getGenerationSources(Profile $profile): array
    {
        $sources = ['intake'];
        
        if (!empty($profile->source_documents)) {
            $documents = Document::whereIn('id', $profile->source_documents)->get();
            foreach ($documents as $doc) {
                if (!in_array($doc->type, $sources)) {
                    $sources[] = $doc->type;
                }
            }
        }
        
        return $sources;
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile): View
    {
        $profile->load(['candidate', 'creator']);
        
        // Load source documents if any
        $sourceDocuments = [];
        if (!empty($profile->source_documents)) {
            $sourceDocuments = Document::whereIn('id', $profile->source_documents)->get();
        }
        
        return view('profiles.show', compact('profile', 'sourceDocuments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile): View
    {
        $candidates = Candidate::orderBy('first_name')->get();
        return view('profiles.edit', compact('profile', 'candidates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'template_type' => 'required|in:brief,detailed',
        ]);

        $content = [];
        $templateFields = $profile->template_type === 'brief' 
            ? ['personal_summary', 'key_skills', 'experience_highlights', 'education', 'contact_preferences']
            : ['personal_summary', 'key_skills', 'experience_highlights', 'education', 'contact_preferences', 'career_objectives', 'achievements', 'certifications', 'additional_information'];

        foreach ($templateFields as $field) {
            $content[$field] = $request->input($field, '');
        }

        $profile->update([
            'name' => $request->name,
            'template_type' => $request->template_type,
            'content' => $content,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('profiles.show', $profile)->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Regenerate a specific section of the profile.
     */
    public function regenerateSection(Request $request, Profile $profile): RedirectResponse
    {
        $request->validate([
            'section' => 'required|string',
        ]);
        
        $section = $request->input('section');
        $content = $profile->content;
        
        // Simulate section regeneration (in future, would use AI)
        $content[$section] = "Regenerated content for " . ucfirst(str_replace('_', ' ', $section)) . " section at " . now()->format('Y-m-d H:i:s');
        
        $profile->update([
            'content' => $content,
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()->route('profiles.show', $profile)->with('success', ucfirst(str_replace('_', ' ', $section)) . ' section regenerated successfully.');
    }
    
    /**
     * Regenerate the entire profile.
     */
    public function regenerateProfile(Profile $profile): RedirectResponse
    {
        $profile->update([
            'generation_status' => 'generating',
            'updated_by' => Auth::id(),
        ]);
        
        $generatedContent = $this->generateProfileContent($profile);
        
        $profile->update([
            'content' => $generatedContent,
            'generation_status' => 'generated',
            'generated_at' => now(),
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()->route('profiles.show', $profile)->with('success', 'Entire profile regenerated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile): RedirectResponse
    {
        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }
} 