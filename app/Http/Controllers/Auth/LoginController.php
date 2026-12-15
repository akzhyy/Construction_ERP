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

            //Redirect after successful login
            return redirect()->route('dashboard');
        }

        // If login details are incorrect
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}
