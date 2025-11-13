<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DealOfDay;
use App\Models\Product;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDealOfDayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Factory|View
    {
        $deals = DealOfDay::with('product')
            ->orderBy('deal_date', 'desc')
            ->paginate(15);

        return view('admin.deals.index', compact('deals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Factory|View
    {
        $products = Product::where('status', 'approved')->with('category')->get();
        return view('admin.deals.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'deal_price' => 'required|numeric|min:0|lt:original_price',
            'deal_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_quantity' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ], [
            'deal_date.after_or_equal' => 'Deal date must be today or in the future.',
            'end_time.after' => 'End time must be after start time.',
            'deal_price.lt' => 'Deal price must be less than original price.',
            'original_price.min' => 'Original price must be greater than 0.'
        ]);

        // Calculate discount percentage
        $discountPercentage = round((($request->original_price - $request->deal_price) / $request->original_price) * 100);

        $data = $request->all();
        $data['discount_percentage'] = $discountPercentage;
        $data['is_active'] = $request->boolean('is_active', true);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('deals', 'public');
        }

        DealOfDay::create($data);

        return redirect()->route('admin.deals.index')
            ->with('success', 'Deal of the day created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DealOfDay $deal): Factory|View
    {
        $deal->load('product');
        return view('admin.deals.show', compact('deal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DealOfDay $deal): Factory|View
    {
        $products = Product::where('status', 'approved')->with('category')->get();
        return view('admin.deals.edit', compact('deal', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DealOfDay $deal): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'deal_price' => 'required|numeric|min:0|lt:original_price',
            'deal_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_quantity' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ], [
            'end_time.after' => 'End time must be after start time.',
            'deal_price.lt' => 'Deal price must be less than original price.',
            'original_price.min' => 'Original price must be greater than 0.'
        ]);

        // Calculate discount percentage
        $discountPercentage = round((($request->original_price - $request->deal_price) / $request->original_price) * 100);

        $data = $request->all();
        $data['discount_percentage'] = $discountPercentage;
        $data['is_active'] = $request->boolean('is_active');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($deal->image) {
                Storage::disk('public')->delete($deal->image);
            }
            $data['image'] = $request->file('image')->store('deals', 'public');
        }

        $deal->update($data);

        return redirect()->route('admin.deals.index')
            ->with('success', 'Deal of the day updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DealOfDay $deal): RedirectResponse
    {
        // Delete image file
        if ($deal->image) {
            Storage::disk('public')->delete($deal->image);
        }

        $deal->delete();

        return redirect()->route('admin.deals.index')
            ->with('success', 'Deal of the day deleted successfully.');
    }

    /**
     * Toggle deal status
     */
    public function toggleStatus(DealOfDay $deal): RedirectResponse
    {
        $deal->update(['is_active' => !$deal->is_active]);

        $status = $deal->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Deal has been {$status} successfully.");
    }

    /**
     * Get product details for AJAX request
     */
    public function getProductDetails(Product $product): JsonResponse
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image_url' => $product->image_url,
            'category' => $product->category ? $product->category->name : null
        ]);
    }
}
