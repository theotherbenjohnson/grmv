<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobListingController extends Controller
{
    /**
     * Display a listing of the job listings.
     */
    public function index(): View
    {
        $jobListings = JobListing::with(['creator', 'updater'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('job-listings.index', compact('jobListings'));
    }

    /**
     * Show the form for creating a new job listing.
     */
    public function create(): View
    {
        return view('job-listings.create');
    }

    /**
     * Store a newly created job listing in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_type' => 'nullable|string|in:hourly,yearly',
            'status' => 'required|string|in:open,filled,on_hold,cancelled',
            'deadline' => 'nullable|date|after:today',
        ]);

        $jobListing = JobListing::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('job-listings.show', $jobListing)
            ->with('success', 'Job listing created successfully.');
    }

    /**
     * Display the specified job listing.
     */
    public function show(JobListing $jobListing): View
    {
        $jobListing->load(['creator', 'updater', 'candidates']);
        
        return view('job-listings.show', compact('jobListing'));
    }

    /**
     * Show the form for editing the specified job listing.
     */
    public function edit(JobListing $jobListing): View
    {
        return view('job-listings.edit', compact('jobListing'));
    }

    /**
     * Update the specified job listing in storage.
     */
    public function update(Request $request, JobListing $jobListing): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_type' => 'nullable|string|in:hourly,yearly',
            'status' => 'required|string|in:open,filled,on_hold,cancelled',
            'deadline' => 'nullable|date|after:today',
        ]);

        $jobListing->update(array_merge($validated, [
            'updated_by' => Auth::id(),
        ]));

        return redirect()->route('job-listings.show', $jobListing)
            ->with('success', 'Job listing updated successfully.');
    }

    /**
     * Remove the specified job listing from storage.
     */
    public function destroy(JobListing $jobListing): RedirectResponse
    {
        $jobListing->delete();

        return redirect()->route('job-listings.index')
            ->with('success', 'Job listing deleted successfully.');
    }

    /**
     * Get the status options for job listings.
     */
    public static function getStatusOptions(): array
    {
        return [
            'open' => 'Open',
            'filled' => 'Filled',
            'on_hold' => 'On Hold',
            'cancelled' => 'Cancelled',
        ];
    }

    /**
     * Get the salary type options.
     */
    public static function getSalaryTypeOptions(): array
    {
        return [
            'yearly' => 'Per Year',
            'hourly' => 'Per Hour',
        ];
    }

    /**
     * Get the status color for display.
     */
    public static function getStatusColor(string $status): string
    {
        return match($status) {
            'open' => 'bg-green-100 text-green-800',
            'filled' => 'bg-blue-100 text-blue-800',
            'on_hold' => 'bg-yellow-100 text-yellow-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
} 