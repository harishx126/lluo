<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        // ✅ Validate input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // ✅ Convert checkbox/boolean/string into real boolean
        $remember = $request->boolean('remember'); 

        // ✅ Try to log in
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate(); // prevent session fixation attacks
        $redirectUrl = redirect()->intended('/dashboard')->getTargetUrl();
            $request->session()->regenerate();
    $user = Auth::user();
        if ($request->filled('last_url')) {
            $redirectUrl = $request->input('last_url');
        }
        
    if (! $user->hasVerifiedEmail()) {
    $user->sendEmailVerificationNotification();
        // Redirect unverified users to email verification page
        return response()->json([
            'message' => 'Email not verified',
            'redirect' => route('verification.notice')
        ], 200); // 200, not 403
    }

            return response()->json([
                'message' => 'Login successful',
                'user'    => Auth::user(), // you can include user data if needed
               'redirect' => $redirectUrl,
                'via_remember' => Auth::viaRemember(), // true if remember cookie used
            ], 200);
        }

        // ❌ Failed login
        return response()->json([
            'errors' => [
                'email' => ['Invalid credentials.'],
            ]
        ], 422);
    }

}
