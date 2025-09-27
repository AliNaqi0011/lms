<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebsiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Islamic LMS', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Comprehensive Islamic Learning Management System', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => '', 'type' => 'file'],
            ['key' => 'site_favicon', 'value' => '', 'type' => 'file'],
            ['key' => 'contact_email', 'value' => 'info@islamiclms.com', 'type' => 'email'],
            ['key' => 'contact_phone', 'value' => '+1234567890', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => '123 Islamic Center, City, Country', 'type' => 'textarea'],
            ['key' => 'facebook_url', 'value' => '', 'type' => 'url'],
            ['key' => 'twitter_url', 'value' => '', 'type' => 'url'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'url'],
            ['key' => 'youtube_url', 'value' => '', 'type' => 'url'],
            ['key' => 'hero_title', 'value' => 'Learn Islam with Excellence', 'type' => 'text'],
            ['key' => 'hero_subtitle', 'value' => 'Join thousands of students in our comprehensive Islamic education platform', 'type' => 'text'],
            ['key' => 'hero_image', 'value' => '', 'type' => 'file'],
            ['key' => 'about_title', 'value' => 'About Islamic LMS', 'type' => 'text'],
            ['key' => 'about_content', 'value' => 'Our platform provides comprehensive Islamic education with modern learning tools and experienced instructors.', 'type' => 'textarea'],
            ['key' => 'features_section_title', 'value' => 'Why Choose Islamic LMS?', 'type' => 'text'],
            ['key' => 'testimonials_section_title', 'value' => 'What Our Students Say', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            DB::table('website_settings')->insert([
                'key' => $setting['key'],
                'value' => $setting['value'],
                'type' => $setting['type'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}