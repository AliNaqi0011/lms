<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Mail\EnrollmentConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnrollmentController extends Controller
{
    public function courses()
    {
        $courses = Course::with(['instructor:id,name', 'category:id,name'])
            ->where('status', 'published')
            ->paginate(12);
        
        return view('student.courses', compact('courses'));
    }

    public function enroll(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        
        $course = Course::findOrFail($request->course_id);
        
        if (auth()->user()->enrollments()->where('course_id', $course->id)->exists()) {
            return response()->json(['message' => 'Already enrolled'], 400);
        }
        
        $enrollment = Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'paid_amount' => 0,
            'amount' => $course->price,
            'status' => 'payment_pending',
            'payment_status' => 'pending',
            'enrolled_at' => now()
        ]);
        
        // Send confirmation email
        Mail::to(auth()->user()->email)->send(new EnrollmentConfirmation($enrollment));
        
        return response()->json(['message' => 'Enrolled successfully']);
    }
}