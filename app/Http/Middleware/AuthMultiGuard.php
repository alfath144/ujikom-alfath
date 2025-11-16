<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMultiGuard
{
    /**
     * Handle an incoming request.
     * Check if user is authenticated via either 'web' or 'petugas' guard
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated via petugas guard (admin/super admin)
        if (Auth::guard('petugas')->check()) {
            return $next($request);
        }
        
        // Check if user is authenticated via web guard (regular users)
        if (Auth::guard('web')->check()) {
            return $next($request);
        }
        
        // If not authenticated via any guard, return 401 for API requests
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Unauthenticated',
                'message' => 'Please login to perform this action'
            ], 401);
        }
        
        // Redirect to login for web requests
        return redirect()->route('login')->with('error', 'Please login to continue');
    }
}
