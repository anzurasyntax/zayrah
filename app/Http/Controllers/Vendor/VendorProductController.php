<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorProductController extends Controller
{
    /**
     * Display a listing of vendor's products
     */
    public function index(): View|Application|Factory
    {
        $products = Product::where('vendor_id', Auth::guard('vendor')->id())
                           ->with('category')
                           ->latest()
                           ->paginate(10);
        return view('vendor.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create(): View|Application|Factory
    {
        // Only show approved categories that belong to this vendor or admin-created categories
        $categories = Category::where(function($query) {
            $query->where('vendor_id', Auth::guard('vendor')->id())
                  ->orWhereNull('vendor_id');
        })
        ->where('status', 'approved')
        ->where('is_active', true)
        ->get();

        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product_images', 'public');
        }

        // Verify the category is accessible to this vendor
        $category = Category::where('id', $request->category_id)
                           ->where(function($query) {
                               $query->where('vendor_id', Auth::guard('vendor')->id())
                                     ->orWhereNull('vendor_id');
                           })
                           ->where('status', 'approved')
                           ->first();

        if (!$category) {
            return redirect()->back()->withErrors(['category_id' => 'Invalid category selected.']);
        }

        Product::create([
            'vendor_id' => Auth::guard('vendor')->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => 'pending', // Products need admin approval
        ]);

        return redirect()->route('vendor.product.index')
                         ->with('success', 'Product created successfully and sent for approval.');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product): View|Application|Factory
    {
        // Ensure vendor can only view their own products
        if ($product->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('vendor.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product): View|Application|Factory
    {
        // Ensure vendor can only edit their own products
        if ($product->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::where(function($query) {
            $query->where('vendor_id', Auth::guard('vendor')->id())
                  ->orWhereNull('vendor_id');
        })
        ->where('status', 'approved')
        ->where('is_active', true)
        ->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        // Ensure vendor can only update their own products
        if ($product->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // Verify the category is accessible to this vendor
        $category = Category::where('id', $request->category_id)
                           ->where(function($query) {
                               $query->where('vendor_id', Auth::guard('vendor')->id())
                                     ->orWhereNull('vendor_id');
                           })
                           ->where('status', 'approved')
                           ->first();

        if (!$category) {
            return redirect()->back()->withErrors(['category_id' => 'Invalid category selected.']);
        }

        $imagePath = $product->image; // Keep existing image if no new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('product_images', 'public');
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => 'pending', // Reset to pending when updated
        ]);

        return redirect()->route('vendor.product.index')
                         ->with('success', 'Product updated successfully and sent for approval.');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Ensure vendor can only delete their own products
        if ($product->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $product->delete();
        return redirect()->route('vendor.product.index')
                         ->with('success', 'Product deleted successfully.');
    }
}
