<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class JobFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employer_id' => User::factory()->state(['role' => 'employer']),
            'title' => $this->faker->jobTitle(),
            'description' => $this->faker->paragraph(5),
            'requirements' => $this->faker->paragraph(3),
            'salary' => $this->faker->numberBetween(4000,15000) . ' جنيه',
            'location' => $this->faker->city(),
            'type' => $this->faker->randomElement(['full-time','part-time','remote']),
            'deadline' => $this->faker->dateTimeBetween('now', '+1 month'),
            'company_name' => $this->faker->company(),
            'company_logo' => null,
            'approved' => true,
        ];
    }
}
