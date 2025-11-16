<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequirePetugas
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login sebagai petugas/admin dari kedua guard
        $isAuthenticated = false;
        
        if (Auth::guard('petugas')->check()) {
            $isAuthenticated = true;
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            // Cek apakah user dari web guard adalah admin atau super_admin
            if ($user && ($user->isAdmin() || $user->isSuperAdmin())) {
                $isAuthenticated = true;
            }
        }
        
        if (!$isAuthenticated) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai petugas/admin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
