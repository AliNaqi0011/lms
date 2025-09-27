<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LiveClass;
use App\Services\ZoomService;
use Illuminate\Http\Request;

class LiveClassController extends Controller
{
    private $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        $this->zoomService = $zoomService;
    }

    public function scheduleClass(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'student_id' => 'required',
            'course_id' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:15|max:480',
        ]);

        try {
            $scheduledAt = $request->date . ' ' . $request->time;
            
            // Create Zoom meeting
            $zoomData = $this->zoomService->createMeeting([
                'title' => $request->title,
                'start_time' => $scheduledAt,
                'duration' => $request->duration,
            ]);

            // Save to database
            $liveClass = LiveClass::create([
                'teacher_id' => $request->user()->id,
                'course_id' => $request->course_id,
                'title' => $request->title,
                'description' => $request->description,
                'scheduled_at' => $scheduledAt,
                'duration' => $request->duration,
                'zoom_meeting_id' => $zoomData['id'],
                'join_url' => $zoomData['join_url'],
                'start_url' => $zoomData['start_url'],
                'password' => $zoomData['password'],
                'status' => 'scheduled'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Zoom class scheduled successfully!',
                'data' => $liveClass
            ]);

        } catch (\Exception $e) {
            \Log::error('Zoom class scheduling failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to schedule Zoom class. Please try again.'
            ], 500);
        }
    }

    public function getTeacherClasses(Request $request)
    {
        try {
            $classes = LiveClass::with(['course'])
                ->where('teacher_id', $request->user()->id)
                ->orderBy('scheduled_at', 'desc')
                ->get();

            return response()->json($classes);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function getStudentClasses(Request $request)
    {
        $studentId = $request->user()->id;
        
        // Get courses the student is enrolled in
        $enrolledCourses = Enrollment::where('student_id', $studentId)
            ->where('enrollment_status', 'approved')
            ->pluck('course_name');

        $classes = LiveClass::whereIn('course_name', $enrolledCourses)
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at', 'asc')
            ->with('teacher')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }
}