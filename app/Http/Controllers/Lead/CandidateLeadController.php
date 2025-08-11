<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\CandidateLead;
use App\Models\LeadList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateLeadController extends Controller
{
    public function index()
    {
        $query = CandidateLead::with('leadList')->orderByDesc('created_at');

        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('current_company', 'like', "%{$search}%")
                  ->orWhere('current_title', 'like', "%{$search}%");
            });
        }

        if ($listId = request('lead_list_id')) {
            $query->where('lead_list_id', $listId);
        }

        $leads = $query->paginate(25)->appends(request()->query());
        $leadLists = LeadList::orderByDesc('created_at')->get();
        return view('leads.candidate.index', compact('leads', 'leadLists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'current_company' => 'nullable|string|max:255',
            'current_title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'lead_list_id' => 'nullable|exists:lead_lists,id',
        ]);

        CandidateLead::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        return back()->with('success', 'Candidate lead created');
    }
}


