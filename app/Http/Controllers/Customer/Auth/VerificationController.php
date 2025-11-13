<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use App\Http\Requests\CustomerEmailVerificationRequest;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    protected $guard = 'customer';

    public function __construct()
    {
        $this->middleware('customer.auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    public function notice(): Factory|View
    {
        return view('customer.auth.verify-email');
    }

    public function verify(CustomerEmailVerificationRequest $request): Redirector|RedirectResponse
    {
        if ($request->user('customer')->hasVerifiedEmail()) {
            return redirect('/')->with('success', 'Your email is already verified!');
        }

        $request->fulfill();

        return redirect('/')->with('success', 'Your email has been verified successfully!');
    }

    public function resend(Request $request): Redirector|RedirectResponse
    {
        if ($request->user('customer')->hasVerifiedEmail()) {
            return redirect('/')->with('success', 'Your email is already verified!');
        }

        $request->user('customer')->sendEmailVerificationNotification();

        return back()->with('success', 'Verification link sent! Please check your email.');
    }
}
