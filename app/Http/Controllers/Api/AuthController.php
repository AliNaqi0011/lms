<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
            ]);

            $user = User::create([
                'name' => \App\Services\SanitizationService::sanitizeInput($validated['name']),
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ? \App\Services\SanitizationService::sanitizeInput($validated['phone']) : null,
                'role' => 'student',
                'is_active' => true,
            ]);

            $token = $user->createToken('auth-token', ['*'], now()->addDays(30))->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful!',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role
                ],
                'token' => $token
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Registration validation failed', [
                'errors' => $e->errors(),
                'email' => $request->email
            ]);
            
            $errorMessage = 'Validation failed';
            if (isset($e->errors()['email'])) {
                $errorMessage = 'This email is already registered. Please use a different email or try logging in.';
            }
            
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Registration failed', [
                'error' => $e->getMessage(), 
                'email' => $request->email,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:1|max:255',
            ]);

            // Rate limiting
            $key = 'login_attempts:' . $request->ip();
            $attempts = \Cache::get($key, 0);
            if ($attempts >= 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'Too many login attempts. Please try again in 15 minutes.'
                ], 429);
            }

            if (!Auth::attempt($validated)) {
                \Cache::put($key, $attempts + 1, 900); // 15 minutes
                
                \Log::warning('Failed login attempt', [
                    'email' => $validated['email'],
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'The provided credentials are incorrect.'
                ], 401);
            }

            \Cache::forget($key); // Clear attempts on successful login
            $user = Auth::user();
            
            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been deactivated. Please contact support.'
                ], 403);
            }
            
            // Revoke old tokens for security
            $user->tokens()->delete();
            
            $token = $user->createToken('auth-token', ['*'], now()->addDays(30))->plainTextToken;

            \Log::info('Successful login', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'user' => $user->only(['id', 'name', 'email', 'role']),
                'token' => $token
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Login error', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown'
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully!'
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}