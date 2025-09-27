<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'slug' => $this->faker->slug,
            'description' => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 50, 500),
            'duration_hours' => $this->faker->numberBetween(10, 100),
            'level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'status' => $this->faker->randomElement(['draft', 'published']),
            'category_id' => Category::factory(),
            'instructor_id' => User::factory(),
        ];
    }
}