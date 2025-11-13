<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DealOfDay;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class DealController extends Controller
{
    /**
     * Display today's deals with countdown
     */
    public function index(): View|Application|Factory
    {
        // Get today's running deals
        $todayDeals = DealOfDay::with(['product.category', 'product.vendor'])
            ->running()
            ->orderBy('start_time')
            ->get();

        // Get upcoming deals (within 7 days)
        $upcomingDeals = DealOfDay::with(['product.category', 'product.vendor'])
            ->where('is_active', true)
            ->where('deal_date', '>', today())
            ->where('deal_date', '<=', today()->addDays(7))
            ->orderBy('deal_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        // Get featured deals (best discounts)
        $featuredDeals = DealOfDay::with(['product.category', 'product.vendor'])
            ->where('is_active', true)
            ->where('deal_date', '>=', today())
            ->orderBy('discount_percentage', 'desc')
            ->limit(8)
            ->get();

        return view('customer.deals.index', compact('todayDeals', 'upcomingDeals', 'featuredDeals'));
    }

    /**
     * Show a specific deal
     */
    public function show(DealOfDay $deal): View|Application|Factory
    {
        // Only show active deals that are still running or upcoming
        if (!$deal->is_active || ($deal->deal_date->isToday() && !$deal->isRunning() && $deal->hasStarted())) {
            abort(404, 'This deal is no longer available.');
        }

        // Load relationships
        $deal->load(['product.category', 'product.vendor']);

        // Get related deals from the same category (running or upcoming)
        $allRelatedDeals = DealOfDay::with(['product.category'])
            ->where('is_active', true)
            ->where('id', '!=', $deal->id)
            ->whereHas('product', function($query) use ($deal) {
                $query->where('category_id', $deal->product->category_id);
            })
            ->where('deal_date', '>=', today())
            ->get();

        // Filter to only running or upcoming deals
        $relatedDeals = $allRelatedDeals->filter(function ($relatedDeal) {
            return $relatedDeal->deal_date->isFuture() || $relatedDeal->isRunning();
        })->take(4);

        return view('customer.deals.show', compact('deal', 'relatedDeals'));
    }
}
