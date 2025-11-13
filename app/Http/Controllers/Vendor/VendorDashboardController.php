<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class VendorDashboardController extends Controller
{
    /**
     * Display the vendor dashboard.
     */
    public function index(): Factory|View|Application|RedirectResponse
    {
        $vendor = Auth::guard('vendor')->user();

        if (!$vendor) {
            return redirect()->route('vendor.login.form')->with('error', 'Please login to access the dashboard.');
        }

        // Debug: Let's check if vendor has relationships loaded
        try {
            $vendor->load(['categories', 'products']);
        } catch (Exception $e) {
            Log::error('Error loading vendor relationships: ' . $e->getMessage());
        }

        return view('vendor.dashboard', compact('vendor'));
    }
}
