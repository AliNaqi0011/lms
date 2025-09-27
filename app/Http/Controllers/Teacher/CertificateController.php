<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        $courseIds = Course::where('instructor_id', $teacher->id)->pluck('id');
        
        $certificates = Certificate::whereHas('enrollment', function($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->with(['enrollment.user', 'enrollment.course'])->get();
        
        return view('teacher.certificates.index', compact('certificates'));
    }

    public function generate(Enrollment $enrollment)
    {
        $this->authorize('generate', $enrollment);
        
        Certificate::create([
            'enrollment_id' => $enrollment->id,
            'certificate_number' => 'CERT-' . strtoupper(uniqid()),
            'issued_at' => now(),
        ]);

        return back()->with('success', 'Certificate generated successfully!');
    }
}