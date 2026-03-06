<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CheckSupervisorProfile
{
    /**
     * Handle an incoming request.
     * Redirect supervisors to profile page if they haven't set up their tim kerja (kodept).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Only check for supervisor role
        if ($user && $user->role === 'supervisor') {
            // Check if supervisor has completed their profile (has tim_kerja_id in users table)
            $user = User::where('email', $user->email)->first();
            
            // If no user record or tim_kerja_id is empty, redirect to profile
            if (!$user || empty($user->tim_kerja_id)) {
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
                            'message' => 'Silahkan lengkapi profil terlebih dahulu.',
                            'redirect' => route('profile.index')
                        ], 403);
                    }
                    
                    return redirect()->route('profile.index')
                        ->with('warning', 'Silahkan lengkapi profil terlebih dahulu.');
                }
            }
        }
        
        return $next($request);
    }
}
