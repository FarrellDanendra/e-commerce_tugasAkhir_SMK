<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Debugging untuk cek data request
        if (!$request->has('email')) {
            return back()->withErrors(['email' => 'Email tidak boleh kosong'])->withInput();
        }
    
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);
    
        $email = $request->input('email');
    
        // Cek apakah email benar-benar ada
        if (!$email) {
            return back()->withErrors(['email' => 'Email tidak ditemukan'])->withInput();
        }
    
        // Hapus rate limit sebelum mengirim ulang link
        RateLimiter::clear($request->ip());
    
        // Kirim link reset password
        $status = Password::sendResetLink(['email' => $email]);
    
        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)])->withInput();
    }

}
