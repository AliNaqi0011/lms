<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use App\Models\Role;

class SampleCoursesSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create categories
        $categories = [
            'Quran Studies' => Category::firstOrCreate(['name' => 'Quran Studies', 'slug' => 'quran-studies']),
            'Arabic Language' => Category::firstOrCreate(['name' => 'Arabic Language', 'slug' => 'arabic-language']),
            'Islamic History' => Category::firstOrCreate(['name' => 'Islamic History', 'slug' => 'islamic-history']),
            'Hadith Studies' => Category::firstOrCreate(['name' => 'Hadith Studies', 'slug' => 'hadith-studies']),
        ];

        // Get teacher role and create sample teacher
        $teacherRole = Role::where('slug', 'teacher')->first();
        $teacher = User::firstOrCreate(
            ['email' => 'sample.teacher@islamiclms.com'],
            [
                'name' => 'Dr. Ahmad Hassan',
                'password' => bcrypt('password'),
                'role_id' => $teacherRole->id,
                'is_active' => true,
            ]
        );

        // Sample courses
        $courses = [
            [
                'title' => 'Quran Recitation & Tajweed',
                'slug' => 'quran-recitation-tajweed',
                'description' => 'Learn proper Quran recitation with Tajweed rules. Master the art of beautiful Quranic recitation.',
                'short_description' => 'Master Quran recitation with proper Tajweed rules',
                'price' => 99.00,
                'duration_hours' => 40,
                'level' => 'Beginner',
                'status' => 'published',
                'category_id' => $categories['Quran Studies']->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Arabic Grammar Fundamentals',
                'slug' => 'arabic-grammar-fundamentals',
                'description' => 'Comprehensive course on Arabic grammar basics. Learn Nahw and Sarf to understand Quranic Arabic.',
                'short_description' => 'Learn Arabic grammar basics for Quranic understanding',
                'price' => 149.00,
                'duration_hours' => 60,
                'level' => 'Intermediate',
                'status' => 'published',
                'category_id' => $categories['Arabic Language']->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Islamic History: The Golden Age',
                'slug' => 'islamic-history-golden-age',
                'description' => 'Explore the Islamic Golden Age and its contributions to science, philosophy, and culture.',
                'short_description' => 'Discover the Islamic Golden Age and its achievements',
                'price' => 79.00,
                'duration_hours' => 30,
                'level' => 'Beginner',
                'status' => 'published',
                'category_id' => $categories['Islamic History']->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Hadith Sciences & Authentication',
                'slug' => 'hadith-sciences-authentication',
                'description' => 'Study the science of Hadith, authentication methods, and major Hadith collections.',
                'short_description' => 'Learn Hadith sciences and authentication methods',
                'price' => 129.00,
                'duration_hours' => 50,
                'level' => 'Advanced',
                'status' => 'published',
                'category_id' => $categories['Hadith Studies']->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Fiqh Essentials for Daily Life',
                'slug' => 'fiqh-essentials-daily-life',
                'description' => 'Practical Islamic jurisprudence for everyday situations. Learn essential Fiqh rulings.',
                'short_description' => 'Essential Fiqh rulings for daily Islamic practice',
                'price' => 89.00,
                'duration_hours' => 35,
                'level' => 'Beginner',
                'status' => 'published',
                'category_id' => $categories['Quran Studies']->id,
                'instructor_id' => $teacher->id,
            ],
            [
                'title' => 'Islamic Finance & Economics',
                'slug' => 'islamic-finance-economics',
                'description' => 'Understanding Islamic principles in finance and economics. Halal investment and banking.',
                'short_description' => 'Learn Islamic finance principles and halal investing',
                'price' => 199.00,
                'duration_hours' => 45,
                'level' => 'Intermediate',
                'status' => 'published',
                'category_id' => $categories['Islamic History']->id,
                'instructor_id' => $teacher->id,
            ],
        ];

        foreach ($courses as $courseData) {
            Course::firstOrCreate(
                ['slug' => $courseData['slug']],
                $courseData
            );
        }
    }
}