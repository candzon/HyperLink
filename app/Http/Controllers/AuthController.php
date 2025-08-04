<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        return view('Main.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Store user info in session
            Session::put('user_id', $user->id);
            Session::put('username', $user->username);
            Session::put('role', $user->role);

            // Redirect to dashboard or error message
            return redirect()->route('dashboard');
        } else {
            return back()->withErrors(['login_error' => 'Invalid username or password'])->withInput();
        }
    }

    public function logout(Request $request)
    {
        // Clear all session data
        $request->session()->flush();

        // Optionally, regenerate session ID to prevent fixation
        $request->session()->regenerate();

        // Redirect to home page
        return redirect()->route('dashboard');
    }
}
