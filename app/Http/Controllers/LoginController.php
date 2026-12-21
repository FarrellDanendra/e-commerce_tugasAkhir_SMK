<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Rules\Recaptcha;

class LoginController extends Controller
{
    /**
     * Redirect the user after login based on role or email.
     */
    protected function authenticated(Request $request, $user)
    {
        return redirect('/'); // Semua user termasuk admin diarahkan ke halaman utama
    }

    /**
     * Default redirect path for the login process.
     */
    protected $redirectTo = '/cart'; // Redirect to cart if not using authenticated()

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'g-recaptcha-response' => ['required', new Recaptcha()],
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }
}
