<?php

namespace Database\Factories;

use App\Models\Assignment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    protected $model = Assignment::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(2, true),
            'max_marks' => $this->faker->numberBetween(50, 100),
            'due_date' => $this->faker->dateTimeBetween('now', '+30 days'),
            'is_active' => true,
        ];
    }
}