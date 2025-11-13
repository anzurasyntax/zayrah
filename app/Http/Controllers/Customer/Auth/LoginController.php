<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    protected $guard = 'customer';

    public function showLoginForm(): Factory|View
    {
        return view('customer.auth.login');
    }

    public function showRegisterForm(): Factory|View
    {
        return view('customer.auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::guard($this->guard)->attempt($credentials, $request->remember)) {
            $customer = Auth::guard($this->guard)->user();

            if (!$customer->hasVerifiedEmail()) {
                Auth::guard($this->guard)->logout();
                return redirect()->route('customer.verification.notice')->with('error', 'You must verify your email address to log in. Please check your email for the verification link.');
            }

            $request->session()->regenerate();

            return redirect()->intended('/')->with('success', 'Welcome back to Zayrah!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        Auth::guard($this->guard)->login($customer);

        // Send email verification notification
        $customer->sendEmailVerificationNotification();

        return redirect()->route('customer.verification.notice')->with('success', 'Welcome to Zayrah! Please verify your email address.');
    }

    public function logout(Request $request): Redirector|RedirectResponse
    {
        Auth::guard($this->guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
}
