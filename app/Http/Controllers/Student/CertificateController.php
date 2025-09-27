<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::whereHas('enrollment', function($query) {
            $query->where('user_id', auth()->id());
        })->with(['enrollment.course'])->get();
        
        return view('student.certificates.index', compact('certificates'));
    }

    public function download(Certificate $certificate)
    {
        $this->authorize('download', $certificate);
        
        // Generate PDF certificate
        return response()->download(storage_path('certificates/' . $certificate->certificate_number . '.pdf'));
    }
}