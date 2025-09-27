<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            
            // Mock payments for demo
            $payments = collect([
                [
                    'id' => 1,
                    'course_name' => 'Quran Memorization',
                    'amount' => 100.00,
                    'payment_method' => 'stripe',
                    'transaction_id' => 'TXN_' . time(),
                    'status' => 'completed',
                    'payment_date' => now()->subDays(10),
                    'receipt_url' => null
                ]
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $payments
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load payments'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'required|string|in:stripe,paypal,bank_transfer',
                'payment_token' => 'required|string'
            ]);

            $user = auth()->user();
            $course = Course::findOrFail($request->course_id);
            
            // Process payment based on method
            $paymentResult = $this->processPayment($request->payment_method, $request->payment_token, $request->amount);
            
            if ($paymentResult['success']) {
                $payment = Payment::create([
                    'student_id' => $user->id,
                    'course_id' => $course->id,
                    'amount' => $request->amount,
                    'payment_method' => $request->payment_method,
                    'transaction_id' => $paymentResult['transaction_id'],
                    'status' => 'completed',
                    'payment_date' => now()
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Payment processed successfully',
                    'data' => $payment
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $paymentResult['message']
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed'
            ], 500);
        }
    }

    private function processPayment($method, $token, $amount)
    {
        // Mock payment processing - replace with actual payment gateway integration
        return [
            'success' => true,
            'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999),
            'message' => 'Payment processed successfully'
        ];
    }
}