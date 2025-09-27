<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\BlogPost;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    public function heroSections($page = null)
    {
        $query = HeroSection::where('is_active', true)->orderBy('order');
        
        if ($page) {
            $page = htmlspecialchars(strip_tags($page), ENT_QUOTES, 'UTF-8');
            $query->where('page', $page);
        }
        
        $heroSections = $query->get();
        
        return response()->json(['success' => true, 'data' => $heroSections]);
    }

    public function testimonials()
    {
        $testimonials = Cache::remember('api_testimonials', 3600, function () {
            return Testimonial::where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get();
        });
        
        return response()->json(['success' => true, 'data' => $testimonials]);
    }

    public function events()
    {
        $events = Event::where('event_date', '>=', now())
            ->orderBy('event_date')
            ->get();
        
        return response()->json(['success' => true, 'data' => $events]);
    }

    public function blogPosts()
    {
        $posts = BlogPost::with('author:id,name')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->paginate(10);
        
        return response()->json(['success' => true, 'data' => $posts]);
    }

    public function publicCourses()
    {
        $courses = Course::with(['instructor:id,name', 'category:id,name'])
            ->where('status', 'published')
            ->paginate(12);
        
        return response()->json(['success' => true, 'data' => $courses]);
    }
}