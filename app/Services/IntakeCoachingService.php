<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\IntakeQuestion;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IntakeCoachingService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.default_model', 'gpt-4');
        $this->baseUrl = 'https://api.openai.com/v1';
    }

    /**
     * Generate AI coaching tips for a specific question and candidate.
     */
    public function generateCoachingTips(IntakeQuestion $question, Candidate $candidate, ?\App\Models\Profile $profile): array
    {
        $prompt = $this->buildCoachingPrompt($question, $candidate, $profile);
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert legal recruitment coach helping recruiters conduct effective intake calls. Provide practical, actionable coaching tips.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                return $this->parseCoachingResponse($content);
            } else {
                throw new \Exception('OpenAI API error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('AI coaching generation failed', [
                'question_id' => $question->id,
                'candidate_id' => $candidate->id,
                'profile_id' => $profile?->id,
                'error' => $e->getMessage()
            ]);
            
            return $this->getFallbackTips($question);
        }
    }

    /**
     * Build the coaching prompt for AI.
     */
    private function buildCoachingPrompt(IntakeQuestion $question, Candidate $candidate, ?\App\Models\Profile $profile): string
    {
        $candidateContext = $this->getCandidateContext($candidate);
        $profileContext = $this->getProfileContext($profile);

        $prompt = "You are coaching a legal recruiter during an intake call. Provide specific, actionable tips for asking the following question, keeping the candidate's profile in mind.

**Current Question**:
\"{$question->question_text}\"
_Purpose: {$question->description}_

**Candidate Context**:
- **Name**: {$candidateContext['name']}
- **Location**: {$candidateContext['location']}
- **Status**: {$candidateContext['status']}

**Candidate Profile Summary**:
{$profileContext}

Your task is to generate coaching that helps the recruiter:
1.  Tailor the question to the candidate's specific background.
2.  Anticipate likely answers based on their profile.
3.  Probe for deeper insights relevant to their experience.

Please provide coaching in this exact JSON format, ensuring all keys are present, even if the content is an empty array []:
{
    \"conversation_starters\": [
        \"Given your background in [specific area from profile], how does that influence your thoughts on this?\",
        \"Your profile mentions [specific achievement]. Can you tell me how that relates to this question?\"
    ],
    \"follow_up_questions\": [
        \"You mentioned [detail from profile]. How did that experience shape your approach to...?\",
        \"On your profile, it says [skill/experience]. Could you elaborate on that in the context of...?\"
    ],
    \"good_answers_include\": [
        \"Connects their answer directly to their experience listed in the profile.\",
        \"Provides specific examples that validate the claims in their profile summary.\",
        \"Shows self-awareness about how their past experiences relate to the question.\"
    ],
    \"red_flags\": [
        \"Answers that contradict information listed on their profile.\",
        \"Inability to elaborate on key skills or achievements mentioned in their profile.\",
        \"Generic answers that don't reflect their specialized experience.\"
    ],
    \"example_scenarios\": []
}

Generate practical, actionable advice. The tips should be concise and easy to digest during a live call.";
        return $prompt;
    }

    /**
     * Parse the AI response into structured coaching tips.
     */
    private function parseCoachingResponse(string $content): array
    {
        // Try to extract JSON from the response
        $jsonMatch = [];
        if (preg_match('/\{.*\}/s', $content, $jsonMatch)) {
            $jsonData = json_decode($jsonMatch[0], true);
            if ($jsonData) {
                return $jsonData;
            }
        }

        // Fallback: parse the content manually
        return $this->parseUnstructuredResponse($content);
    }

    /**
     * Parse unstructured AI response into coaching tips.
     */
    private function parseUnstructuredResponse(string $content): array
    {
        $tips = [
            'conversation_starters' => [],
            'follow_up_questions' => [],
            'good_answers_include' => [],
            'red_flags' => [],
            'example_scenarios' => []
        ];

        // Extract bullet points and organize them
        $lines = explode("\n", $content);
        $currentSection = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Detect section headers
            if (stripos($line, 'conversation starter') !== false || stripos($line, 'opening') !== false) {
                $currentSection = 'conversation_starters';
                continue;
            } elseif (stripos($line, 'follow-up') !== false) {
                $currentSection = 'follow_up_questions';
                continue;
            } elseif (stripos($line, 'good answer') !== false || stripos($line, 'positive sign') !== false) {
                $currentSection = 'good_answers_include';
                continue;
            } elseif (stripos($line, 'red flag') !== false || stripos($line, 'warning') !== false) {
                $currentSection = 'red_flags';
                continue;
            } elseif (stripos($line, 'example') !== false || stripos($line, 'scenario') !== false) {
                $currentSection = 'example_scenarios';
                continue;
            }

            // Extract bullet points
            if ($currentSection && (str_starts_with($line, '- ') || str_starts_with($line, '• '))) {
                $cleanLine = substr($line, 2);
                if (!empty($cleanLine)) {
                    $tips[$currentSection][] = $cleanLine;
                }
            }
        }

        return $tips;
    }

    /**
     * Get fallback tips when AI is unavailable.
     */
    public function getFallbackTips(IntakeQuestion $question): array
    {
        $baseTips = [
            'conversation_starters' => [
                "Let's talk about {$question->question}",
                "I'd like to understand more about your thoughts on this...",
                "This is an important area for us to discuss..."
            ],
            'follow_up_questions' => [
                "Can you tell me more about that?",
                "What does that look like in practice?",
                "How would you handle a situation where...?"
            ],
            'good_answers_include' => [
                "Specific examples and details",
                "Clear thought process",
                "Relevant experience"
            ],
            'red_flags' => [
                "Vague or evasive answers",
                "Contradictory information"
            ],
            'example_scenarios' => [
                "Listen for concrete examples",
                "Ask for specific situations they've handled"
            ]
        ];

        // Customize based on question type
        return match($question->type) {
            'experience' => $this->getExperienceTips(),
            'motivation' => $this->getMotivationTips(),
            'availability' => $this->getAvailabilityTips(),
            'goals' => $this->getGoalsTips(),
            'compensation' => $this->getCompensationTips(),
            default => $baseTips
        };
    }

    /**
     * Get candidate context for coaching.
     */
    private function getCandidateContext(Candidate $candidate): array
    {
        return [
            'name' => $candidate->full_name,
            'location' => $candidate->location ?? 'Not specified',
            'status' => $candidate->status ?? 'new_lead',
            'summary' => $candidate->summary ?? 'No summary available'
        ];
    }

    /**
     * Get profile context for coaching.
     */
    private function getProfileContext(?\App\Models\Profile $profile): string
    {
        if (!$profile) {
            return "No profile has been generated for this candidate yet.";
        }

        $content = [];
        $sectionsToInclude = ['personal_summary', 'key_skills', 'experience_highlights', 'career_objectives'];

        foreach ($sectionsToInclude as $key) {
            $sectionModel = \App\Models\ProfileSection::firstWhere('key', $key);
            if ($sectionModel) {
                $sectionContent = $profile->sections->firstWhere('profile_section_id', $sectionModel->id);
                if ($sectionContent && !empty(trim($sectionContent->content))) {
                    $content[] = "**" . ucfirst(str_replace('_', ' ', $key)) . "**:\n" . trim($sectionContent->content);
                }
            }
        }

        if (empty($content)) {
            return "The candidate's profile has been started but key sections (Summary, Skills, Experience, Goals) have not been filled out yet.";
        }

        return implode("\n\n", $content);
    }

    /**
     * Specialized tips for experience questions.
     */
    private function getExperienceTips(): array
    {
        return [
            'conversation_starters' => [
                "I'd love to hear about your background and experience...",
                "Tell me about your career journey so far...",
                "What experiences have shaped your legal career?"
            ],
            'follow_up_questions' => [
                "What were your key responsibilities in that role?",
                "What was the most challenging aspect of that position?",
                "How did you handle [specific legal situation]?",
                "What did you learn from that experience?"
            ],
            'good_answers_include' => [
                "Specific examples with details",
                "Quantifiable achievements",
                "Lessons learned and growth",
                "Clear progression in responsibilities"
            ],
            'red_flags' => [
                "Vague descriptions without specifics",
                "Inability to explain gaps in employment",
                "Negative comments about previous employers"
            ],
            'example_scenarios' => [
                "Ask about specific cases they've worked on",
                "Discuss their role in team projects",
                "Explore their decision-making process"
            ]
        ];
    }

    /**
     * Specialized tips for motivation questions.
     */
    private function getMotivationTips(): array
    {
        return [
            'conversation_starters' => [
                "What motivates you in your legal work?",
                "What drew you to the legal profession?",
                "What aspects of legal work energize you most?"
            ],
            'follow_up_questions' => [
                "Can you give me an example of when you felt most engaged?",
                "What type of work environment brings out your best?",
                "How do you stay motivated during challenging times?"
            ],
            'good_answers_include' => [
                "Genuine passion for legal work",
                "Specific examples of motivation",
                "Alignment with firm values",
                "Growth-oriented mindset"
            ],
            'red_flags' => [
                "Only money-focused motivations",
                "Lack of genuine interest in legal work",
                "Unrealistic expectations"
            ],
            'example_scenarios' => [
                "Discuss a case that excited them",
                "Talk about their proudest professional moment",
                "Explore what success means to them"
            ]
        ];
    }

    /**
     * Specialized tips for availability questions.
     */
    private function getAvailabilityTips(): array
    {
        return [
            'conversation_starters' => [
                "Let's discuss your availability and timing...",
                "When would you be able to start a new position?",
                "What's your current situation regarding availability?"
            ],
            'follow_up_questions' => [
                "Do you have any commitments that might affect your start date?",
                "Are you currently employed? What's your notice period?",
                "Are there any scheduling considerations we should know about?"
            ],
            'good_answers_include' => [
                "Clear timeline expectations",
                "Professional approach to current obligations",
                "Flexibility within reason",
                "Honesty about constraints"
            ],
            'red_flags' => [
                "Immediate availability without notice (if currently employed)",
                "Unrealistic timeline expectations",
                "Major scheduling conflicts"
            ],
            'example_scenarios' => [
                "Discuss transition timeline from current role",
                "Talk about work-life balance expectations",
                "Address any geographic considerations"
            ]
        ];
    }

    /**
     * Specialized tips for goals questions.
     */
    private function getGoalsTips(): array
    {
        return [
            'conversation_starters' => [
                "What are your career goals and aspirations?",
                "Where do you see yourself in the next few years?",
                "What would you like to achieve in your legal career?"
            ],
            'follow_up_questions' => [
                "What steps are you taking to reach those goals?",
                "How does this opportunity align with your objectives?",
                "What kind of mentorship or development are you seeking?"
            ],
            'good_answers_include' => [
                "Realistic and well-thought-out goals",
                "Alignment with available opportunities",
                "Growth-oriented mindset",
                "Specific action plans"
            ],
            'red_flags' => [
                "Unrealistic timeline expectations",
                "Goals that don't align with their experience",
                "Lack of clear direction"
            ],
            'example_scenarios' => [
                "Discuss their ideal work environment",
                "Talk about skills they want to develop",
                "Explore their long-term vision"
            ]
        ];
    }

    /**
     * Specialized tips for compensation questions.
     */
    private function getCompensationTips(): array
    {
        return [
            'conversation_starters' => [
                "Let's discuss compensation expectations...",
                "What are your salary requirements for this type of role?",
                "How important are different aspects of the compensation package?"
            ],
            'follow_up_questions' => [
                "Is that base salary or total compensation?",
                "How flexible are you on the compensation structure?",
                "What other benefits are important to you?"
            ],
            'good_answers_include' => [
                "Market-appropriate expectations",
                "Understanding of total compensation",
                "Flexibility and openness to negotiation",
                "Consideration of benefits beyond salary"
            ],
            'red_flags' => [
                "Unrealistic salary expectations",
                "Unwillingness to discuss compensation",
                "Only focused on money, not growth"
            ],
            'example_scenarios' => [
                "Discuss market rates for their experience level",
                "Talk about benefits priorities",
                "Address any concerns about compensation"
            ]
        ];
    }
} 