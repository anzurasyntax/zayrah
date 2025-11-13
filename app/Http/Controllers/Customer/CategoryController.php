<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories.
     */
    public function index(): View|Application|Factory
    {
        $categories = Category::active()
            ->approved()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(12);
            
        return view('customer.categories.index', compact('categories'));
    }

    /**
     * Display the specified category with their products.
     */
    public function show(Category $category): View|Application|Factory
    {
        // Only show approved and active categories
        if (!$category->isApproved() || !$category->is_active) {
            abort(404);
        }

        $products = Product::where('category_id', $category->id)
            ->approved()
            ->with(['vendor'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('customer.categories.show', compact('category', 'products'));
    }
}
