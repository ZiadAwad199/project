<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin واحد
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => bcrypt('password') // غيّرها لو حبيت
            ]);

        // Employers
        $employers = User::factory(5)->create(['role' => 'employer']);

        // Candidates
        $candidates = User::factory(10)->create(['role' => 'candidate']);

        // Jobs لكل Employer
        $employers->each(function ($employer) use ($candidates) {
            $jobs = Job::factory(3)->create([
                'employer_id' => $employer->id,
                'approved' => true,
            ]);

            // Applications عشوائية لكل وظيفة
            $jobs->each(function ($job) use ($candidates) {
                $candidates->random(3)->each(function ($candidate) use ($job) {
                    Application::factory()->create([
                        'job_id' => $job->id,
                        'candidate_id' => $candidate->id,
                    ]);
                });
            });
        });
    }
}
