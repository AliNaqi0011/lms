<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Mail\StudentCredentials;
use App\Services\SanitizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureEnrollmentController extends Controller
{
    public function enrollStudent(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_id' => 'required|exists:courses,id',
                'student_name' => 'required|string|max:255',
                'student_email' => 'required|email|max:255',
                'student_phone' => 'nullable|string|max:20',
            ]);

            $course = Course::findOrFail($validated['course_id']);
            
            // Check if user exists
            $user = User::where('email', $validated['student_email'])->first();
            if (!$user) {
                $temporaryPassword = Str::random(12);
                $user = User::create([
                    'name' => SanitizationService::sanitizeInput($validated['student_name']),
                    'email' => $validated['student_email'],
                    'phone' => $validated['student_phone'] ? SanitizationService::sanitizeInput($validated['student_phone']) : null,
                    'password' => Hash::make($temporaryPassword),
                    'role' => 'student',
                ]);
                
                // Send credentials via email
                try {
                    Mail::to($user->email)->send(new StudentCredentials($user, $temporaryPassword));
                } catch (\Exception $e) {
                    Log::error('Failed to send credentials email', ['error' => $e->getMessage()]);
                }
            }
            
            // Check if already enrolled
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();
                
            if ($existingEnrollment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student is already enrolled in this course.'
                ], 409);
            }
            
            // Create enrollment with pending status
            $enrollment = Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'paid_amount' => $course->price,
                'status' => 'pending',
                'enrolled_at' => now(),
            ]);
            
            Log::info('Enrollment created', [
                'enrollment_id' => $enrollment->id, 
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => $enrollment->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Enrollment successful! Awaiting admin approval.',
                'data' => [
                    'enrollment_id' => $enrollment->id,
                    'course_title' => $course->title,
                    'student_name' => $user->name
                ]
            ]);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Enrollment failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->except(['password'])
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Enrollment failed. Please try again.'
            ], 500);
        }
    }

    public function checkAuth()
    {
        $user = auth()->user();
        return response()->json([
            'authenticated' => $user !== null,
            'user' => $user ? $user->only(['id', 'name', 'email', 'role']) : null
        ]);
    }

    public function enrollAuthenticated(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_name' => 'required|string|max:255',
                'course_id' => 'required|exists:courses,id',
                'amount' => 'required|numeric|min:0|max:99999.99',
                'payment_method' => 'required|string|in:stripe,paypal,bank_transfer',
                'transaction_id' => 'required|string|max:255'
            ]);

            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required.'
                ], 401);
            }

            // Check if already enrolled
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $validated['course_id'])
                ->first();
                
            if ($existingEnrollment) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already enrolled in this course.'
                ], 409);
            }

            $enrollment = Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $validated['course_id'],
                'paid_amount' => $validated['amount'],
                'amount' => $validated['amount'],
                'payment_method' => SanitizationService::sanitizeInput($validated['payment_method']),
                'status' => 'pending',
                'enrolled_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Enrollment successful! Awaiting approval.',
                'data' => [
                    'enrollment_id' => $enrollment->id,
                    'course_name' => SanitizationService::sanitizeInput($validated['course_name']),
                    'amount' => $enrollment->amount,
                    'status' => 'pending'
                ]
            ]);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Authenticated enrollment failed', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Enrollment failed. Please try again.'
            ], 500);
        }
    }
}