<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SecureRoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        
        if (!$user) {
            Log::warning('Unauthorized access attempt', [
                'ip' => $request->ip(),
                'route' => $request->route()->getName(),
                'user_agent' => $request->userAgent()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required.'
                ], 401);
            }
            
            return redirect()->route('login');
        }
        
        if (!$user->is_active) {
            Auth::logout();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account deactivated. Contact support.'
                ], 403);
            }
            
            return redirect()->route('login')
                ->with('error', 'Your account has been deactivated.');
        }
        
        if (!empty($roles) && !in_array($user->role, $roles)) {
            Log::warning('Unauthorized role access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'route' => $request->route()->getName()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient permissions.'
                ], 403);
            }
            
            abort(403, 'Insufficient permissions.');
        }
        
        return $next($request);
    }
}