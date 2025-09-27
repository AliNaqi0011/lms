<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Quran Studies',
                'slug' => 'quran-studies',
                'description' => 'Learn Quran recitation, memorization, and interpretation',
            ],
            [
                'name' => 'Islamic History',
                'slug' => 'islamic-history',
                'description' => 'Study the rich history of Islam and Muslim civilization',
            ],
            [
                'name' => 'Arabic Language',
                'slug' => 'arabic-language',
                'description' => 'Master the Arabic language for better understanding of Islamic texts',
            ],
            [
                'name' => 'Islamic Jurisprudence',
                'slug' => 'islamic-jurisprudence',
                'description' => 'Learn Islamic law and jurisprudence (Fiqh)',
            ],
            [
                'name' => 'Hadith Studies',
                'slug' => 'hadith-studies',
                'description' => 'Study the sayings and traditions of Prophet Muhammad (PBUH)',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}