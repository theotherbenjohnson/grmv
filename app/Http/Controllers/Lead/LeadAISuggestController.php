<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\CandidateLead;
use App\Models\CompanyLead;
use App\Models\LeadInteraction;
use App\Services\LeadAIAssistantService;
use Illuminate\Http\JsonResponse;

class LeadAISuggestController extends Controller
{
    public function suggest(string $type, int $id, LeadAIAssistantService $service): JsonResponse
    {
        $lead = $type === 'company' ? CompanyLead::findOrFail($id) : CandidateLead::findOrFail($id);
        $lastInteraction = LeadInteraction::where('lead_type', $lead::class)->where('lead_id', $lead->id)->latest()->first();
        $leadData = $lead->toArray();
        $content = $service->suggestFollowUp($leadData, $lastInteraction);
        return response()->json(['suggestion' => $content]);
    }
}


