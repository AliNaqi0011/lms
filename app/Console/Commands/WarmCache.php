<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Cache;

class WarmCache extends Command
{
    protected $signature = 'cache:warm';
    protected $description = 'Warm up application cache with frequently accessed data';

    public function handle()
    {
        $this->info('Warming up cache...');

        // Warm website content cache
        $this->warmWebsiteCache();

        $this->info('Cache warmed successfully!');
    }

    private function warmWebsiteCache()
    {
        $this->line('Warming website content cache...');

        // Hero sections
        Cache::remember('hero_sections', 3600, function () {
            return HeroSection::select('id', 'title', 'subtitle', 'button_text', 'is_active', 'order')
                ->orderBy('order')
                ->get();
        });

        // Testimonials
        Cache::remember('testimonials', 3600, function () {
            return Testimonial::select('id', 'name', 'course', 'message', 'rating', 'is_active')
                ->where('is_active', true)
                ->get();
        });

        // Events
        Cache::remember('events', 1800, function () {
            return Event::select('id', 'title', 'description', 'event_date', 'event_time', 'location')
                ->where('event_date', '>=', now())
                ->orderBy('event_date')
                ->get();
        });

        // Blog posts
        Cache::remember('blog_posts', 1800, function () {
            return BlogPost::with('author:id,name')
                ->select('id', 'title', 'excerpt', 'status', 'author_id', 'published_at', 'created_at')
                ->where('status', 'published')
                ->orderBy('published_at', 'desc')
                ->limit(10)
                ->get();
        });

        $this->line('Website content cache warmed.');
    }
}