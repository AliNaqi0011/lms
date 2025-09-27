<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Real enrollment trends (last 7 days)
        $enrollmentChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Enrollment::whereDate('created_at', $date)->count();
            $enrollmentChart[] = [
                'date' => $date->format('M d'),
                'enrollments' => $count
            ];
        }
        
        // Real enrollment status breakdown
        $categoryData = [
            ['name' => 'Active', 'count' => Enrollment::where('status', 'active')->count()],
            ['name' => 'Completed', 'count' => Enrollment::where('status', 'completed')->count()],
            ['name' => 'Pending', 'count' => Enrollment::where('status', 'pending')->count()],
            ['name' => 'Cancelled', 'count' => Enrollment::where('status', 'cancelled')->count()]
        ];
        
        // Real popular courses
        $popularCourses = Course::select('courses.title')
            ->leftJoin('enrollments', 'courses.id', '=', 'enrollments.course_id')
            ->selectRaw('courses.title, COUNT(enrollments.id) as enrollments_count')
            ->groupBy('courses.id', 'courses.title')
            ->orderBy('enrollments_count', 'desc')
            ->take(3)
            ->get()
            ->map(function ($course) {
                return [
                    'title' => $course->title,
                    'enrollments' => $course->enrollments_count
                ];
            });
        
        // Real notifications
        $notifications = [];
        
        // Recent enrollments
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(2)
            ->get();
            
        foreach ($recentEnrollments as $enrollment) {
            if ($enrollment->user && $enrollment->course) {
                $notifications[] = [
                    'title' => 'New Enrollment',
                    'message' => $enrollment->user->name . ' enrolled in ' . $enrollment->course->title,
                    'icon' => 'fa-user-plus',
                    'time' => $enrollment->created_at->diffForHumans(),
                    'type' => 'enrollment'
                ];
            }
        }
        
        // Recent payments
        $recentPayments = Enrollment::with('user')
            ->where('paid_amount', '>', 0)
            ->latest()
            ->take(2)
            ->get();
            
        foreach ($recentPayments as $payment) {
            if ($payment->user) {
                $notifications[] = [
                    'title' => 'Payment Received',
                    'message' => '$' . number_format($payment->paid_amount, 2) . ' from ' . $payment->user->name,
                    'icon' => 'fa-dollar-sign',
                    'time' => $payment->created_at->diffForHumans(),
                    'type' => 'payment'
                ];
            }
        }
        
        // Fallback notifications if no real data
        if (empty($notifications)) {
            $notifications = [
                [
                    'title' => 'System Ready',
                    'message' => 'Islamic LMS admin panel is operational',
                    'icon' => 'fa-check-circle',
                    'time' => 'Now',
                    'type' => 'system'
                ]
            ];
        }
        
        // Calculate real growth stats
        $lastWeekUsers = User::where('created_at', '>=', Carbon::now()->subWeek())->count();
        $lastWeekCourses = Course::where('created_at', '>=', Carbon::now()->subWeek())->count();
        $lastWeekEnrollments = Enrollment::where('created_at', '>=', Carbon::now()->subWeek())->count();
        $lastWeekRevenue = Enrollment::where('created_at', '>=', Carbon::now()->subWeek())->sum('paid_amount');
        
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $totalRevenue = Enrollment::sum('paid_amount') ?: 0;
        
        $stats = [
            'total_users' => $totalUsers,
            'total_students' => User::where('role', 'student')->count(),
            'total_courses' => $totalCourses,
            'active_enrollments' => Enrollment::whereIn('status', ['active', 'pending'])->count(),
            'completed_enrollments' => Enrollment::where('status', 'completed')->count(),
            'total_revenue' => number_format($totalRevenue, 2),
            'active_teachers' => User::where('role', 'teacher')->where('is_active', true)->count(),
            'pending_enrollments' => Enrollment::where('status', 'pending')->count(),
            'completion_rate' => $totalEnrollments > 0 ? round((Enrollment::where('status', 'completed')->count() / $totalEnrollments) * 100, 1) : 0,
            'popular_courses' => $popularCourses,
            'pending_approvals' => [
                'enrollments' => Enrollment::whereIn('status', ['pending', 'payment_pending'])->count(),
                'courses' => Course::where('status', 'draft')->count(),
                'teachers' => User::where('role', 'teacher')->where('is_active', false)->count()
            ],
            'enrollment_chart' => $enrollmentChart,
            'category_data' => $categoryData,
            'growth_stats' => [
                'users_growth' => $totalUsers > 0 ? round(($lastWeekUsers / max($totalUsers - $lastWeekUsers, 1)) * 100, 1) : 0,
                'courses_growth' => $totalCourses > 0 ? round(($lastWeekCourses / max($totalCourses - $lastWeekCourses, 1)) * 100, 1) : 0,
                'enrollments_growth' => $totalEnrollments > 0 ? round(($lastWeekEnrollments / max($totalEnrollments - $lastWeekEnrollments, 1)) * 100, 1) : 0,
                'revenue_growth' => $totalRevenue > 0 ? round(($lastWeekRevenue / max($totalRevenue - $lastWeekRevenue, 1)) * 100, 1) : 0
            ],
            'recent_activity' => [
                'new_users_today' => User::whereDate('created_at', today())->count(),
                'new_enrollments_today' => Enrollment::whereDate('created_at', today())->count(),
                'revenue_today' => Enrollment::whereDate('created_at', today())->sum('paid_amount')
            ]
        ];
        
        return view('admin.dashboard', compact('stats', 'notifications'));
    }
}