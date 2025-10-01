<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is not logged in or is an admin (we only want regular users/students)
        if (!Auth::check() || Auth::user()->isAdmin()) {
            // Check for session-based user auth (for backward compatibility)
            if (!session('is_user')) {
                return redirect()->route('login')
                    ->with('error', 'Anda harus login sebagai siswa untuk mengakses halaman ini.');
            }
        }

        return $next($request);
    }
}
