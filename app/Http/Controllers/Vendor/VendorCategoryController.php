<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorCategoryController extends Controller
{
    /**
     * Display a listing of vendor's categories
     */
    public function index(): View|Application|Factory
    {
        $categories = Category::where('vendor_id', Auth::guard('vendor')->id())
                             ->latest()
                             ->paginate(10);
        return view('vendor.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create(): View|Application|Factory
    {
        return view('vendor.categories.create');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('category_images', 'public');
        }

        Category::create([
            'vendor_id' => Auth::guard('vendor')->id(),
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'is_active' => true,
            'status' => 'pending', // Vendor categories need admin approval
        ]);

        return redirect()->route('vendor.category.index')
                         ->with('success', 'Category created successfully and sent for approval.');
    }

    /**
     * Display the specified category
     */
    public function show(Category $category): View|Application|Factory
    {
        // Ensure vendor can only view their own categories
        if ($category->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('vendor.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(Category $category): View|Application|Factory
    {
        // Ensure vendor can only edit their own categories
        if ($category->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('vendor.categories.edit', compact('category'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        // Ensure vendor can only update their own categories
        if ($category->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $category->image; // Keep existing image if no new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->store('category_images', 'public');
        }

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => 'pending', // Reset to pending when updated
        ]);

        return redirect()->route('vendor.category.index')
                         ->with('success', 'Category updated successfully and sent for approval.');
    }

    /**
     * Remove the specified category
     */
    public function destroy(Category $category): RedirectResponse
    {
        // Ensure vendor can only delete their own categories
        if ($category->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $category->delete();
        return redirect()->route('vendor.category.index')
                         ->with('success', 'Category deleted successfully.');
    }
}
