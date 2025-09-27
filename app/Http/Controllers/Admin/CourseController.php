<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\ErrorHandlingService;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['instructor:id,name', 'category:id,name']);
        
        if ($request->filled('search')) {
            $searchTerm = \App\Services\SanitizationService::sanitizeInput($request->search);
            $query->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $courses = $query->paginate(10)->withQueryString();
        
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $instructors = User::where('role', 'teacher')->get();
        
        return view('admin.courses.create', compact('categories', 'instructors'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'instructor_id' => 'required|exists:users,id',
                'price' => 'required|numeric|min:0',
                'duration_hours' => 'required|integer|min:1'
            ]);

            $course = Course::create([
                'title' => $request->title,
                'slug' => str()->slug($request->title),
                'description' => $request->description,
                'category_id' => $request->category_id,
                'instructor_id' => $request->instructor_id,
                'price' => $request->price,
                'duration_hours' => $request->duration_hours,
                'level' => $request->level ?? 'beginner',
                'status' => 'draft'
            ]);

            ErrorHandlingService::logAdminAction('course_created', [
                'course_id' => $course->id,
                'title' => $course->title
            ]);

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course created successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'course_creation');
            return back()->with('error', $error['user_message']);
        }
    }

    public function show(Course $course)
    {
        $course->load(['instructor:id,name', 'category:id,name', 'lessons']);
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $categories = Category::where('is_active', true)->get();
        $instructors = User::where('role', 'teacher')->get();
        
        return view('admin.courses.edit', compact('course', 'categories', 'instructors'));
    }

    public function update(Request $request, Course $course)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'instructor_id' => 'required|exists:users,id',
                'price' => 'required|numeric|min:0',
                'duration_hours' => 'required|integer|min:1'
            ]);

            $course->update([
                'title' => $request->title,
                'slug' => str()->slug($request->title),
                'description' => $request->description,
                'category_id' => $request->category_id,
                'instructor_id' => $request->instructor_id,
                'price' => $request->price,
                'duration_hours' => $request->duration_hours,
                'level' => $request->level ?? 'beginner'
            ]);

            ErrorHandlingService::logAdminAction('course_updated', [
                'course_id' => $course->id,
                'title' => $course->title
            ]);

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course updated successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'course_update');
            return back()->with('error', $error['user_message']);
        }
    }

    public function destroy(Course $course)
    {
        try {
            $course->delete();
            
            ErrorHandlingService::logAdminAction('course_deleted', [
                'course_id' => $course->id,
                'title' => $course->title
            ]);
            
            return redirect()->route('admin.courses.index')
                ->with('success', 'Course deleted successfully');
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'course_deletion');
            return back()->with('error', $error['user_message']);
        }
    }

    public function approve(Course $course)
    {
        $course->update(['status' => 'published']);
        
        ErrorHandlingService::logAdminAction('course_approved', [
            'course_id' => $course->id,
            'title' => $course->title
        ]);
        
        return back()->with('success', 'Course approved successfully');
    }
}