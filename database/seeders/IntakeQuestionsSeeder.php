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
                'key' => 'candidate_name',
                'question_text' => 'Candidate name:',
                'field_type' => 'text',
                'required' => true,
                'order' => 1,
            ],
            [
                'key' => 'motivation',
                'question_text' => 'Motivation for making a change:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 2,
            ],
            [
                'key' => 'currently_working',
                'question_text' => 'Currently working?',
                'field_type' => 'select',
                'options' => json_encode(['Yes', 'No', 'Temporarily unemployed', 'Contract/Consulting']),
                'required' => true,
                'order' => 3,
            ],
            [
                'key' => 'what_you_want',
                'question_text' => 'What do you want that you don\'t have?:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 4,
            ],
            [
                'key' => 'relocation_commute',
                'question_text' => 'Relocation/Commute:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 5,
            ],
            [
                'key' => 'salary_expectations',
                'question_text' => 'Realistic Salary Expectations:',
                'field_type' => 'text',
                'required' => true,
                'order' => 6,
            ],
            [
                'key' => 'salary_range',
                'question_text' => 'Keep the lights on to Running Toward Range:',
                'field_type' => 'text',
                'required' => true,
                'order' => 7,
            ],
            [
                'key' => 'benefits_needs',
                'question_text' => 'Benefits needs:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 8,
            ],
            [
                'key' => 'unique_accomplishment',
                'question_text' => 'Unique Accomplishment/Sell Yourself:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 9,
            ],
            [
                'key' => 'interview_availability',
                'question_text' => 'Interview availability:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 10,
            ],
            [
                'key' => 'company_knowledge',
                'question_text' => 'If about a specific role: Do they know of the company, have they applied in the last 12 months?',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 11,
            ],
            [
                'key' => 'current_offers',
                'question_text' => 'Any current offers or late stage interviews:',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 12,
            ],
            [
                'key' => 'target_companies',
                'question_text' => 'Companies to target:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 13,
            ],
            [
                'key' => 'target_roles',
                'question_text' => 'Roles to target:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 14,
            ],
            [
                'key' => 'three_year_goals',
                'question_text' => '3 Year Goals:',
                'field_type' => 'textarea',
                'required' => true,
                'order' => 15,
            ],
            [
                'key' => 'computer_skills',
                'question_text' => 'Computer/Other Skills or Certifications:',
                'field_type' => 'textarea',
                'required' => false,
                'order' => 16,
            ],
            [
                'key' => 'language_skills',
                'question_text' => 'Language Skills:',
                'field_type' => 'text',
                'required' => false,
                'order' => 17,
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