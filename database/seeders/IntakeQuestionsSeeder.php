<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntakeQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            [
                'key' => 'motivation',
                'question_text' => 'What is your motivation for making a career change?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 1,
            ],
            [
                'key' => 'currently_working',
                'question_text' => 'Are you currently working?',
                'field_type' => 'select',
                'options' => json_encode(['Yes', 'No', 'Temporarily unemployed', 'Contract/Consulting']),
                'required' => true,
                'order' => 2,
            ],
            [
                'key' => 'what_you_want',
                'question_text' => 'What do you want in your next role that you don\'t currently have?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 3,
            ],
            [
                'key' => 'relocation_commute',
                'question_text' => 'Are you willing to relocate, and what are your commute preferences?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 4,
            ],
            [
                'key' => 'salary_expectations',
                'question_text' => 'What are your realistic salary expectations?',
                'field_type' => 'text',
                'required' => true,
                'order' => 5,
            ],
            [
                'key' => 'salary_range',
                'question_text' => 'What is your salary range from minimum acceptable to ideal target?',
                'field_type' => 'text',
                'required' => true,
                'order' => 6,
            ],
            [
                'key' => 'benefits_needs',
                'question_text' => 'What benefits are most important to you?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 7,
            ],
            [
                'key' => 'unique_accomplishment',
                'question_text' => 'What is your most unique accomplishment that sets you apart?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 8,
            ],
            [
                'key' => 'interview_availability',
                'question_text' => 'What is your availability for interviews?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 9,
            ],
            [
                'key' => 'company_knowledge',
                'question_text' => 'If this is about a specific role, do you know the company and have you applied there in the last 12 months?',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 10,
            ],
            [
                'key' => 'current_offers',
                'question_text' => 'Do you have any current offers or late-stage interviews?',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 11,
            ],
            [
                'key' => 'target_companies',
                'question_text' => 'Which companies would you like to target?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 12,
            ],
            [
                'key' => 'target_roles',
                'question_text' => 'What types of roles are you targeting?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 13,
            ],
            [
                'key' => 'three_year_goals',
                'question_text' => 'What are your 3-year career goals?',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 14,
            ],
            [
                'key' => 'computer_skills',
                'question_text' => 'What computer skills, certifications, or other technical skills do you have?',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 15,
            ],
            [
                'key' => 'language_skills',
                'question_text' => 'What languages do you speak?',
                'field_type' => 'text',
                'required' => false,
                'order' => 16,
            ],
        ];

        foreach ($questions as $question) {
            DB::table('intake_questions')->insert(array_merge($question, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
} 