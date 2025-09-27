<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Enrollment;
use App\Mail\PaymentReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EnrollmentController extends Controller
{
    public function registerAndEnroll(Request $request)
    {
        $request->validate([
            // User registration fields
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            
            // Enrollment fields
            'course_name' => 'required|string',
            'course_id' => 'required|integer',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string'
        ]);

        try {
            // Create user account
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'role' => 'student'
            ]);

            // Create enrollment
            $enrollment = Enrollment::create([
                'student_id' => $user->id,
                'course_name' => $request->course_name,
                'course_id' => $request->course_id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'payment_status' => 'paid',
                'payment_date' => now(),
                'enrollment_status' => 'pending'
            ]);

            // Send payment confirmation email
            try {
                Mail::to($user->email)->send(new PaymentReceived($enrollment, $user));
            } catch (\Exception $e) {
                \Log::error('Failed to send payment confirmation email: ' . $e->getMessage());
            }

            // Generate auth token
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Account created and enrollment successful! Check your email for confirmation.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role
                    ],
                    'enrollment' => [
                        'id' => $enrollment->id,
                        'course_name' => $enrollment->course_name,
                        'amount' => $enrollment->amount,
                        'status' => 'pending_approval'
                    ],
                    'token' => $token
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ], 500);
        }
    }
}