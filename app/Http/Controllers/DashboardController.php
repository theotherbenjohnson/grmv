<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\JobListing;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): View
    {
        // Get the total counts
        $totalCandidates = Candidate::count();
        $totalJobs = JobListing::count();
        $activeProfiles = Profile::count();
        
        // Get interview scheduled candidates for this week
        $interviewsThisWeek = Candidate::where('status', 'interview_scheduled')
            ->whereHas('jobListings', function ($query) {
                $query->whereBetween('candidate_job_listing.created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            })
            ->count();
        
        // Recent activities (last 5 candidates updated)
        $recentCandidates = Candidate::with(['creator', 'updater'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
        
        // Recent job listings (last 5 jobs added)
        $recentJobs = JobListing::with(['creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Recent profiles (last 5 profiles created)
        $recentProfiles = Profile::with(['candidate', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // User is admin check
        $isAdmin = Auth::user()->isAdmin();
            
        return view('dashboard', compact(
            'totalCandidates',
            'totalJobs',
            'activeProfiles',
            'interviewsThisWeek',
            'recentCandidates',
            'recentJobs',
            'recentProfiles',
            'isAdmin'
        ));
    }
}
