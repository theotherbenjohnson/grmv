<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            // Brief Profile Sections (5 core sections)
            [
                'key' => 'personal_summary',
                'title' => 'Personal Summary',
                'description' => 'Professional overview highlighting key strengths and career focus',
                'template_types' => 'brief,detailed',
                'order' => 1,
                'is_required' => true,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Create a compelling 2-3 sentence professional summary for a legal professional based on their motivation: "{motivation}" and unique accomplishments: "{unique_accomplishment}". Focus on their value proposition and career objectives.',
            ],
            [
                'key' => 'key_skills',
                'title' => 'Key Skills & Expertise',
                'description' => 'Core competencies and areas of legal expertise',
                'template_types' => 'brief,detailed',
                'order' => 2,
                'is_required' => true,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Extract and format key skills and areas of expertise from the candidate\'s background. Include technical skills: "{computer_skills}" and unique accomplishments: "{unique_accomplishment}". Format as bullet points.',
            ],
            [
                'key' => 'experience_highlights',
                'title' => 'Experience Highlights',
                'description' => 'Notable career achievements and work history',
                'template_types' => 'brief,detailed',
                'order' => 3,
                'is_required' => true,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Create concise experience highlights from the resume/LinkedIn data. Focus on quantifiable achievements and progression. Keep brief but impactful.',
            ],
            [
                'key' => 'education',
                'title' => 'Education & Credentials',
                'description' => 'Educational background, degrees, and professional certifications',
                'template_types' => 'brief,detailed',
                'order' => 4,
                'is_required' => true,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Extract and format educational background and certifications from resume/LinkedIn. Include degrees, institutions, and relevant certifications: "{computer_skills}".',
            ],
            [
                'key' => 'contact_preferences',
                'title' => 'Contact & Availability',
                'description' => 'Location, relocation preferences, and interview availability',
                'template_types' => 'brief,detailed',
                'order' => 5,
                'is_required' => true,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Create contact preferences section including: Location/Relocation: "{relocation_commute}", Interview availability: "{interview_availability}", Salary expectations: "{salary_expectations}".',
            ],
            
            // Additional Detailed Profile Sections
            [
                'key' => 'career_objectives',
                'title' => 'Career Objectives',
                'description' => 'Professional goals and target opportunities',
                'template_types' => 'detailed',
                'order' => 6,
                'is_required' => false,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Create a career objectives section based on: 3-year goals: "{three_year_goals}", target companies: "{target_companies}", target roles: "{target_roles}", and what they want: "{what_you_want}".',
            ],
            [
                'key' => 'achievements',
                'title' => 'Key Achievements',
                'description' => 'Notable accomplishments and recognition',
                'template_types' => 'detailed',
                'order' => 7,
                'is_required' => false,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Extract and expand on key achievements from resume/LinkedIn data and unique accomplishments: "{unique_accomplishment}". Focus on quantifiable results and impact.',
            ],
            [
                'key' => 'certifications',
                'title' => 'Certifications & Awards',
                'description' => 'Professional certifications, licenses, and awards',
                'template_types' => 'detailed',
                'order' => 8,
                'is_required' => false,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'List and describe relevant certifications, professional licenses, and awards. Include computer/technical skills: "{computer_skills}" and any credentials from resume/LinkedIn.',
            ],
            [
                'key' => 'additional_information',
                'title' => 'Additional Information',
                'description' => 'Languages, benefits needs, and other relevant details',
                'template_types' => 'detailed',
                'order' => 9,
                'is_required' => false,
                'is_regeneratable' => true,
                'ai_prompt_template' => 'Create additional information section including: Language skills: "{language_skills}", Benefits needs: "{benefits_needs}", and any other relevant personal or professional details.',
            ],
        ];

        foreach ($sections as $section) {
            DB::table('profile_sections')->insert(array_merge($section, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
} 