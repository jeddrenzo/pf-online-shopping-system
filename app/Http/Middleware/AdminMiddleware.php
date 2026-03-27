<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * 
     * This middleware checks if the authenticated user has the 'admin' role.
     * If not, it redirects them to the dashboard with an error message.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return redirect()->route('auth.login');
        }

        // Check if user has admin role
        $isAdmin = $request->user()->roles()->where('name', 'admin')->exists();

        if (!$isAdmin) {
            // Redirect non-admin users to dashboard with error message
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }

        // User is admin, allow access
        return $next($request);
    }
}
