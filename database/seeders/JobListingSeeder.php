<?php

namespace Database\Seeders;

use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JobListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Define realistic job roles and their associated data
        $jobRoles = [
            [
                'title' => 'Senior Software Engineer',
                'company_types' => ['Tech Startup', 'Enterprise Software', 'SaaS Company', 'E-commerce Platform'],
                'requirements' => ['Bachelor\'s degree in Computer Science', '5+ years of software development experience', 'Proficiency in PHP, Laravel, JavaScript', 'Experience with cloud platforms (AWS/Azure)', 'Strong problem-solving skills'],
                'salary_min' => 90000,
                'salary_max' => 140000,
                'level' => 'senior'
            ],
            [
                'title' => 'Data Scientist',
                'company_types' => ['AI/ML Company', 'Financial Services', 'Healthcare Tech', 'Research Institute'],
                'requirements' => ['Master\'s degree in Data Science or related field', '3+ years of experience in machine learning', 'Proficiency in Python, R, SQL', 'Experience with TensorFlow or PyTorch', 'Statistical analysis expertise'],
                'salary_min' => 85000,
                'salary_max' => 130000,
                'level' => 'mid'
            ],
            [
                'title' => 'Product Manager',
                'company_types' => ['SaaS Company', 'Mobile App Company', 'E-commerce Platform', 'Tech Startup'],
                'requirements' => ['Bachelor\'s degree in Business or related field', '4+ years of product management experience', 'Experience with Agile methodologies', 'Strong analytical and communication skills', 'User research experience'],
                'salary_min' => 100000,
                'salary_max' => 150000,
                'level' => 'senior'
            ],
            [
                'title' => 'Marketing Manager',
                'company_types' => ['Digital Marketing Agency', 'B2B Software Company', 'Consumer Brand', 'Media Company'],
                'requirements' => ['Bachelor\'s degree in Marketing or related field', '3+ years of digital marketing experience', 'Experience with Google Analytics, SEO, SEM', 'Content strategy and social media expertise', 'Campaign management skills'],
                'salary_min' => 65000,
                'salary_max' => 95000,
                'level' => 'mid'
            ],
            [
                'title' => 'DevOps Engineer',
                'company_types' => ['Cloud Services Company', 'Tech Startup', 'Enterprise Software', 'Financial Services'],
                'requirements' => ['Bachelor\'s degree in Computer Science or related field', '4+ years of DevOps experience', 'Experience with AWS, Docker, Kubernetes', 'CI/CD pipeline expertise', 'Infrastructure as Code (Terraform)'],
                'salary_min' => 95000,
                'salary_max' => 135000,
                'level' => 'senior'
            ],
            [
                'title' => 'UX Designer',
                'company_types' => ['Design Agency', 'Product Company', 'E-commerce Platform', 'Mobile App Company'],
                'requirements' => ['Bachelor\'s degree in Design or related field', '3+ years of UX design experience', 'Proficiency in Figma, Sketch, Adobe Creative Suite', 'User research and testing experience', 'Portfolio of design work'],
                'salary_min' => 70000,
                'salary_max' => 110000,
                'level' => 'mid'
            ],
            [
                'title' => 'Sales Executive',
                'company_types' => ['SaaS Company', 'Technology Services', 'Software Vendor', 'Consulting Firm'],
                'requirements' => ['Bachelor\'s degree in Business or related field', '2+ years of B2B sales experience', 'Experience with CRM systems (Salesforce)', 'Strong communication and negotiation skills', 'Track record of meeting sales targets'],
                'salary_min' => 55000,
                'salary_max' => 85000,
                'level' => 'mid'
            ],
            [
                'title' => 'Financial Analyst',
                'company_types' => ['Investment Firm', 'Corporate Finance', 'Banking', 'Insurance Company'],
                'requirements' => ['Bachelor\'s degree in Finance or related field', '2+ years of financial analysis experience', 'Advanced Excel and financial modeling skills', 'Knowledge of financial markets', 'CFA or similar certification preferred'],
                'salary_min' => 60000,
                'salary_max' => 90000,
                'level' => 'mid'
            ],
            [
                'title' => 'HR Manager',
                'company_types' => ['Corporate HR', 'HR Consulting', 'Staffing Agency', 'Growing Company'],
                'requirements' => ['Bachelor\'s degree in HR or related field', '5+ years of HR management experience', 'Experience with HRIS systems', 'Knowledge of employment law', 'Strong interpersonal skills'],
                'salary_min' => 70000,
                'salary_max' => 100000,
                'level' => 'senior'
            ],
            [
                'title' => 'Project Manager',
                'company_types' => ['Consulting Firm', 'Technology Company', 'Construction', 'Healthcare'],
                'requirements' => ['Bachelor\'s degree in Business or related field', '4+ years of project management experience', 'PMP certification preferred', 'Experience with project management tools', 'Strong leadership skills'],
                'salary_min' => 75000,
                'salary_max' => 110000,
                'level' => 'senior'
            ]
        ];
        
        // Define company names by type
        $companies = [
            'Tech Startup' => ['InnovateNow', 'TechForward', 'CodeCraft', 'NextGen Solutions', 'DigitalPioneer'],
            'SaaS Company' => ['CloudMaster', 'SoftServe Pro', 'DataFlow Systems', 'WorkStream', 'ConnectHub'],
            'Enterprise Software' => ['EnterpriseTech Corp', 'BusinessFlow Solutions', 'CorporateSync', 'ProSystems Inc'],
            'E-commerce Platform' => ['ShopTech', 'MarketPlace Pro', 'E-Commerce Solutions', 'RetailFlow'],
            'Financial Services' => ['FinanceFirst', 'Capital Solutions', 'Investment Partners', 'Wealth Management Co'],
            'Healthcare Tech' => ['HealthTech Solutions', 'MedicalFlow', 'CareConnect', 'HealthData Systems'],
            'AI/ML Company' => ['AI Innovations', 'Machine Learning Co', 'Neural Networks Inc', 'DataMind'],
            'Digital Marketing Agency' => ['DigitalReach', 'MarketBoost', 'BrandFlow', 'Growth Partners'],
            'Design Agency' => ['Creative Solutions', 'DesignCraft', 'Visual Impact', 'UX Masters'],
            'Consulting Firm' => ['Strategic Advisors', 'Business Solutions', 'Consulting Partners', 'Expert Advisory']
        ];
        
        $locations = [
            'New York, NY', 'San Francisco, CA', 'Los Angeles, CA', 'Chicago, IL', 'Boston, MA',
            'Seattle, WA', 'Austin, TX', 'Denver, CO', 'Atlanta, GA', 'Miami, FL',
            'Dallas, TX', 'Phoenix, AZ', 'Philadelphia, PA', 'San Diego, CA', 'Portland, OR'
        ];
        
        $experienceLevels = [
            'entry' => ['Entry Level', 'Junior', '0-2 years'],
            'mid' => ['Mid Level', 'Experienced', '3-5 years'], 
            'senior' => ['Senior Level', 'Lead', '5+ years']
        ];
        
        // Benefits options
        $benefits = [
            'Health insurance', 'Dental insurance', 'Vision insurance', '401(k) with matching',
            'Paid time off', 'Remote work options', 'Flexible hours', 'Professional development',
            'Stock options', 'Bonus eligible', 'Gym membership', 'Free lunch',
            'Life insurance', 'Commuter benefits', 'Tuition reimbursement'
        ];
        
        $statuses = ['open', 'filled', 'on_hold', 'cancelled'];
        $workTypes = ['full-time', 'part-time', 'contract', 'remote', 'hybrid'];
        
        // Create user for created_by reference (assuming user ID 1 exists)
        $createdBy = 1;
        
        // Generate 50 job listings
        for ($i = 0; $i < 50; $i++) {
            $role = $faker->randomElement($jobRoles);
            $companyType = $faker->randomElement($role['company_types']);
            $companyNames = $companies[$companyType] ?? $companies['Tech Startup'];
            $company = $faker->randomElement($companyNames);
            
            // Determine salary type and range
            $salaryType = $faker->randomElement(['yearly', 'hourly']);
            if ($salaryType === 'hourly') {
                $salaryMin = round($role['salary_min'] / 2080, 2); // Convert yearly to hourly
                $salaryMax = round($role['salary_max'] / 2080, 2);
            } else {
                $salaryMin = $role['salary_min'];
                $salaryMax = $role['salary_max'];
            }
            
            // Generate job description
            $description = "We are seeking a talented {$role['title']} to join our growing team at {$company}. " .
                          "This role offers an excellent opportunity to work with cutting-edge technology and make a significant impact. " .
                          "The ideal candidate will have strong technical skills, excellent communication abilities, and a passion for innovation.";
            
            // Randomize some requirements
            $selectedRequirements = $faker->randomElements($role['requirements'], $faker->numberBetween(3, count($role['requirements'])));
            $selectedBenefits = $faker->randomElements($benefits, $faker->numberBetween(5, min(10, count($benefits))));
            
            JobListing::create([
                'title' => $role['title'],
                'company_name' => $company,
                'location' => $faker->randomElement($locations),
                'salary_min' => $salaryMin,
                'salary_max' => $salaryMax,
                'salary_type' => $salaryType,
                'description' => $description,
                'requirements' => implode("\n• ", [''] + $selectedRequirements),
                'benefits' => implode("\n• ", [''] + $selectedBenefits),
                'status' => $faker->randomElement($statuses),
                'deadline' => $faker->optional(0.8)->dateTimeBetween('now', '+3 months'),
                'created_by' => $createdBy,
                'updated_by' => $createdBy,
                'created_at' => $faker->dateTimeBetween('-3 months', 'now'),
                'updated_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}
