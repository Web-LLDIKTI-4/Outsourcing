<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CheckPegawaiJabatan
{
    /**
     * Handle an incoming request.
     * Redirect pegawai to profile page if they haven't set up their jabatan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Only check for pegawai role
        if ($user && $user->role === 'pegawai') {
            // Check if pegawai has completed their profile (has jabatan_id in users table)
            $user = User::where('email', $user->email)->first();
            
            // If no user record or jabatan_id is empty, redirect to profile
            if (!$user || empty($user->jabatan_id)) {
                // Allow access to profile-related routes
                $allowedRoutes = [
                    'profile',
                    'setting',
                    'logout',
                ];
                
                $currentPath = $request->path();
                
                // Check if current path starts with any allowed route
                $isAllowed = false;
                foreach ($allowedRoutes as $route) {
                    if (str_starts_with($currentPath, $route)) {
                        $isAllowed = true;
                        break;
                    }
                }
                
                if (!$isAllowed) {
                    // For AJAX requests, return JSON response
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Silahkan pilih jabatan terlebih dahulu di halaman profil.',
                            'redirect' => route('profile.index')
                        ], 403);
                    }
                    
                    return redirect()->route('profile.index')
                        ->with('warning', 'Silahkan pilih jabatan terlebih dahulu di halaman profil.');
                }
            }
        }
        
        return $next($request);
    }
}
