<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function enrolled(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            
            if ($user->role !== 'student') {
                return response()->json([
                    'success' => true,
                    'data' => []
                ]);
            }
            
            $enrollments = Enrollment::with(['course' => function($query) {
                    $query->select('id', 'title', 'instructor_id');
                }, 'course.instructor:id,name'])
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->paginate(10);
            
            $courses = $enrollments->map(function($enrollment) {
                if ($enrollment->course) {
                    return [
                        'id' => $enrollment->course->id,
                        'title' => htmlspecialchars($enrollment->course->title, ENT_QUOTES, 'UTF-8'),
                        'instructor' => $enrollment->course->instructor ? 
                            htmlspecialchars($enrollment->course->instructor->name, ENT_QUOTES, 'UTF-8') : 
                            'Islamic Scholar',
                        'progress' => $enrollment->progress ?? 0,
                        'enrollment_date' => $enrollment->created_at->format('Y-m-d')
                    ];
                }
                return null;
            })->filter()->values();
            
            return response()->json([
                'success' => true,
                'data' => $courses,
                'pagination' => [
                    'current_page' => $enrollments->currentPage(),
                    'total_pages' => $enrollments->lastPage(),
                    'total_items' => $enrollments->total()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load enrolled courses', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load enrolled courses'
            ], 500);
        }
    }

    public function publicCourses(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'page' => 'integer|min:1',
                'per_page' => 'integer|min:1|max:50',
                'category' => 'string|max:100',
                'level' => 'in:beginner,intermediate,advanced',
                'search' => 'string|max:255'
            ]);
            
            $query = Course::with(['instructor:id,name', 'category:id,name'])
                ->where('status', 'published')
                ->select('id', 'title', 'description', 'price', 'duration_hours', 'level', 'instructor_id', 'category_id', 'created_at');
            
            if ($request->filled('search')) {
                $search = htmlspecialchars($request->search, ENT_QUOTES, 'UTF-8');
                $query->where(function($q) use ($search) {
                    $q->where('title', 'LIKE', '%' . $search . '%')
                      ->orWhere('description', 'LIKE', '%' . $search . '%');
                });
            }
            
            if ($request->filled('level')) {
                $query->where('level', $request->level);
            }
            
            if ($request->filled('category')) {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('name', 'LIKE', '%' . htmlspecialchars($request->category, ENT_QUOTES, 'UTF-8') . '%');
                });
            }
            
            $perPage = min($request->get('per_page', 12), 50);
            $courses = $query->orderBy('created_at', 'desc')->paginate($perPage);
            
            $coursesData = $courses->map(function($course) {
                return [
                    'id' => $course->id,
                    'title' => htmlspecialchars($course->title, ENT_QUOTES, 'UTF-8'),
                    'description' => htmlspecialchars($course->description, ENT_QUOTES, 'UTF-8'),
                    'price' => number_format($course->price, 2),
                    'duration_hours' => $course->duration_hours,
                    'level' => $course->level,
                    'instructor' => $course->instructor ? 
                        htmlspecialchars($course->instructor->name, ENT_QUOTES, 'UTF-8') : 
                        'Islamic Scholar',
                    'category' => $course->category ? 
                        htmlspecialchars($course->category->name, ENT_QUOTES, 'UTF-8') : 
                        null
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $coursesData,
                'pagination' => [
                    'current_page' => $courses->currentPage(),
                    'total_pages' => $courses->lastPage(),
                    'total_items' => $courses->total(),
                    'per_page' => $courses->perPage()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load public courses', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load courses'
            ], 500);
        }
    }

    public function show(Request $request, $id): JsonResponse
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid course ID'
                ], 400);
            }
            
            $course = Course::with([
                'instructor:id,name,email',
                'category:id,name',
                'lessons' => function($query) {
                    $query->select('id', 'course_id', 'title', 'duration_minutes')
                          ->where('status', 'published')
                          ->orderBy('order');
                }
            ])
            ->where('status', 'published')
            ->find($id);
            
            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'Course not found'
                ], 404);
            }
            
            $courseData = [
                'id' => $course->id,
                'title' => htmlspecialchars($course->title, ENT_QUOTES, 'UTF-8'),
                'description' => htmlspecialchars($course->description, ENT_QUOTES, 'UTF-8'),
                'price' => number_format($course->price, 2),
                'duration_hours' => $course->duration_hours,
                'level' => $course->level,
                'instructor' => [
                    'name' => $course->instructor ? 
                        htmlspecialchars($course->instructor->name, ENT_QUOTES, 'UTF-8') : 
                        'Islamic Scholar',
                    'email' => $course->instructor ? 
                        htmlspecialchars($course->instructor->email, ENT_QUOTES, 'UTF-8') : 
                        null
                ],
                'category' => $course->category ? 
                    htmlspecialchars($course->category->name, ENT_QUOTES, 'UTF-8') : 
                    null,
                'lessons_count' => $course->lessons->count(),
                'total_duration' => $course->lessons->sum('duration_minutes'),
                'created_at' => $course->created_at->format('Y-m-d')
            ];
            
            return response()->json([
                'success' => true,
                'data' => $courseData
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load course details', [
                'course_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load course details'
            ], 500);
        }
    }
}