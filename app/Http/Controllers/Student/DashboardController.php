<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = Cache::remember("student_dashboard_{$user->id}", 300, function () use ($user) {
            $enrollments = $user->enrollments()->with('course')->get();
            
            return [
                'total_courses' => $enrollments->count(),
                'completed_courses' => $enrollments->where('status', 'completed')->count(),
                'in_progress' => $enrollments->where('status', 'active')->count(),
                'study_hours' => round($user->lessonProgress()->sum('watch_time_seconds') / 3600, 1),
                'recent_courses' => $enrollments->take(3)
            ];
        });
        
        return view('dashboard', compact('stats'));
    }
}