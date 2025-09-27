<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function webhook(Request $request)
    {
        $enrollmentId = $request->enrollment_id;
        $amount = $request->amount;
        $status = $request->status; // 'success' or 'failed'
        
        $enrollment = Enrollment::find($enrollmentId);
        
        if ($enrollment && $status === 'success') {
            $enrollment->update([
                'paid_amount' => $amount,
                'payment_status' => 'paid',
                'status' => 'pending_approval', // Ready for admin approval
                'payment_date' => now()
            ]);
        }
        
        return response()->json(['success' => true]);
    }
}