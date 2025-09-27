<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Models will be created as needed

class ExamController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            
            // Mock exams for demo
            $exams = collect([
                [
                    'id' => 1,
                    'title' => 'Quran Recitation Test',
                    'description' => 'Test your Tajweed and pronunciation',
                    'course_name' => 'Tajweed Basics',
                    'exam_date' => now()->addDays(5),
                    'duration_minutes' => 60,
                    'total_marks' => 100,
                    'status' => 'upcoming',
                    'marks_obtained' => null,
                    'percentage' => null,
                    'grade' => null,
                    'completed_at' => null
                ],
                [
                    'id' => 2,
                    'title' => 'Islamic History Quiz',
                    'description' => 'Multiple choice questions on early Islamic history',
                    'course_name' => 'Islamic History',
                    'exam_date' => now()->subDays(2),
                    'duration_minutes' => 45,
                    'total_marks' => 50,
                    'status' => 'completed',
                    'marks_obtained' => 42,
                    'percentage' => 84,
                    'grade' => 'A',
                    'completed_at' => now()->subDays(2)
                ]
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $exams
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load exams'
            ], 500);
        }
    }
}