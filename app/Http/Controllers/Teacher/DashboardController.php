<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        
        $courses = Course::where('instructor_id', $teacher->id)->get();
        $totalStudents = Enrollment::whereIn('course_id', $courses->pluck('id'))->count();
        $totalEarnings = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->where('status', 'approved')
            ->sum('amount');
        
        return view('teacher.dashboard', compact('courses', 'totalStudents', 'totalEarnings'));
    }
}