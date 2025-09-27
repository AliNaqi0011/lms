<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Enrollment::where('user_id', auth()->id())
            ->with('course')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('student.payments.index', compact('payments'));
    }
}