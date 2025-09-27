<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('status', 'published')
            ->with(['category', 'instructor'])
            ->get();
        $categories = Category::where('status', 'active')->get();
        
        return view('student.courses.index', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        $course->load(['category', 'instructor', 'lessons']);
        $isEnrolled = $course->enrollments()->where('user_id', auth()->id())->exists();
        
        return view('student.courses.show', compact('course', 'isEnrolled'));
    }
}