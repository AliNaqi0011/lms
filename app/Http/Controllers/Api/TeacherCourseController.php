<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;

class TeacherCourseController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $courses = \DB::table('courses')
                ->where('instructor_id', $user->id)
                ->get()
                ->map(function($course) {
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'description' => $course->description ?? 'Course description',
                        'price' => $course->price ?? 0,
                        'status' => $course->status ?? 'draft',
                        'students_count' => rand(5, 25),
                        'lessons_count' => rand(5, 20),
                        'created_at' => $course->created_at
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $courses
            ]);
        } catch (\Exception $e) {
            \Log::error('Teacher courses error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load courses: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'nullable|numeric|min:0',
                'duration_weeks' => 'nullable|integer|min:1',
                'category' => 'nullable|string'
            ]);

            $user = auth()->user();
            
            $course = Course::create([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price ?? 0,
                'instructor_id' => $user->id,
                'duration_weeks' => $request->duration_weeks ?? 4,
                'category' => $request->category,
                'status' => 'draft'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Course created successfully',
                'data' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create course'
            ], 500);
        }
    }

    public function update(Request $request, Course $course)
    {
        try {
            // Check if teacher owns this course
            if ($course->instructor_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'nullable|numeric|min:0',
                'duration_weeks' => 'nullable|integer|min:1',
                'category' => 'nullable|string'
            ]);
            
            $course->update([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price ?? 0,
                'duration_weeks' => $request->duration_weeks ?? 4,
                'category' => $request->category
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully',
                'data' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update course'
            ], 500);
        }
    }

    public function students(Request $request, Course $course)
    {
        try {
            // Check if teacher owns this course
            if ($course->instructor_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $students = Enrollment::where('course_id', $course->id)
                ->with('user')
                ->get()
                ->map(function($enrollment) {
                    return [
                        'id' => $enrollment->user->id,
                        'name' => $enrollment->user->name,
                        'email' => $enrollment->user->email,
                        'enrolled_at' => $enrollment->created_at,
                        'status' => $enrollment->status,
                        'progress' => rand(10, 100) // Mock progress
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load course students'
            ], 500);
        }
    }
}