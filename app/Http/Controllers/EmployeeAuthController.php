<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;

/**
 * Employee Authentication Controller
 * 
 * Handles employee authentication including:
 * - Login
 * - Logout
 * - Session management
 */
class EmployeeAuthController extends Controller
{
    /**
     * Show the employee login form
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        // Redirect if already logged in
        if (Auth::guard('employee')->check()) {
            return redirect()->route('employee.dashboard');
        }

        return view('Employee.E_login');
    }

    /**
     * Handle employee login request
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        try {
            // Validate the request
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);

            // Find employee by email
            $employee = Employee::where('employee_email', $credentials['email'])->first();

            // Check if employee exists and password is correct
            if (!$employee || !Hash::check($credentials['password'], $employee->employee_password)) {
                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Invalid email or password. Please try again.');
            }

            // Log the employee in using the employee guard
            Auth::guard('employee')->login($employee, $request->filled('remember'));

            // Regenerate session to prevent fixation
            $request->session()->regenerate();

            Log::info('Employee logged in successfully', [
                'employee_id' => $employee->employee_id,
                'employee_email' => $employee->employee_email
            ]);

            return redirect()->intended(route('employee.dashboard'))
                ->with('success', 'Welcome back, ' . $employee->employee_name . '!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error during employee login: ' . $e->getMessage());

            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'An error occurred during login. Please try again.');
        }
    }

    /**
     * Handle employee logout request
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        try {
            $employee = Auth::guard('employee')->user();

            if ($employee) {
                Log::info('Employee logged out', [
                    'employee_id' => $employee->employee_id,
                    'employee_email' => $employee->employee_email
                ]);
            }

            // Logout from employee guard
            Auth::guard('employee')->logout();

            // Invalidate session
            $request->session()->invalidate();

            // Regenerate CSRF token
            $request->session()->regenerateToken();

            return redirect()->route('employee.login')
                ->with('success', 'You have been logged out successfully.');

        } catch (\Exception $e) {
            Log::error('Error during employee logout: ' . $e->getMessage());

            return redirect()->route('employee.login')
                ->with('error', 'An error occurred during logout.');
        }
    }
}

