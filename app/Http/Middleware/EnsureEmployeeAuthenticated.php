<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensure Employee Authenticated Middleware
 * 
 * This middleware ensures that only authenticated employees can access
 * employee-protected routes.
 */
class EnsureEmployeeAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if employee is authenticated
        if (!Auth::guard('employee')->check()) {
            // Redirect to employee login page if not authenticated
            return redirect()->route('employee.login')
                ->with('error', 'Please login to access the employee dashboard.');
        }

        return $next($request);
    }
}

