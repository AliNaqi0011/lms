<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Models will be created as needed

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            
            // Mock assignments for demo
            $assignments = collect([
                [
                    'id' => 1,
                    'title' => 'Quran Memorization Progress',
                    'description' => 'Submit your progress on memorizing Surah Al-Fatiha',
                    'course_name' => 'Quran Memorization',
                    'due_date' => now()->addDays(7),
                    'max_marks' => 100,
                    'status' => 'pending',
                    'submitted_at' => null,
                    'marks_obtained' => null,
                    'feedback' => null,
                    'is_overdue' => false
                ],
                [
                    'id' => 2,
                    'title' => 'Islamic History Essay',
                    'description' => 'Write about the life of Prophet Muhammad (PBUH)',
                    'course_name' => 'Islamic History',
                    'due_date' => now()->addDays(3),
                    'max_marks' => 50,
                    'status' => 'pending',
                    'submitted_at' => null,
                    'marks_obtained' => null,
                    'feedback' => null,
                    'is_overdue' => false
                ]
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $assignments
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load assignments'
            ], 500);
        }
    }

    public function submit(Request $request, Assignment $assignment)
    {
        try {
            $request->validate([
                'submission_text' => 'nullable|string',
                'attachment' => 'nullable|file|max:10240' // 10MB max
            ]);

            $user = auth()->user();
            
            // Mock submission for demo
            $submission = [
                'id' => rand(1, 1000),
                'assignment_id' => $assignment->id,
                'student_id' => $user->id,
                'submission_text' => $request->submission_text,
                'submitted_at' => now()
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Assignment submitted successfully',
                'data' => $submission
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit assignment'
            ], 500);
        }
    }
}