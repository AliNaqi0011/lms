<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'slug' => $this->faker->slug,
            'content' => $this->faker->paragraphs(2, true),
            'duration_minutes' => $this->faker->numberBetween(15, 90),
            'order' => $this->faker->numberBetween(1, 20),
            'is_free' => $this->faker->boolean(20),
        ];
    }
}