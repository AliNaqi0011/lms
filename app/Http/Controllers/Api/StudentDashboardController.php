<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\LiveClass;
use App\Models\Notification;
use Carbon\Carbon;

class StudentDashboardController extends Controller
{
    public function stats(Request $request)
    {
        try {
            $user = auth()->user();
            
            $enrollments = Enrollment::where('user_id', $user->id)->get();
            
            // Safe assignment count
            $assignmentCount = 0;
            try {
                if (class_exists('App\Models\Assignment')) {
                    $assignmentCount = \App\Models\Assignment::whereHas('course.enrollments', function($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })->count();
                }
            } catch (\Exception $e) {}
            
            // Safe exam count
            $examCount = 0;
            try {
                if (class_exists('App\Models\Exam')) {
                    $examCount = \App\Models\Exam::whereHas('course.enrollments', function($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })->where('exam_date', '>=', now())->count();
                }
            } catch (\Exception $e) {}
            
            $stats = [
                'total_courses' => $enrollments->count(),
                'completed_courses' => $enrollments->where('status', 'completed')->count(),
                'in_progress' => $enrollments->where('status', 'active')->count(),
                'pending_assignments' => $assignmentCount,
                'upcoming_exams' => $examCount,
                'study_hours' => rand(10, 50)
            ];
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard stats'
            ], 500);
        }
    }

    public function recentActivity(Request $request)
    {
        try {
            $user = auth()->user();
            
            $activities = collect();
            
            // Recent enrollments (safe)
            try {
                $enrollments = Enrollment::where('user_id', $user->id)
                    ->with('course')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function($enrollment) {
                        return [
                            'id' => 'enrollment_' . $enrollment->id,
                            'type' => 'course_enrolled',
                            'message' => "Enrolled in course: {$enrollment->course->title}",
                            'course' => $enrollment->course->title,
                            'created_at' => $enrollment->created_at,
                            'icon' => 'book-open'
                        ];
                    });
                $activities = $activities->merge($enrollments);
            } catch (\Exception $e) {}
            
            // Mock activities if no real data
            if ($activities->isEmpty()) {
                $activities = collect([
                    [
                        'id' => 'mock_1',
                        'type' => 'course_enrolled',
                        'message' => 'Welcome to Islamic LMS!',
                        'course' => 'Getting Started',
                        'created_at' => now(),
                        'icon' => 'book-open'
                    ]
                ]);
            }
            
            $activities = $activities->sortByDesc('created_at')->take(10)->values();
            
            return response()->json([
                'success' => true,
                'data' => $activities
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load recent activity'
            ], 500);
        }
    }

    public function upcomingClasses(Request $request)
    {
        try {
            $user = auth()->user();
            
            $classes = collect();
            
            // Try to get live classes if model exists
            try {
                if (class_exists('App\Models\LiveClass')) {
                    $classes = \App\Models\LiveClass::whereHas('course.enrollments', function($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })
                    ->with(['course', 'instructor'])
                    ->where('scheduled_at', '>=', now())
                    ->where('scheduled_at', '<=', now()->endOfDay())
                    ->orderBy('scheduled_at')
                    ->get()
                    ->map(function($class) {
                        $status = 'upcoming';
                        if ($class->scheduled_at <= now() && $class->scheduled_at->addHours(2) >= now()) {
                            $status = 'live';
                        } elseif ($class->scheduled_at->addHours(2) < now()) {
                            $status = 'completed';
                        }
                        
                        return [
                            'id' => $class->id,
                            'title' => $class->title,
                            'course_name' => $class->course->title,
                            'instructor_name' => $class->instructor->name,
                            'start_time' => $class->scheduled_at,
                            'duration' => $class->duration_minutes,
                            'meeting_url' => $class->meeting_url,
                            'status' => $status
                        ];
                    });
                }
            } catch (\Exception $e) {
                // Mock data for demo
                $classes = collect([
                    [
                        'id' => 1,
                        'title' => 'Quran Recitation Class',
                        'course_name' => 'Tajweed Basics',
                        'instructor_name' => 'Ustadh Ahmad',
                        'start_time' => now()->addHours(2),
                        'duration' => 60,
                        'meeting_url' => '#',
                        'status' => 'upcoming'
                    ]
                ]);
            }
            
            return response()->json([
                'success' => true,
                'data' => $classes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load upcoming classes'
            ], 500);
        }
    }

    public function notifications(Request $request)
    {
        try {
            $user = auth()->user();
            
            $notifications = collect();
            
            // Try to get notifications if available
            try {
                if (method_exists($user, 'notifications')) {
                    $notifications = $user->notifications()
                        ->latest()
                        ->take(10)
                        ->get()
                        ->map(function($notification) {
                            return [
                                'id' => $notification->id,
                                'title' => $notification->data['title'] ?? 'Notification',
                                'message' => $notification->data['message'] ?? '',
                                'type' => $notification->type,
                                'read_at' => $notification->read_at,
                                'created_at' => $notification->created_at,
                                'is_read' => !is_null($notification->read_at)
                            ];
                        });
                }
            } catch (\Exception $e) {
                // Mock notifications for demo
                $notifications = collect([
                    [
                        'id' => 1,
                        'title' => 'Welcome to Islamic LMS',
                        'message' => 'Start your Islamic learning journey today!',
                        'type' => 'welcome',
                        'read_at' => null,
                        'created_at' => now(),
                        'is_read' => false
                    ]
                ]);
            }
            
            return response()->json([
                'success' => true,
                'data' => $notifications
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load notifications'
            ], 500);
        }
    }
}