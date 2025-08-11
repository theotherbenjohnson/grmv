<?php

namespace App\Services;

use App\Models\LeadInteraction;
use Illuminate\Support\Facades\Http;

class LeadAIAssistantService
{
    private string $apiKey;
    private string $baseUrl;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->baseUrl = 'https://api.openai.com/v1';
        $this->model = config('services.openai.model', 'gpt-4.1');
    }

    public function suggestFollowUp(array $leadData, ?LeadInteraction $lastInteraction = null): string
    {
        $context = [
            'lead' => $leadData,
            'last_interaction' => $lastInteraction ? [
                'channel' => $lastInteraction->channel,
                'subject' => $lastInteraction->subject,
                'message' => $lastInteraction->message,
                'contacted_at' => optional($lastInteraction->contacted_at)->toDateTimeString(),
            ] : null,
        ];

        $prompt = "Compose a concise, professional follow-up email draft to this lead. Keep it 4-7 sentences, friendly, and action-oriented. Do not include placeholders like [Name]; write a generic but personalized tone.\n\n" .
                  "Context (JSON):\n" . json_encode($context, JSON_PRETTY_PRINT);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/chat/completions', [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You write short, effective sales-recruiting follow-ups.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.5,
            'max_tokens' => 350,
        ]);

        if ($response->failed()) {
            return 'Following up to see if this might be a fit. If helpful, I can share a few quick details and next steps. Do you have a few minutes this week to connect?';
        }

        $data = $response->json();
        return trim($data['choices'][0]['message']['content'] ?? '');
    }
}


