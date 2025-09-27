<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class PaymentController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        $courseIds = Course::where('instructor_id', $teacher->id)->pluck('id');
        
        $payments = Enrollment::whereIn('course_id', $courseIds)
            ->where('status', 'approved')
            ->with(['user', 'course'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('teacher.payments.index', compact('payments'));
    }
}