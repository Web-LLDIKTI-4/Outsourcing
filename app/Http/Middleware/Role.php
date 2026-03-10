<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Flatten roles jika dikirim sebagai comma-separated string
        $allowedRoles = [];
        foreach ($roles as $role) {
            $allowedRoles = array_merge($allowedRoles, explode(',', $role));
        }
        
        // Verifikasi apakah peran pengguna ada di antara peran yang diizinkan
        foreach ($allowedRoles as $role) {
            if (Auth::user()->role == trim($role)) {
                return $next($request);
            }
        }

        // Jika peran pengguna tidak diizinkan, kembalikan error 403 Forbidden
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
