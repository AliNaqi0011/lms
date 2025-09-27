<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use App\Mail\EnrollmentApproved;
use App\Mail\PaymentReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EnrollmentController extends Controller
{
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first to enroll in courses.'
            ], 401);
        }

        $request->validate([
            'course_name' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string'
        ]);

        $enrollment = Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'paid_amount' => (float) $request->amount,
            'amount' => (float) $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'enrolled_at' => now()
        ]);

        // Send payment confirmation email
        try {
            $student = Auth::user();
            Mail::to($student->email)->send(new PaymentReceived($enrollment, $student));
        } catch (\Exception $e) {
            \Log::error('Failed to send payment confirmation email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Enrollment successful! Payment confirmation email sent.',
            'data' => [
                'enrollment_id' => $enrollment->id,
                'course_name' => $enrollment->course_name,
                'amount' => $enrollment->amount,
                'status' => 'pending_approval'
            ]
        ]);
    }

    public function adminIndex()
    {
        try {
            $enrollments = Enrollment::with([
                'user:id,name,email,phone', 
                'course:id,title,category_id',
                'course.category:id,name'
            ])
            ->latest()
            ->get();

            return view('admin.enrollments.index', compact('enrollments'));
        } catch (\Exception $e) {
            \Log::error('Enrollments index error: ' . $e->getMessage());
            
            return view('admin.enrollments.index', [
                'enrollments' => collect()
            ])->with('error', 'Unable to load enrollments. Please try again.');
        }
    }

    public function studentsIndex()
    {
        try {
            $enrollments = Enrollment::with([
                'user:id,name,email,phone', 
                'course:id,title,category_id',
                'course.category:id,name'
            ])
            ->latest()
            ->get();

            return view('admin.students.index', compact('enrollments'));
        } catch (\Exception $e) {
            \Log::error('Students index error: ' . $e->getMessage());
            
            return view('admin.students.index', [
                'enrollments' => collect()
            ])->with('error', 'Unable to load students. Please try again.');
        }
    }

    public function approve(Request $request, Enrollment $enrollment)
    {
        try {
            $request->validate([
                'teacher_id' => 'required|exists:users,id'
            ]);

            $teacher = User::findOrFail($request->teacher_id);
            
            if ($teacher->role !== 'teacher') {
                return redirect()->back()->with('error', 'Selected user is not a teacher.');
            }

            \DB::table('teacher_student_assignments')->updateOrInsert(
                [
                    'teacher_id' => $request->teacher_id,
                    'student_id' => $enrollment->user_id,
                    'course_id' => $enrollment->course_id
                ],
                [
                    'assigned_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            $enrollment->update(['status' => 'active']);

            try {
                $student = $enrollment->user;
                $course = $enrollment->course;
                
                if ($student && $course && $student->email) {
                    Mail::to($student->email)->send(new EnrollmentApproved(
                        $enrollment, 
                        $student, 
                        $course,
                        [
                            'email' => $student->email,
                            'password' => 'Use your registered password',
                            'teacher_name' => $teacher->name
                        ]
                    ));
                }
            } catch (\Exception $e) {
                \Log::error('Email error: ' . $e->getMessage());
            }

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Enrollment approved! {$teacher->name} assigned as teacher."
                ]);
            }
            
            return redirect()->back()->with('success', 
                "Enrollment approved! {$teacher->name} assigned as teacher."
            );
            
        } catch (\Exception $e) {
            \Log::error('Approval error: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to approve enrollment: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to approve enrollment.');
        }
    }

    public function reject(Enrollment $enrollment)
    {
        try {
            $enrollment->update(['status' => 'cancelled']);
            
            // Remove any teacher assignments
            \DB::table('teacher_student_assignments')
                ->where('student_id', $enrollment->user_id)
                ->where('course_id', $enrollment->course_id)
                ->delete();

            return redirect()->back()->with('success', 
                'Enrollment has been rejected and teacher assignment removed.'
            );
        } catch (\Exception $e) {
            \Log::error('Rejection error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to reject enrollment.');
        }
    }
}