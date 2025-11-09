<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '1234567890',
            'bio' => 'System Administrator',
        ]);

        // Create employer users
        $employer1 = User::create([
            'name' => 'Employer One',
            'email' => 'employer@example.com',
            'password' => Hash::make('password'),
            'role' => 'employer',
            'phone' => '9876543210',
            'bio' => 'Hiring Manager at Tech Corp',
        ]);

        $employer2 = User::create([
            'name' => 'Employer Two',
            'email' => 'employer2@example.com',
            'password' => Hash::make('password'),
            'role' => 'employer',
            'phone' => '5555555555',
            'bio' => 'HR Manager at Finance Inc',
        ]);

        // Create applicant users
        User::create([
            'name' => 'Applicant One',
            'email' => 'applicant@example.com',
            'password' => Hash::make('password'),
            'role' => 'applicant',
            'phone' => '1111111111',
            'bio' => 'Software Developer with 3 years experience',
        ]);

        User::create([
            'name' => 'Applicant Two',
            'email' => 'applicant2@example.com',
            'password' => Hash::make('password'),
            'role' => 'applicant',
            'phone' => '2222222222',
            'bio' => 'Marketing Specialist',
        ]);

        // Create sample jobs
        Job::create([
            'user_id' => $employer1->id,
            'title' => 'Senior PHP Developer',
            'description' => 'We are looking for an experienced PHP developer to join our team. Must have 5+ years of experience with Laravel and MySQL.',
            'company' => 'Tech Corp',
            'location' => 'San Francisco, CA',
            'salary_range' => '$100,000 - $150,000',
            'job_type' => 'Full-time',
            'status' => 'open',
        ]);

        Job::create([
            'user_id' => $employer1->id,
            'title' => 'UI/UX Designer',
            'description' => 'Looking for a talented UI/UX designer with experience in modern web and mobile applications.',
            'company' => 'Tech Corp',
            'location' => 'San Francisco, CA',
            'salary_range' => '$80,000 - $120,000',
            'job_type' => 'Full-time',
            'status' => 'open',
        ]);

        Job::create([
            'user_id' => $employer2->id,
            'title' => 'Financial Analyst',
            'description' => 'We need a detail-oriented financial analyst to manage our financial reports and analysis.',
            'company' => 'Finance Inc',
            'location' => 'New York, NY',
            'salary_range' => '$70,000 - $110,000',
            'job_type' => 'Full-time',
            'status' => 'open',
        ]);

        Job::create([
            'user_id' => $employer2->id,
            'title' => 'Digital Marketing Manager',
            'description' => 'Lead our digital marketing initiatives including SEO, SEM, and social media campaigns.',
            'company' => 'Finance Inc',
            'location' => 'Remote',
            'salary_range' => '$60,000 - $90,000',
            'job_type' => 'Full-time',
            'status' => 'open',
        ]);
    }
}
