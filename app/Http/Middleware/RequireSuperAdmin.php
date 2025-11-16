<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check which guard is actually authenticated
        $isSuperAdmin = false;
        
        if (auth()->guard('petugas')->check()) {
            $petugas = auth()->guard('petugas')->user();
            $isSuperAdmin = $petugas && $petugas->isSuperAdmin();
        } elseif (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            $isSuperAdmin = $user && $user->isSuperAdmin();
        }
        
        if (!$isSuperAdmin) {
            abort(403, 'Unauthorized. Super Admin access required.');
        }

        return $next($request);
    }
}
