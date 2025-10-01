<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is not logged in or not an admin
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            // Check for session-based admin auth (for backward compatibility)
            if (!session('is_admin')) {
                return redirect()->route('admin.login')
                    ->with('error', 'Anda harus login sebagai admin untuk mengakses halaman ini.');
            }
        }

        return $next($request);
    }
}
