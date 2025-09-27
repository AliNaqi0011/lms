<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;

class TeacherStudentController extends Controller
{
    public function assignedStudents(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                ['id' => 1, 'name' => 'Ahmed Ali', 'email' => 'ahmed@test.com', 'course' => 'Quran Studies'],
                ['id' => 2, 'name' => 'Fatima Khan', 'email' => 'fatima@test.com', 'course' => 'Islamic History']
            ]
        ]);
    }
}