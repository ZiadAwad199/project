<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Job;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_id' => Job::factory(),
            'candidate_id' => User::factory()->state(['role' => 'candidate']),
            'cover_letter' => $this->faker->paragraph(4),
            'resume_path' => null,
        ];
    }
}
