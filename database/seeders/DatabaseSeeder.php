<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@grmv.com',
            'password' => Hash::make('grmvtest'),
            'role' => 'admin',
        ]);
        
        // Create recruiter user
        User::create([
            'name' => 'Recruiter User',
            'email' => 'recruiter@grmv.com',
            'password' => Hash::make('grmvtest'),
            'role' => 'recruiter',
        ]);

        // Seed intake questions and profile sections
        $this->call([
            IntakeQuestionsSeeder::class,
            ProfileSectionsSeeder::class,
            CandidateSeeder::class,
            JobListingSeeder::class,
        ]);
    }
}
