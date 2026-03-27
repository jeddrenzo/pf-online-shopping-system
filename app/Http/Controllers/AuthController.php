<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate the incoming request data
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|string|min:6",
        ]);

        // Check if "Remember Me" checkbox is checked
        // $request->has('remember_me') returns true if checkbox was checked
        $remember = $request->has('remember_me');

        // Attempt to authenticate with the remember flag
        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // Return back with error message for invalid credentials
        return back()->withErrors([
            'message' => 'Invalid email or password.'
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $credentials = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:6|confirmed",
        ]);

        $credentials['password'] = bcrypt($credentials['password']);

        // Create the new user
        User::create($credentials);
        // Redirect to login (verification disabled for demonstration)
        return redirect()->route('auth.login')
            ->with('message', 'Registration successful. Please log in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('shop.index')->with("message", "You have been logged out.");
    }

    // Show the forgot password form
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Handle the forgot password request - decorative only
    public function forgotPassword(Request $request)
    {
        // Validate that email exists
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Decorative: just show success message, don't actually send email
        return back()->with('message', 'We have sent a password reset link to your email.');
    }

    // Verification features disabled for demonstration

    /**
     * Handle API login request.
     * Returns JSON response for mobile/web clients.
     */
    public function apiLogin(Request $request)
    {
        // Validate the incoming email and password
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|string",
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            // Get the authenticated user
            $user = Auth::user();

            // Return success response with user data (JSON)
            return response()->json([
                "message" => "Login successful",
                "user" => [
                    "id" => $user->id,
                    "name" => $user->name,
                    "email" => $user->email,
                ]
            ], 200);
        }

        // Return error for invalid credentials (JSON)
        return response()->json([
            "error" => "Invalid email or password"
        ], 401);
    }
}
