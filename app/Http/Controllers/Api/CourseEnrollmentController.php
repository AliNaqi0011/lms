<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use App\Mail\StudentCredentials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class CourseEnrollmentController extends Controller
{
    public function getCourses()
    {
        $courses = Course::with(['category', 'instructor'])
            ->where('status', 'published')
            ->get()
            ->map(function($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'description' => $course->description ?? 'Learn and master this Islamic subject with expert guidance.',
                    'short_description' => $course->short_description ?? substr($course->title, 0, 50) . '...',
                    'price' => number_format($course->price, 2),
                    'thumbnail' => $course->thumbnail,
                    'level' => $course->level ?? 'Beginner',
                    'duration_hours' => $course->duration_hours ?? 30,
                    'category' => $course->category?->name ?? 'Islamic Studies',
                    'instructor' => $course->instructor?->name ?? 'Islamic Scholar',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    public function enrollStudent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email',
            'student_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|string',
            'stripe_payment_intent_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Get course
            $course = Course::findOrFail($request->course_id);
            
            // Check if user already exists
            $existingUser = User::where('email', $request->student_email)->first();
            
            if ($existingUser) {
                $student = $existingUser;
                $password = null;
            } else {
                // Generate random password
                $password = 'Islamic' . rand(1000, 9999);
                
                // Create student account
                $student = User::create([
                    'name' => $request->student_name,
                    'email' => $request->student_email,
                    'phone' => $request->student_phone,
                    'password' => Hash::make($password),
                    'role' => 'student',
                ]);
                
                // Send credentials email
                try {
                    Mail::to($student->email)->send(new StudentCredentials($student, $password, $course->title));
                } catch (\Exception $e) {
                    \Log::error('Failed to send credentials email: ' . $e->getMessage());
                }
            }

            // Create enrollment
            $enrollment = Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'paid_amount' => $course->price,
                'amount' => $course->price,
                'payment_method' => $request->payment_method,
                'enrolled_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Enrollment successful! Admin will assign a teacher soon.',
                'data' => [
                    'student_id' => $student->id,
                    'enrollment_id' => $enrollment->id,
                    'default_password' => 'password123'
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Enrollment failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Enrollment failed: ' . $e->getMessage()
            ], 500);
        }
    }
}