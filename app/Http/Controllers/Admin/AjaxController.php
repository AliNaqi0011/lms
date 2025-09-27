<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Carbon\Carbon;

class AjaxController extends Controller
{
    public function getDashboardStats()
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_courses' => Course::count(),
            'active_enrollments' => Enrollment::whereIn('status', ['active', 'pending'])->count(),
            'total_revenue' => Enrollment::sum('paid_amount') ?: 0,
            'pending_enrollments' => Enrollment::where('status', 'pending')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_enrollments_today' => Enrollment::whereDate('created_at', today())->count(),
            'revenue_today' => Enrollment::whereDate('created_at', today())->sum('paid_amount')
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }

    public function getRecentActivity()
    {
        $notifications = [];
        
        // Recent enrollments
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(5)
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

        return response()->json(['success' => true, 'data' => $notifications]);
    }

    public function getEnrollmentChart()
    {
        $enrollmentChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Enrollment::whereDate('created_at', $date)->count();
            $enrollmentChart[] = [
                'date' => $date->format('M d'),
                'enrollments' => $count
            ];
        }

        return response()->json(['success' => true, 'data' => $enrollmentChart]);
    }
}