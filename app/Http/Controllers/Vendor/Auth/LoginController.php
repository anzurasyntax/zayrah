<?php

namespace App\Http\Controllers\Vendor\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the vendor login form.
     */
    public function showLoginForm(): View|Application|Factory
    {
        return view('vendor.auth.login');
    }

    /**
     * Handle vendor login request.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::guard('vendor')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Check if vendor is approved and active
            $vendor = Auth::guard('vendor')->user();
            if (!$vendor->is_active || $vendor->status !== 'approved') {
                Auth::guard('vendor')->logout();
                return back()->withErrors([
                    'email' => 'Your account is not active or not approved yet. Please contact administrator.',
                ]);
            }

            return redirect()->intended(route('vendor.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle vendor logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('vendor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.login.form');
    }
}

