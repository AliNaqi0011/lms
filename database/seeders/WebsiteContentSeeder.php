<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\BlogPost;
use App\Models\User;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('role', fn($q) => $q->where('slug', 'super_admin'))->first();

        // Hero Sections
        HeroSection::firstOrCreate(
            ['page' => 'home'],
            [
                'title' => 'Learn Islam Online',
                'subtitle' => 'Join thousands of students in our comprehensive Islamic education platform',
                'primary_button_text' => 'Start Learning',
                'primary_button_link' => '/courses',
                'secondary_button_text' => 'Learn More',
                'secondary_button_link' => '/about',
                'is_active' => true,
            ]
        );

        // Testimonials
        $testimonials = [
            [
                'name' => 'Ahmed Hassan',
                'course' => 'Quran Recitation',
                'message' => 'Excellent platform for learning Quran. The teachers are very knowledgeable.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Fatima Ali',
                'course' => 'Arabic Grammar',
                'message' => 'I improved my Arabic significantly through this course.',
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(['name' => $testimonial['name']], $testimonial);
        }

        // Events
        Event::firstOrCreate(
            ['title' => 'Islamic Knowledge Competition'],
            [
                'description' => 'Annual competition for Islamic knowledge and Quran recitation',
                'event_date' => now()->addDays(30),
                'event_time' => '10:00 AM',
                'location' => 'Online',
            ]
        );

        // Blog Posts
        BlogPost::firstOrCreate(
            ['slug' => 'importance-of-islamic-education'],
            [
                'title' => 'The Importance of Islamic Education',
                'excerpt' => 'Understanding why Islamic education is crucial in modern times',
                'content' => '<p>Islamic education plays a vital role in shaping Muslim identity and character...</p>',
                'status' => 'published',
                'author_id' => $admin->id,
                'published_at' => now(),
            ]
        );
    }
}