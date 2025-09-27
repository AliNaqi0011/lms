<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class StudentController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        
        // Get students directly assigned to this teacher
        $enrollments = Enrollment::where('teacher_id', $teacher->id)
            ->where('status', 'active')
            ->with(['user', 'course'])
            ->get();
            
        return view('teacher.students.index', compact('enrollments'));
    }
}