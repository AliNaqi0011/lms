<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->with('category')->get();
        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('teacher.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'instructor_id' => auth()->id(),
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => 'pending',
        ]);

        return redirect()->route('teacher.courses.index')->with('success', 'Course created successfully!');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        $categories = Category::where('status', 'active')->get();
        return view('teacher.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
        ]);

        $course->update($request->only(['title', 'description', 'category_id', 'price', 'duration']));

        return redirect()->route('teacher.courses.index')->with('success', 'Course updated successfully!');
    }
}