<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class VendorAuth
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): (Response|RedirectResponse) $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        if (!Auth::guard('vendor')->check()) {
            return redirect()->route('vendor.login.form')->with('error', 'Please login to access this page.');
        }

        // Check if vendor is active and approved
        $vendor = Auth::guard('vendor')->user();
        if (!$vendor->is_active || $vendor->status !== 'approved') {
            Auth::guard('vendor')->logout();
            return redirect()->route('vendor.login.form')->with('error', 'Your account is not active or not approved yet.');
        }

        return $next($request);
    }
}
