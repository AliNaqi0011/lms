<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function extendSession(Request $request)
    {
        // Regenerate session to extend lifetime
        $request->session()->regenerate();
        
        return response()->json([
            'success' => true,
            'message' => 'Session extended successfully',
            'expires_at' => now()->addMinutes(config('session.lifetime'))->toISOString()
        ]);
    }
    
    public function checkSession(Request $request)
    {
        return response()->json([
            'success' => true,
            'authenticated' => auth()->check(),
            'user' => auth()->user(),
            'expires_at' => now()->addMinutes(config('session.lifetime'))->toISOString()
        ]);
    }
}