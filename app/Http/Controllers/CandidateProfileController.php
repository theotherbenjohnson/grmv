<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CandidateProfileController extends Controller
{
    /**
     * Display a listing of the profiles.
     */
    public function index(): View
    {
        $profiles = Profile::with(['candidate', 'creator', 'updater'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new profile.
     */
    public function create(Request $request): View
    {
        $candidateId = $request->get('candidate_id');
        $candidate = $candidateId ? Candidate::findOrFail($candidateId) : null;
        $candidates = Candidate::orderBy('first_name')->orderBy('last_name')->get();
        
        return view('profiles.create', compact('candidate', 'candidates'));
    }

    /**
     * Store a newly created profile in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'name' => 'required|string|max:255',
            'template_type' => 'required|string|in:brief,detailed',
            'content' => 'nullable|array',
            'html_content' => 'nullable|string',
            'settings' => 'nullable|array',
        ]);

        // Set default content structure if not provided
        if (empty($validated['content'])) {
            $validated['content'] = $this->getDefaultContent($validated['template_type']);
        }

        $profile = Profile::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('profiles.show', $profile)
            ->with('success', 'Profile created successfully.');
    }

    /**
     * Display the specified profile.
     */
    public function show(Profile $profile): View
    {
        $profile->load(['candidate', 'creator', 'updater']);
        
        return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified profile.
     */
    public function edit(Profile $profile): View
    {
        $candidates = Candidate::orderBy('first_name')->orderBy('last_name')->get();
        
        return view('profiles.edit', compact('profile', 'candidates'));
    }

    /**
     * Update the specified profile in storage.
     */
    public function update(Request $request, Profile $profile): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'name' => 'required|string|max:255',
            'template_type' => 'required|string|in:brief,detailed',
            'content' => 'nullable|array',
            'html_content' => 'nullable|string',
            'settings' => 'nullable|array',
        ]);

        $profile->update(array_merge($validated, [
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('profiles.show', $profile)
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified profile from storage.
     */
    public function destroy(Profile $profile): RedirectResponse
    {
        $profile->delete();

        return redirect()->route('profiles.index')
            ->with('success', 'Profile deleted successfully.');
    }

    /**
     * Get the template type options for profiles.
     */
    public static function getTemplateOptions(): array
    {
        return [
            'brief' => 'Brief Profile',
            'detailed' => 'Detailed Profile',
        ];
    }

    /**
     * Get the template color for display.
     */
    public static function getTemplateColor(string $template): string
    {
        return match($template) {
            'brief' => 'bg-blue-100 text-blue-800',
            'detailed' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get default content structure for a template type.
     */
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
} 