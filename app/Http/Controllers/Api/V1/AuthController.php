<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\LoggingService;
use App\Traits\SecureInput;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    use SecureInput;

    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:6|max:255'
            ]);

            $credentials = $this->sanitizeInput($validated);

            if (!Auth::attempt($credentials)) {
                LoggingService::logSecurity('failed_login_attempt', [
                    'email' => $credentials['email'],
                    'ip' => $request->ip()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $user = Auth::user();
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role
                    ],
                    'token' => $token
                ]
            ]);

        } catch (\Exception $e) {
            $errorId = LoggingService::logError($e, 'api_v1_login');
            
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error_id' => $errorId
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logged out']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => ['user' => $request->user()]
        ]);
    }
}