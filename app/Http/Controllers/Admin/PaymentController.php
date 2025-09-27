<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Enrollment::with(['user', 'course'])
            ->where('paid_amount', '>', 0)
            ->orderBy('payment_date', 'desc')
            ->paginate(20);
            
        $stats = [
            'total_revenue' => Enrollment::sum('paid_amount'),
            'today_revenue' => Enrollment::whereDate('payment_date', today())->sum('paid_amount'),
            'pending_payments' => Enrollment::where('payment_status', 'pending')->count(),
            'successful_payments' => Enrollment::where('payment_status', 'paid')->count()
        ];
        
        return view('admin.payments.index', compact('payments', 'stats'));
    }
}