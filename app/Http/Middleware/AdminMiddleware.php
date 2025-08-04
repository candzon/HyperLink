<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user role in session is 1 (admin)
        $role = $request->session()->get('role');
        if ($role != 1) {
            // Redirect to home or login if not admin
            return redirect()->route('dashboard')->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
