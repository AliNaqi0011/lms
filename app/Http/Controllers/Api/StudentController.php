<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Services\ErrorHandlingService;

class StudentController extends Controller
{
    public function getDashboardStats()
    {
        try {
            $user = auth()->user();
            $cacheKey = "student_dashboard_{$user->id}";
            
            $stats = Cache::remember($cacheKey, 300, function () use ($user) {
                $enrollments = $user->enrollments()->with('course')->get();
                
                return [
                    'total_courses' => $enrollments->count(),
                    'completed_courses' => $enrollments->where('status', 'completed')->count(),
                    'in_progress_courses' => $enrollments->where('status', 'active')->count(),
                    'total_study_hours' => round($user->lessonProgress()->sum('watch_time_seconds') / 3600, 1)
                ];
            });

            return response()->json(['success' => true, 'data' => $stats]);
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'student_dashboard', ['user_id' => auth()->id()]);
            return response()->json($error, 500);
        }
    }

    public function getEnrolledCourses()
    {
        try {
            $user = auth()->user();
            $cacheKey = "student_courses_{$user->id}";
            
            $courses = Cache::remember($cacheKey, 600, function () use ($user) {
                return $user->enrollments()
                    ->with([
                        'course.instructor:id,name',
                        'course.lessons:id,course_id'
                    ])
                    ->get()
                    ->map(function($enrollment) use ($user) {
                        $course = $enrollment->course;
                        $totalLessons = $course->lessons->count();
                        
                        $completedLessons = DB::table('lesson_progress')
                            ->where('user_id', $user->id)
                            ->whereIn('lesson_id', $course->lessons->pluck('id'))
                            ->where('is_completed', true)
                            ->count();
                        
                        return [
                            'id' => $course->id,
                            'title' => $course->title,
                            'instructor_name' => $course->instructor->name,
                            'progress_percentage' => $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0,
                            'enrollment_status' => $enrollment->status,
                            'enrolled_at' => $enrollment->enrolled_at->format('Y-m-d')
                        ];
                    });
            });

            return response()->json(['success' => true, 'data' => $courses]);
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'student_courses', ['user_id' => auth()->id()]);
            return response()->json($error, 500);
        }
    }

    public function assignments()
    {
        $user = auth()->user();
        $cacheKey = "student_assignments_{$user->id}";
        
        $assignments = Cache::remember($cacheKey, 300, function () use ($user) {
            $courseIds = $user->enrollments()->pluck('course_id');
            
            return Assignment::whereIn('course_id', $courseIds)
                ->with([
                    'course:id,title',
                    'submissions' => function($q) use ($user) {
                        $q->where('user_id', $user->id)->select('id', 'assignment_id', 'marks', 'feedback', 'status');
                    }
                ])
                ->select('id', 'title', 'description', 'course_id', 'due_date', 'max_marks')
                ->get()
                ->map(function($assignment) {
                    $submission = $assignment->submissions->first();
                    return [
                        'id' => $assignment->id,
                        'title' => $assignment->title,
                        'description' => $assignment->description,
                        'course' => $assignment->course->title,
                        'due_date' => $assignment->due_date->format('M d, Y'),
                        'max_marks' => $assignment->max_marks,
                        'submitted' => $submission ? true : false,
                        'marks' => $submission ? $submission->marks : null,
                        'feedback' => $submission ? $submission->feedback : null,
                        'status' => $submission ? $submission->status : 'pending'
                    ];
                });
        });

        return response()->json(['data' => $assignments]);
    }

    public function quizzes()
    {
        $user = auth()->user();
        $cacheKey = "student_quizzes_{$user->id}";
        
        $quizzes = Cache::remember($cacheKey, 600, function () use ($user) {
            $courseIds = $user->enrollments()->pluck('course_id');
            
            return Quiz::whereIn('course_id', $courseIds)
                ->with('course:id,title')
                ->withCount('questions')
                ->select('id', 'title', 'course_id', 'time_limit_minutes', 'max_attempts', 'passing_score')
                ->get()
                ->map(function($quiz) {
                    return [
                        'id' => $quiz->id,
                        'title' => $quiz->title,
                        'course' => $quiz->course->title,
                        'questions' => $quiz->questions_count,
                        'time_limit' => $quiz->time_limit_minutes,
                        'max_attempts' => $quiz->max_attempts,
                        'passing_score' => $quiz->passing_score
                    ];
                });
        });

        return response()->json(['data' => $quizzes]);
    }

    public function materials()
    {
        $user = auth()->user();
        $cacheKey = "student_materials_{$user->id}";
        
        $materials = Cache::remember($cacheKey, 1800, function () use ($user) {
            $courseIds = $user->enrollments()->pluck('course_id');
            
            return Course::whereIn('id', $courseIds)
                ->with('lessons:id,title,course_id')
                ->select('id', 'title')
                ->get()
                ->flatMap(function($course) {
                    return $course->lessons->map(function($lesson) use ($course) {
                        return [
                            'id' => $lesson->id,
                            'title' => $lesson->title,
                            'course' => $course->title,
                            'type' => 'pdf',
                            'size' => '2.5 MB',
                            'download_url' => '/api/materials/' . $lesson->id . '/download'
                        ];
                    });
                });
        });

        return response()->json(['data' => $materials]);
    }

    public function notifications()
    {
        $user = auth()->user();
        
        // Get recent assignments, quizzes, and course updates
        $notifications = collect();
        
        // Assignment notifications
        $courseIds = $user->enrollments()->pluck('course_id');
        $recentAssignments = Assignment::whereIn('course_id', $courseIds)
            ->where('created_at', '>', now()->subDays(7))
            ->with('course')
            ->get()
            ->map(function($assignment) {
                return [
                    'id' => 'assignment_' . $assignment->id,
                    'type' => 'assignment',
                    'title' => 'New Assignment: ' . $assignment->title,
                    'message' => 'Due: ' . $assignment->due_date->format('M d, Y'),
                    'course' => $assignment->course->title,
                    'created_at' => $assignment->created_at,
                    'read' => false
                ];
            });
        
        $notifications = $notifications->merge($recentAssignments);
        
        return response()->json(['data' => $notifications->sortByDesc('created_at')->values()]);
    }

    public function prayerTimes()
    {
        return response()->json([
            'fajr' => '5:30 AM',
            'dhuhr' => '12:45 PM',
            'asr' => '4:20 PM',
            'maghrib' => '6:55 PM',
            'isha' => '8:15 PM'
        ]);
    }
}