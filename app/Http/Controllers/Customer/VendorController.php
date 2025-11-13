<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

class VendorController extends Controller
{
    /**
     * Display a listing of all vendors.
     */
    public function index(): View|Application|Factory
    {
        $vendors = Vendor::active()
            ->approved()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(12);
            
        return view('customer.vendors.index', compact('vendors'));
    }

    /**
     * Display the specified vendor with their products.
     */
    public function show(Vendor $vendor): View|Application|Factory
    {
        // Only show approved and active vendors
        if (!$vendor->isApproved() || !$vendor->is_active) {
            abort(404);
        }

        $products = Product::where('vendor_id', $vendor->id)
            ->approved()
            ->with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('customer.vendors.show', compact('vendor', 'products'));
    }
}
