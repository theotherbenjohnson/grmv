<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\Document;
use App\Models\DocumentExtraction;
use App\Models\ProfileSection;
use App\Models\ProfileSectionContent;
use App\Models\ProfileIntakeResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OpenAIProfileService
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
    
    /**
     * Process a document (resume or LinkedIn PDF) to extract structured data.
     */
    public function processDocument(Document $document): array
    {
        try {
            // Extract text from PDF using OCR or direct text extraction
            $documentText = $this->extractTextFromDocument($document);
            
            // Use OpenAI to extract structured data
            $extractedData = $this->extractStructuredDataFromText($documentText, $document->type);
            
            // Store the extraction result
            DocumentExtraction::create([
                'document_id' => $document->id,
                'extraction_type' => 'structured_data',
                'extracted_data' => $extractedData,
                'ai_model_used' => $this->model,
                'processed_at' => now(),
            ]);
            
            // Update document with extracted data
            $document->update(['extracted_data' => $extractedData]);
            
            return $extractedData;
            
        } catch (\Exception $e) {
            Log::error('Document processing failed', [
                'document_id' => $document->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Generate profile content for all sections based on intake data and documents.
     */
    public function generateProfileContent(Profile $profile): array
    {
        try {
            // Get intake responses
            $intakeResponses = $this->getIntakeResponses($profile);
            
            // Get document data
            $documentData = $this->getDocumentData($profile);
            
            // Get profile sections for this template type
            $sections = ProfileSection::where('template_types', 'like', '%' . $profile->template_type . '%')
                ->orderBy('order')
                ->get();
            
            $generatedContent = [];
            
            foreach ($sections as $section) {
                $content = $this->generateSectionContent($section, $intakeResponses, $documentData);
                
                // Store the generated content
                ProfileSectionContent::updateOrCreate(
                    [
                        'profile_id' => $profile->id,
                        'profile_section_id' => $section->id,
                    ],
                    [
                        'content' => $content,
                        'ai_generated_content' => $content,
                        'is_manually_edited' => false,
                        'last_generated_at' => now(),
                        'generation_metadata' => [
                            'model' => $this->model,
                            'generated_at' => now()->toISOString(),
                            'sources' => ['intake', 'documents']
                        ]
                    ]
                );
                
                $generatedContent[$section->key] = $content;
            }
            
            return $generatedContent;
            
        } catch (\Exception $e) {
            Log::error('Profile generation failed', [
                'profile_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Regenerate a specific section of the profile.
     */
    public function regenerateSection(Profile $profile, ProfileSection $section): string
    {
        $intakeResponses = $this->getIntakeResponses($profile);
        $documentData = $this->getDocumentData($profile);
        
        $content = $this->generateSectionContent($section, $intakeResponses, $documentData);
        
        // Update the section content
        $sectionContent = ProfileSectionContent::where('profile_id', $profile->id)
            ->where('profile_section_id', $section->id)
            ->first();
            
        if ($sectionContent) {
            $sectionContent->update([
                'content' => $content,
                'ai_generated_content' => $content,
                'is_manually_edited' => false,
                'last_generated_at' => now(),
                'generation_metadata' => [
                    'model' => $this->model,
                    'regenerated_at' => now()->toISOString(),
                    'sources' => ['intake', 'documents']
                ]
            ]);
        }
        
        return $content;
    }
    
    /**
     * Extract text from document file.
     */
    private function extractTextFromDocument(Document $document): string
    {
        // This would integrate with PDF parsing libraries or OCR services
        // For now, return placeholder text
        $filePath = Storage::disk('public')->path($document->file_path);
        
        // You could use libraries like:
        // - Smalot\PdfParser for PDF text extraction
        // - Google Cloud Vision API for OCR
        // - AWS Textract for document analysis
        
        return "Placeholder extracted text from " . $document->original_filename;
    }
    
    /**
     * Use OpenAI to extract structured data from document text.
     */
    private function extractStructuredDataFromText(string $text, string $documentType): array
    {
        $prompt = $this->buildExtractionPrompt($text, $documentType);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/chat/completions', [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert at extracting structured professional information from resumes and LinkedIn profiles. Always return valid JSON.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1,
            'max_tokens' => 2000,
        ]);
        
        if ($response->failed()) {
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }
        
        $result = $response->json();
        $extractedJson = $result['choices'][0]['message']['content'];
        
        return json_decode($extractedJson, true) ?? [];
    }
    
    /**
     * Generate content for a specific profile section.
     */
    private function generateSectionContent(ProfileSection $section, array $intakeResponses, array $documentData): string
    {
        $prompt = $this->buildSectionPrompt($section, $intakeResponses, $documentData);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/chat/completions', [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert legal recruiter writing professional candidate profiles. Create compelling, professional content suitable for client presentations.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.3,
            'max_tokens' => 1000,
        ]);
        
        if ($response->failed()) {
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }
        
        $result = $response->json();
        return trim($result['choices'][0]['message']['content']);
    }
    
    /**
     * Build extraction prompt for documents.
     */
    private function buildExtractionPrompt(string $text, string $documentType): string
    {
        $fields = [
            'name' => 'Full name',
            'email' => 'Email address',
            'phone' => 'Phone number',
            'location' => 'Current location',
            'education' => 'Educational background (degrees, institutions, years)',
            'experience' => 'Work experience (companies, titles, years, achievements)',
            'skills' => 'Technical and professional skills',
            'certifications' => 'Certifications and licenses',
            'languages' => 'Language skills',
        ];
        
        return "Extract the following information from this {$documentType} and return as JSON:\n\n" .
               "Fields to extract: " . json_encode($fields, JSON_PRETTY_PRINT) . "\n\n" .
               "Document text:\n{$text}\n\n" .
               "Return only valid JSON with the extracted data. If a field is not found, use null.";
    }
    
    /**
     * Build section generation prompt.
     */
    private function buildSectionPrompt(ProfileSection $section, array $intakeResponses, array $documentData): string
    {
        $prompt = $section->ai_prompt_template;
        
        // Replace placeholders with actual intake responses
        foreach ($intakeResponses as $key => $response) {
            $prompt = str_replace('{' . $key . '}', $response, $prompt);
        }
        
        // Add document context
        if (!empty($documentData)) {
            $prompt .= "\n\nAdditional context from documents:\n";
            $prompt .= json_encode($documentData, JSON_PRETTY_PRINT);
        }
        
        return $prompt;
    }
    
    /**
     * Get intake responses for a profile.
     */
    private function getIntakeResponses(Profile $profile): array
    {
        return ProfileIntakeResponse::where('profile_id', $profile->id)
            ->join('intake_questions', 'profile_intake_responses.intake_question_id', '=', 'intake_questions.id')
            ->pluck('profile_intake_responses.response', 'intake_questions.key')
            ->toArray();
    }
    
    /**
     * Get document data for a profile.
     */
    private function getDocumentData(Profile $profile): array
    {
        if (empty($profile->source_documents)) {
            return [];
        }
        
        $documents = Document::whereIn('id', $profile->source_documents)->get();
        $documentData = [];
        
        foreach ($documents as $document) {
            if (!empty($document->extracted_data)) {
                $documentData[$document->type] = $document->extracted_data;
            }
        }
        
        return $documentData;
    }

    /**
     * Test the OpenAI connection.
     */
    public function testConnection(): array
    {
        $startTime = microtime(true);
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => 'Say "Hello, OpenAI connection is working!" and nothing else.'
                    ]
                ],
                'max_tokens' => 50,
                'temperature' => 0.1,
            ]);
            
            $processingTime = (microtime(true) - $startTime) * 1000;
            
            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'response' => $data['choices'][0]['message']['content'] ?? 'No content returned',
                    'model' => $data['model'] ?? $this->model,
                    'tokens_used' => $data['usage']['total_tokens'] ?? 0,
                    'processing_time_ms' => round($processingTime, 2),
                ];
            } else {
                throw new \Exception('OpenAI API returned error: ' . $response->body());
            }
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'processing_time_ms' => round((microtime(true) - $startTime) * 1000, 2),
            ];
        }
    }
} 