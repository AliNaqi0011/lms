<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        try {
            $user = auth()->user();
            
            if ($user->role === 'student') {
                $enrollments = Enrollment::where('user_id', $user->id)->get();
                
                $stats = [
                    'total_courses' => $enrollments->count(),
                    'completed_courses' => $enrollments->where('status', 'completed')->count(),
                    'in_progress' => $enrollments->where('status', 'active')->count(),
                    'study_hours' => 24
                ];
            } else {
                $stats = [
                    'total_courses' => 0,
                    'completed_courses' => 0,
                    'in_progress' => 0,
                    'study_hours' => 0
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard stats'
            ], 500);
        }
    }
}