<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\BlogPost;
use App\Models\PageContent;
use App\Models\Course;
use App\Models\FeaturedCourse;
use App\Http\Requests\HeroSectionRequest;
use App\Http\Requests\TestimonialRequest;
use App\Http\Requests\EventRequest;
use App\Http\Requests\BlogPostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Services\SanitizationService;
use App\Services\FileUploadService;
use App\Services\ErrorHandlingService;

class WebsiteController extends Controller
{
    public function index()
    {
        return view('admin.website.index');
    }

    // Hero Sections
    public function heroSections(Request $request)
    {
        $query = HeroSection::query();
        
        if ($request->filled('search')) {
            $search = $request->validated()['search'] ?? $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('subtitle', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('page_filter')) {
            $query->where('page', $request->page_filter);
        }
        
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }
        
        $heroSections = $query->orderBy('order')->paginate(10)->withQueryString();
        
        return view('admin.website.hero-sections', compact('heroSections'));
    }

    public function storeHeroSection(HeroSectionRequest $request)
    {
        try {
            $data = $request->validated();
            
            // Handle secure image upload
            if ($request->hasFile('background_image')) {
                $data['background_image'] = FileUploadService::validateAndStore(
                    $request->file('background_image'), 
                    'image', 
                    'hero-images'
                );
            }

            $heroSection = HeroSection::create($data);
            
            // Clear cache
            Cache::forget('hero_sections');
            
            // Log admin action
            ErrorHandlingService::logAdminAction('hero_section_created', [
                'hero_section_id' => $heroSection->id,
                'title' => $data['title'],
                'page' => $data['page']
            ]);
            
            return redirect()->back()->with('success', 'Hero section created successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'hero_section_creation', $request->all());
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    public function updateHeroSection(HeroSectionRequest $request, $id)
    {
        try {
            $heroSection = HeroSection::findOrFail($id);
            $heroSection->update($request->validated());
            
            Cache::forget('hero_sections');
            
            ErrorHandlingService::logAdminAction('hero_section_updated', [
                'hero_section_id' => $id,
                'title' => $heroSection->title
            ]);
            
            return redirect()->back()->with('success', 'Hero section updated successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'hero_section_update');
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    // Testimonials
    public function testimonials(Request $request)
    {
        $query = Testimonial::query();
        
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('course', 'like', '%' . $search . '%')
                  ->orWhere('message', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }
        
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }
        
        $testimonials = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        
        return view('admin.website.testimonials', compact('testimonials'));
    }

    public function storeTestimonial(TestimonialRequest $request)
    {
        try {
            $data = $request->validated();
            $data['is_active'] = $request->boolean('is_active', true);

            $testimonial = Testimonial::create($data);
            Cache::forget('testimonials');
            
            ErrorHandlingService::logAdminAction('testimonial_created', [
                'testimonial_id' => $testimonial->id,
                'name' => $data['name'],
                'rating' => $data['rating']
            ]);
            
            return redirect()->back()->with('success', 'Testimonial created successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'testimonial_creation', $request->all());
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    // Events
    public function events()
    {
        $events = Cache::remember('events', 1800, function () {
            return Event::select('id', 'title', 'description', 'event_date', 'event_time', 'location')
                ->orderBy('event_date', 'desc')
                ->get();
        });
        return view('admin.website.events', compact('events'));
    }

    public function storeEvent(EventRequest $request)
    {
        try {
            $data = $request->validated();

            $event = Event::create($data);
            Cache::forget('events');
            
            ErrorHandlingService::logAdminAction('event_created', [
                'event_id' => $event->id,
                'title' => $data['title'],
                'event_date' => $data['event_date']
            ]);
            
            return redirect()->back()->with('success', 'Event created successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'event_creation', $request->all());
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    // Blog Posts
    public function blogPosts(Request $request)
    {
        $query = BlogPost::with('author:id,name');
        
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('excerpt', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }
        
        $posts = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        
        return view('admin.website.blog-posts', compact('posts'));
    }

    public function createBlogPost()
    {
        return view('admin.website.create-blog-post');
    }

    public function storeBlogPost(BlogPostRequest $request)
    {
        try {
            $data = $request->validated();
            $data['slug'] = str()->slug($request->title);
            $data['author_id'] = auth()->id();
            
            if ($request->status === 'published') {
                $data['published_at'] = now();
            }

            $blogPost = BlogPost::create($data);
            Cache::forget('blog_posts');
            
            ErrorHandlingService::logAdminAction('blog_post_created', [
                'blog_post_id' => $blogPost->id,
                'title' => $data['title'],
                'status' => $data['status']
            ]);
            
            return redirect()->route('admin.website.blog-posts')->with('success', 'Blog post created successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'blog_post_creation', $request->all());
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    // Page Content
    public function pageContent()
    {
        $contents = PageContent::all()->groupBy('page');
        return view('admin.website.page-content', compact('contents'));
    }

    public function storePageContent(Request $request)
    {
        $request->validate([
            'page' => 'required|string',
            'section' => 'required|string',
            'title' => 'nullable|string',
            'content' => 'required|string'
        ]);

        PageContent::updateOrCreate(
            ['page' => $request->page, 'section' => $request->section],
            $request->only(['page', 'section', 'title', 'content'])
        );

        return redirect()->back()->with('success', 'Page content updated successfully');
    }

    // Featured Courses
    public function featuredCourses()
    {
        $courses = Course::with('instructor')->where('status', 'published')->get();
        $featured = Course::whereHas('featuredCourse')->with('featuredCourse')->get();
        return view('admin.website.featured-courses', compact('courses', 'featured'));
    }

    public function showHeroSection($id)
    {
        $heroSection = HeroSection::findOrFail($id);
        return response()->json($heroSection);
    }

    public function destroyHeroSection($id)
    {
        try {
            $heroSection = HeroSection::findOrFail($id);
            $title = $heroSection->title;
            
            $heroSection->delete();
            Cache::forget('hero_sections');
            
            ErrorHandlingService::logAdminAction('hero_section_deleted', [
                'hero_section_id' => $id,
                'title' => $title
            ]);
            
            return redirect()->back()->with('success', 'Hero section deleted successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'hero_section_deletion', ['id' => $id]);
            return redirect()->back()->with('error', $error['user_message']);
        }
    }

    public function storeFeaturedCourse(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        
        FeaturedCourse::create([
            'course_id' => $request->course_id,
            'order' => FeaturedCourse::count() + 1
        ]);
        
        return redirect()->back()->with('success', 'Featured course added successfully');
    }
}