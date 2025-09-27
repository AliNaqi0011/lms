<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\AssignmentSubmission;

class TeacherController extends Controller
{
    public function courses(Request $request)
    {
        $teacherId = auth()->id();

        $courses = Course::withCount([
                'lessons',
                'activeEnrollments as students_count'
            ])
            ->where('instructor_id', $teacherId)
            ->get()
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'description' => $course->description,
                    'price' => (float) ($course->price ?? 0),
                    'status' => $course->status ?? 'draft',
                    'students_count' => (int) ($course->students_count ?? 0),
                    'lessons_count' => (int) ($course->lessons_count ?? 0),
                ];
            });

        return response()->json(['success' => true, 'data' => $courses]);
    }

    public function assignedStudents(Request $request)
    {
        $teacherId = auth()->id();

        $enrollments = Enrollment::with(['user:id,name,email', 'course:id,title'])
            ->where('teacher_id', $teacherId)
            ->where('status', 'active')
            ->orderByDesc('approved_at')
            ->get()
            ->map(function ($enrollment) {
                $date = $enrollment->approved_at ?? $enrollment->enrolled_at;
                return [
                    'id' => $enrollment->id,
                    'student_name' => optional($enrollment->user)->name,
                    'student_email' => optional($enrollment->user)->email,
                    'course_name' => optional($enrollment->course)->title,
                    'enrolled_date' => $date ? $date->format('M d, Y') : null,
                    'payment_status' => $enrollment->payment_status ?? ($enrollment->paid_amount > 0 ? 'paid' : 'unpaid'),
                ];
            });

        return response()->json(['success' => true, 'data' => $enrollments]);
    }

    public function students(Request $request, $courseId)
    {
        $teacherId = auth()->id();

        $course = Course::where('id', $courseId)
            ->where('instructor_id', $teacherId)
            ->first();

        if (!$course) {
            return response()->json(['success' => false, 'message' => 'Course not found or access denied'], 404);
        }

        $students = Enrollment::with(['user:id,name,email'])
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->get()
            ->map(function ($enrollment) {
                return [
                    'id' => $enrollment->user_id,
                    'name' => optional($enrollment->user)->name,
                    'email' => optional($enrollment->user)->email,
                    'enrolled_at' => optional($enrollment->approved_at ?? $enrollment->enrolled_at)->format('M d, Y'),
                    'payment_status' => $enrollment->payment_status ?? ($enrollment->paid_amount > 0 ? 'paid' : 'unpaid'),
                ];
            });

        return response()->json(['success' => true, 'data' => $students]);
    }

    public function pendingSubmissions(Request $request)
    {
        $teacherId = auth()->id();

        $submissions = AssignmentSubmission::with(['assignment.course', 'user'])
            ->whereHas('assignment.course', function ($q) use ($teacherId) {
                $q->where('instructor_id', $teacherId);
            })
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'submitted');
            })
            ->orderByDesc('submitted_at')
            ->get()
            ->map(function ($sub) {
                return [
                    'id' => $sub->id,
                    'assignment_title' => optional($sub->assignment)->title,
                    'course_title' => optional(optional($sub->assignment)->course)->title,
                    'student_name' => optional($sub->user)->name,
                    'submitted_at' => $sub->submitted_at ? $sub->submitted_at->format('M d, Y H:i') : null,
                    'max_marks' => optional($sub->assignment)->max_marks,
                ];
            });

        return response()->json(['success' => true, 'data' => $submissions]);
    }

    public function gradeAssignment(Request $request, $submissionId)
    {
        $request->validate([
            'marks' => 'required|numeric|min:0',
            'feedback' => 'nullable|string|max:2000',
        ]);

        $teacherId = auth()->id();

        $submission = AssignmentSubmission::with(['assignment.course'])
            ->find($submissionId);

        if (!$submission) {
            return response()->json(['success' => false, 'message' => 'Submission not found'], 404);
        }

        if (!$submission->assignment || !$submission->assignment->course || $submission->assignment->course->instructor_id !== $teacherId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $submission->marks = $request->input('marks');
        $submission->feedback = $request->input('feedback');
        $submission->status = 'graded';
        $submission->graded_at = now();
        $submission->save();

        return response()->json(['success' => true, 'message' => 'Graded successfully']);
    }

    public function myStudents(Request $request)
    {
        $teacherId = auth()->id();
        
        $students = Enrollment::with(['user', 'course'])
            ->where('teacher_id', $teacherId)
            ->where('status', 'active')
            ->orderBy('approved_at', 'desc')
            ->get()
            ->map(function($enrollment) {
                return [
                    'id' => $enrollment->id,
                    'student_name' => $enrollment->user->name,
                    'student_email' => $enrollment->user->email,
                    'course_title' => $enrollment->course->title,
                    'enrolled_date' => optional($enrollment->approved_at)->format('M d, Y'),
                    'amount_paid' => $enrollment->paid_amount
                ];
            });
            
        return response()->json(['students' => $students]);
    }
}
