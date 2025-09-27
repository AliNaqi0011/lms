<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::whereHas('role', fn($q) => $q->where('slug', 'teacher'))->first();
        $quranCategory = Category::where('slug', 'quran-studies')->first();
        $arabicCategory = Category::where('slug', 'arabic-language')->first();

        $courses = [
            [
                'title' => 'Quran Recitation for Beginners',
                'slug' => 'quran-recitation-beginners',
                'description' => 'Learn proper Quran recitation with Tajweed rules',
                'short_description' => 'Master the basics of Quran recitation',
                'price' => 99.99,
                'duration_hours' => 40,
                'level' => 'beginner',
                'status' => 'published',
                'category_id' => $quranCategory->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Arabic Grammar Fundamentals',
                'slug' => 'arabic-grammar-fundamentals',
                'description' => 'Comprehensive course on Arabic grammar and syntax',
                'short_description' => 'Build strong foundation in Arabic grammar',
                'price' => 149.99,
                'duration_hours' => 60,
                'level' => 'intermediate',
                'status' => 'published',
                'category_id' => $arabicCategory->id,
                'instructor_id' => $teacher->id,
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['slug' => $course['slug']], $course);
        }
    }
}