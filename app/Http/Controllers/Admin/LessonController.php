<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->paginate(10);
        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('admin.lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        $course->lessons()->create([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'content' => $request->content,
            'video_url' => $request->video_url,
            'duration_minutes' => $request->duration_minutes,
            'order' => $request->order,
            'is_free' => $request->boolean('is_free'),
        ]);

        return redirect()->route('admin.courses.lessons.index', $course)->with('success', 'Lesson created successfully');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('admin.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        $lesson->update([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'content' => $request->content,
            'video_url' => $request->video_url,
            'duration_minutes' => $request->duration_minutes,
            'order' => $request->order,
            'is_free' => $request->boolean('is_free'),
        ]);

        return redirect()->route('admin.courses.lessons.index', $course)->with('success', 'Lesson updated successfully');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('admin.courses.lessons.index', $course)->with('success', 'Lesson deleted successfully');
    }
}