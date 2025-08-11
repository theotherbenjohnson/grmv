<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\CompanyLead;
use App\Models\LeadList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyLeadController extends Controller
{
    public function index()
    {
        $query = CompanyLead::with('leadList')->orderByDesc('created_at');

        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('website', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($listId = request('lead_list_id')) {
            $query->where('lead_list_id', $listId);
        }

        $leads = $query->paginate(25)->appends(request()->query());
        $leadLists = LeadList::orderByDesc('created_at')->get();
        return view('leads.company.index', compact('leads', 'leadLists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:company_leads,name',
            'website' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'booth' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'lead_list_id' => 'nullable|exists:lead_lists,id',
        ]);

        CompanyLead::create(array_merge($validated, [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        return back()->with('success', 'Company lead created');
    }
}


