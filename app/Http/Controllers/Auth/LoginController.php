<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        //Validate the login details
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        //Check the credentials
        if (Auth::attempt($credentials)) {

            //Regenerate the session
            $request->session()->regenerate();

            // After successful auth
$user = auth()->user();

if ($user->isAdmin()) {
    return redirect()->intended(route('dashboard'));
}

return redirect()->intended(route('projects.index'));
        }

        // If login details are incorrect
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Log the user out
        Auth::logout();

        //Clear the session
        $request->session()->invalidate();

        // Generate a new CSRF Token
        $request->session()->regenerateToken();

        //Redirect to login page
        return redirect()->route('login');
    }
}
