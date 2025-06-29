<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Define realistic skill sets for different roles
        $skillSets = [
            'software_engineer' => ['PHP', 'Laravel', 'JavaScript', 'React', 'MySQL', 'Git', 'Docker', 'AWS'],
            'data_scientist' => ['Python', 'R', 'SQL', 'Machine Learning', 'TensorFlow', 'Pandas', 'Tableau', 'Statistics'],
            'marketing_manager' => ['Digital Marketing', 'SEO', 'Google Analytics', 'Content Strategy', 'Social Media', 'Email Marketing', 'PPC'],
            'product_manager' => ['Product Strategy', 'Agile', 'SCRUM', 'User Research', 'Roadmap Planning', 'Analytics', 'Wireframing'],
            'sales_executive' => ['B2B Sales', 'CRM', 'Salesforce', 'Lead Generation', 'Negotiation', 'Account Management', 'Cold Calling'],
            'devops_engineer' => ['AWS', 'Docker', 'Kubernetes', 'Jenkins', 'Terraform', 'Linux', 'CI/CD', 'Monitoring'],
            'ux_designer' => ['Figma', 'Sketch', 'User Research', 'Prototyping', 'Wireframing', 'Adobe Creative Suite', 'Usability Testing'],
            'finance_analyst' => ['Excel', 'Financial Modeling', 'SQL', 'PowerBI', 'Budgeting', 'Forecasting', 'Risk Analysis'],
            'hr_manager' => ['Talent Acquisition', 'Employee Relations', 'HRIS', 'Performance Management', 'Training', 'Compliance'],
            'project_manager' => ['PMP', 'Agile', 'SCRUM', 'Risk Management', 'Budget Management', 'Stakeholder Management', 'MS Project']
        ];
        
        // Define realistic locations
        $locations = [
            'New York, NY', 'Los Angeles, CA', 'Chicago, IL', 'Houston, TX', 'Phoenix, AZ',
            'Philadelphia, PA', 'San Antonio, TX', 'San Diego, CA', 'Dallas, TX', 'San Jose, CA',
            'Austin, TX', 'Jacksonville, FL', 'Fort Worth, TX', 'Columbus, OH', 'Charlotte, NC',
            'San Francisco, CA', 'Indianapolis, IN', 'Seattle, WA', 'Denver, CO', 'Boston, MA',
            'Atlanta, GA', 'Miami, FL', 'Orlando, FL', 'Minneapolis, MN', 'Detroit, MI'
        ];
        
        // Create user for created_by reference (assuming user ID 1 exists)
        $createdBy = 1;
        
        // Generate 50 candidates
        for ($i = 0; $i < 50; $i++) {
            $roleType = $faker->randomElement(array_keys($skillSets));
            $skills = $skillSets[$roleType];
            
            // Generate a realistic summary based on role
            $summaries = [
                'software_engineer' => "Experienced software engineer with {$faker->numberBetween(3, 10)} years of expertise in full-stack development. Passionate about clean code, scalable architecture, and modern web technologies.",
                'data_scientist' => "Data scientist with strong analytical skills and expertise in machine learning algorithms. Proven track record of turning complex data into actionable business insights.",
                'marketing_manager' => "Results-driven marketing professional with experience in digital marketing strategies, brand management, and campaign optimization across multiple channels.",
                'product_manager' => "Strategic product manager with experience leading cross-functional teams to deliver innovative products that drive user engagement and business growth.",
                'sales_executive' => "High-performing sales professional with consistent track record of exceeding quotas and building lasting client relationships in competitive markets.",
                'devops_engineer' => "DevOps engineer specializing in cloud infrastructure, automation, and CI/CD pipelines. Expert in containerization and infrastructure as code.",
                'ux_designer' => "User-centered designer with expertise in creating intuitive, accessible interfaces that enhance user experience and drive business objectives.",
                'finance_analyst' => "Detail-oriented financial analyst with strong quantitative skills and experience in financial modeling, forecasting, and investment analysis.",
                'hr_manager' => "Strategic HR professional with expertise in talent acquisition, employee development, and organizational culture building.",
                'project_manager' => "Certified project manager with proven ability to deliver complex projects on time and within budget while managing stakeholder expectations."
            ];
            
            $statuses = ['new_lead', 'intake_complete', 'resume_imported', 'profile_generated', 'matched', 'submitted', 'interview_scheduled'];
            
            Candidate::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->phoneNumber,
                'location' => $faker->randomElement($locations),
                'summary' => $summaries[$roleType],
                'skills' => implode(', ', $faker->randomElements($skills, $faker->numberBetween(4, min(7, count($skills))))),
                'status' => $faker->randomElement($statuses),
                'notes' => $faker->optional(0.7)->paragraph,
                'created_by' => $createdBy,
                'updated_by' => $createdBy,
                'created_at' => $faker->dateTimeBetween('-6 months', 'now'),
                'updated_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}
