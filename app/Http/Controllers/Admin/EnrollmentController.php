<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['user', 'course', 'teacher'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $teachers = User::where('role', 'teacher')->get();
        
        return view('admin.enrollments.index', compact('enrollments', 'teachers'));
    }

    public function test()
    {
        return response()->json(['message' => 'Test endpoint working', 'time' => now()]);
    }
    
    public function approve(Request $request, $id)
    {
        try {
            \DB::table('enrollments')
                ->where('id', $id)
                ->update([
                    'status' => 'active',
                    'teacher_id' => $request->input('teacher_id'),
                    'approved_at' => now()
                ]);
            
            return response()->json(['message' => 'Student assigned to teacher successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function reject($id)
    {
        try {
            $enrollment = Enrollment::findOrFail($id);
            $enrollment->update(['status' => 'rejected']);
            
            return response()->json(['message' => 'Enrollment rejected']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to reject enrollment'], 500);
        }
    }

    public function show($id)
    {
        $enrollment = Enrollment::with(['user', 'course'])->findOrFail($id);
        return view('admin.enrollments.show', compact('enrollment'));
    }
}