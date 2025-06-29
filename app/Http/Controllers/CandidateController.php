<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CandidateController extends Controller
{
    /**
     * Display a listing of the candidates.
     */
    public function index(): View
    {
        $candidates = Candidate::with(['creator', 'updater'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('candidates.index', compact('candidates'));
    }

    /**
     * Show the form for creating a new candidate.
     */
    public function create(): View
    {
        return view('candidates.create');
    }

    /**
     * Store a newly created candidate in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'skills' => 'nullable|string',
            'status' => 'required|string|in:new_lead,intake_complete,resume_imported,profile_generated,matched_to_jobs,submitted_to_client,interview_scheduled,offer_extended,hired,archived,rejected',
            'notes' => 'nullable|string',
        ]);

        $candidate = Candidate::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('candidates.show', $candidate)
            ->with('success', 'Candidate created successfully.');
    }

    /**
     * Display the specified candidate.
     */
    public function show(Candidate $candidate): View
    {
        $candidate->load(['creator', 'updater', 'documents', 'jobListings', 'profiles']);
        
        return view('candidates.show', compact('candidate'));
    }

    /**
     * Show the form for editing the specified candidate.
     */
    public function edit(Candidate $candidate): View
    {
        return view('candidates.edit', compact('candidate'));
    }

    /**
     * Update the specified candidate in storage.
     */
    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'skills' => 'nullable|string',
            'status' => 'required|string|in:new_lead,intake_complete,resume_imported,profile_generated,matched_to_jobs,submitted_to_client,interview_scheduled,offer_extended,hired,archived,rejected',
            'notes' => 'nullable|string',
        ]);

        $candidate->update(array_merge($validated, [
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('candidates.show', $candidate)
            ->with('success', 'Candidate updated successfully.');
    }

    /**
     * Remove the specified candidate from storage.
     */
    public function destroy(Candidate $candidate): RedirectResponse
    {
        $candidate->delete();

        return redirect()->route('candidates.index')
            ->with('success', 'Candidate deleted successfully.');
    }

    /**
     * Get the status options for candidates.
     */
    public static function getStatusOptions(): array
    {
        return [
            'new_lead' => 'New Lead',
            'intake_complete' => 'Intake Complete',
            'resume_imported' => 'Resume Imported',
            'profile_generated' => 'Profile Generated',
            'matched_to_jobs' => 'Matched to Job(s)',
            'submitted_to_client' => 'Submitted to Client',
            'interview_scheduled' => 'Interview Scheduled',
            'offer_extended' => 'Offer Extended',
            'hired' => 'Hired',
            'archived' => 'Archived',
            'rejected' => 'Rejected',
        ];
    }

    /**
     * Get the status color for display.
     */
    public static function getStatusColor(string $status): string
    {
        return match($status) {
            'new_lead' => 'bg-blue-100 text-blue-800',
            'intake_complete' => 'bg-yellow-100 text-yellow-800',
            'resume_imported' => 'bg-purple-100 text-purple-800',
            'profile_generated' => 'bg-indigo-100 text-indigo-800',
            'matched_to_jobs' => 'bg-orange-100 text-orange-800',
            'submitted_to_client' => 'bg-pink-100 text-pink-800',
            'interview_scheduled' => 'bg-cyan-100 text-cyan-800',
            'offer_extended' => 'bg-lime-100 text-lime-800',
            'hired' => 'bg-green-100 text-green-800',
            'archived' => 'bg-gray-100 text-gray-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
} 