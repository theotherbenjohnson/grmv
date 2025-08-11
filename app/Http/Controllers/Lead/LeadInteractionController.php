<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\LeadInteraction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadInteractionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lead_type' => 'required|string|in:App\\Models\\CompanyLead,App\\Models\\CandidateLead',
            'lead_id' => 'required|integer',
            'channel' => 'required|string|in:email,phone,linkedin,other',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'outbound' => 'nullable|boolean',
            'contacted_at' => 'nullable|date',
            'lead_list_id' => 'nullable|exists:lead_lists,id',
        ]);

        $interaction = LeadInteraction::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        // Update parent lead counters
        $lead = $interaction->lead;
        if ($lead) {
            $lead->contact_count = ($lead->contact_count ?? 0) + 1;
            $lead->last_contacted_at = $validated['contacted_at'] ?? now();
            $lead->status = 'contacted';
            $lead->save();
        }

        return back()->with('success', 'Interaction logged');
    }
}


