<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\HeroSlider;
use App\Models\DealOfDay;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function index(): View|Application|Factory
    {
        $randomProducts = Product::inRandomOrder()->approved()->take(4)->get();
        $featuredVendors = Vendor::active()->approved()->withCount('products')->inRandomOrder()->take(4)->get();
        $featuredCategories = Category::active()->approved()->withCount('products')->inRandomOrder()->take(4)->get();

        $dealsOfTheDay = DealOfDay::with('product')
            ->running()
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $stats = [
            'customers' => 15000,
            'products_sold' => 45000,
            'years_experience' => 5,
            'vendors' => Vendor::active()->approved()->count()
        ];
        $newArrivals = Product::approved()->latest()->take(3)->get();
        $heroSliders = HeroSlider::active()->ordered()->get();

        return view('customer.home', compact('randomProducts', 'featuredVendors', 'featuredCategories', 'dealsOfTheDay', 'stats', 'newArrivals', 'heroSliders'));
    }

    public function products(Request $request): View|Application|Factory
    {
        $query = Product::approved()->with(['category', 'vendor']);

        // Filter by category if provided
        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // Add sorting functionality
        $sortBy = $request->get('sort', 'featured');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->appends($request->all());

        // Get all approved categories for filter dropdown
        $categories = Category::approved()->active()->get();

        return view('customer.products', compact('products', 'categories'));
    }

    public function show(Product $product): View|Application|Factory
    {
        // Only show approved products
        if (!$product->isApproved()) {
            abort(404);
        }

        // Get related products from the same category (excluding current product)
        $relatedProducts = Product::approved()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('customer.product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Get random content for popup display
     */
    public function getPopupContent(): JsonResponse
    {
        $contentTypes = ['product', 'deal', 'category', 'offer'];
        $contentType = $contentTypes[array_rand($contentTypes)];

        $content = [];

        switch ($contentType) {
            case 'product':
                $product = Product::approved()->inRandomOrder()->first();
                if ($product) {
                    $content = [
                        'type' => 'product',
                        'title' => 'Featured Product',
                        'subtitle' => $product->name,
                        'description' => 'Check out this amazing product!',
                        'image' => $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300?text=Product',
                        'price' => '$' . number_format($product->price, 2),
                        'action_text' => 'View Product',
                        'action_url' => route('product.show', $product),
                        'badge' => 'HOT PRODUCT'
                    ];
                }
                break;

            case 'deal':
                $deal = DealOfDay::with('product')->running()->inRandomOrder()->first();
                if ($deal) {
                    $content = [
                        'type' => 'deal',
                        'title' => 'Deal of the Day',
                        'subtitle' => $deal->title,
                        'description' => 'Limited time offer - Don\'t miss out!',
                        'image' => $deal->image_url ?: 'https://via.placeholder.com/400x300?text=Deal',
                        'price' => '$' . number_format($deal->deal_price, 2),
                        'original_price' => '$' . number_format($deal->original_price, 2),
                        'discount' => $deal->discount_percentage . '% OFF',
                        'action_text' => 'Grab Deal',
                        'action_url' => route('deals.show', $deal),
                        'badge' => 'LIMITED TIME'
                    ];
                }
                break;

            case 'category':
                $category = Category::approved()->active()->withCount('products')->inRandomOrder()->first();
                if ($category) {
                    $content = [
                        'type' => 'category',
                        'title' => 'Explore Category',
                        'subtitle' => $category->name,
                        'description' => 'Discover amazing products in this category',
                        'image' => $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x300?text=Category',
                        'stats' => $category->products_count . ' products available',
                        'action_text' => 'Browse Category',
                        'action_url' => route('categories.show', $category),
                        'badge' => 'TRENDING'
                    ];
                }
                break;

            case 'offer':
                $content = [
                    'type' => 'offer',
                    'title' => 'Special Offer',
                    'subtitle' => 'Free Shipping on Orders Over $50',
                    'description' => 'Shop now and get free shipping on all orders above $50. Limited time offer!',
                    'image' => 'https://via.placeholder.com/400x300/4F46E5/FFFFFF?text=Free+Shipping',
                    'action_text' => 'Shop Now',
                    'action_url' => route('products.all'),
                    'badge' => 'FREE SHIPPING'
                ];
                break;
        }

        // If no content found, return default
        if (empty($content)) {
            $content = [
                'type' => 'welcome',
                'title' => 'Welcome to Zayrah!',
                'subtitle' => 'Your Ultimate Shopping Destination',
                'description' => 'Discover amazing products from trusted vendors with fast shipping and secure payments.',
                'image' => 'https://via.placeholder.com/400x300/222222/FFFFFF?text=Zayrah',
                'action_text' => 'Start Shopping',
                'action_url' => route('products.all'),
                'badge' => 'WELCOME'
            ];
        }

        return response()->json($content);
    }
}
