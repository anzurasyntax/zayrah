<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminVendorController extends Controller
{
    /**
     * Display a listing of vendors
     */
    public function index(): View|Application|Factory
    {
        $vendors = Vendor::latest()->paginate(10);
        return view('admin.vendors.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new vendor
     */
    public function create(): View|Application|Factory
    {
        return view('admin.vendors.create');
    }

    /**
     * Store a newly created vendor
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:vendors',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'address' => $request->address,
            'is_active' => $request->boolean('is_active', true),
            'status' => $request->status,
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }

        Vendor::create($data);

        return redirect()->route('admin.vendor.index')->with('success', 'Vendor created successfully.');
    }

    /**
     * Display the specified vendor
     */
    public function show(Vendor $vendor): View|Application|Factory
    {
        return view('admin.vendors.show', compact('vendor'));
    }

    /**
     * Show the form for editing the specified vendor
     */
    public function edit(Vendor $vendor): View|Application|Factory
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified vendor
     */
    public function update(Request $request, Vendor $vendor): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:vendors,email,' . $vendor->id,
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'address' => $request->address,
            'is_active' => $request->boolean('is_active'),
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($vendor->image) {
                Storage::disk('public')->delete($vendor->image);
            }
            $updateData['image'] = $request->file('image')->store('vendors', 'public');
        }

        $vendor->update($updateData);

        return redirect()->route('admin.vendor.index')->with('success', 'Vendor updated successfully.');
    }

    /**
     * Remove the specified vendor
     */
    public function destroy(Vendor $vendor): RedirectResponse
    {
        $vendor->delete();
        return redirect()->route('admin.vendor.index')->with('success', 'Vendor deleted successfully.');
    }

    /**
     * Approve vendor
     */
    public function approve(Vendor $vendor): RedirectResponse
    {
        $vendor->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Vendor approved successfully.');
    }

    /**
     * Reject vendor
     */
    public function reject(Request $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Vendor rejected successfully.');
    }
}
