<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index(): Factory|View
    {
        // Get current date and previous month for comparisons
        $currentDate = Carbon::now();
        $previousMonth = Carbon::now()->subMonth();
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        try {
            $currentMonthSales = Order::whereMonth('created_at', $currentDate->month)
                ->whereYear('created_at', $currentDate->year)
                ->sum('total_amount');

            $lastMonthSales = Order::whereMonth('created_at', $previousMonth->month)
                ->whereYear('created_at', $previousMonth->year)
                ->sum('total_amount');

            $salesGrowth = $lastMonthSales > 0 ? (($currentMonthSales - $lastMonthSales) / $lastMonthSales) * 100 : 0;
        } catch (\Exception $e) {
            \Log::error('Error fetching sales analytics: ' . $e->getMessage());
            $currentMonthSales = 0;
            $lastMonthSales = 0;
            $salesGrowth = 0;
        }

        // Order Analytics
        try {
            $currentMonthOrders = Order::whereMonth('created_at', $currentDate->month)
                ->whereYear('created_at', $currentDate->year)
                ->count();

            $lastMonthOrders = Order::whereMonth('created_at', $previousMonth->month)
                ->whereYear('created_at', $previousMonth->year)
                ->count();

            $orderGrowth = $lastMonthOrders > 0 ? (($currentMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0;
        } catch (\Exception $e) {
            \Log::error('Error fetching order analytics: ' . $e->getMessage());
            $currentMonthOrders = 0;
            $lastMonthOrders = 0;
            $orderGrowth = 0;
        }

        // Customer Analytics
        try {
            $currentMonthCustomers = Customer::whereMonth('created_at', $currentDate->month)
                ->whereYear('created_at', $currentDate->year)
                ->count();

            $lastMonthCustomers = Customer::whereMonth('created_at', $previousMonth->month)
                ->whereYear('created_at', $previousMonth->year)
                ->count();

            $customerGrowth = $lastMonthCustomers > 0 ? (($currentMonthCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100 : 0;
        } catch (\Exception $e) {
            \Log::error('Error fetching customer analytics: ' . $e->getMessage());
            $currentMonthCustomers = 0;
            $lastMonthCustomers = 0;
            $customerGrowth = 0;
        }

        // Product Analytics
        try {
            $totalProducts = Product::count();
            $activeProducts = Product::where('status', 'active')->count();
            $lowStockProducts = Product::whereBetween('stock', [1, 10])->count();
            $outOfStockProducts = Product::where('stock', 0)->count();
        } catch (\Exception $e) {
            \Log::error('Error fetching product analytics: ' . $e->getMessage());
            $totalProducts = 0;
            $activeProducts = 0;
            $lowStockProducts = 0;
            $outOfStockProducts = 0;
        }

        // Revenue Analytics by Month (Last 6 months)
        try {
            $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_amount) as revenue')
                ->where('created_at', '>=', Carbon::now()->subMonths(6))
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get()
                ->map(function ($item) {
                    $date = Carbon::createFromDate($item->year, $item->month, 1);
                    return [
                        'month' => $date->format('M Y'),
                        'revenue' => $item->revenue
                    ];
                });
        } catch (\Exception $e) {
            \Log::error('Error fetching monthly revenue: ' . $e->getMessage());
            $monthlyRevenue = collect();
        }

        // Top Selling Products
        try {
            $topSellingProducts = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->selectRaw('products.name, SUM(order_items.quantity) as total_sold, SUM(order_items.total_price) as total_revenue')
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching top selling products: ' . $e->getMessage());
            $topSellingProducts = collect();
        }

        // Order Status Distribution
        try {
            $orderStatusDistribution = Order::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
                ->pluck('count', 'status')
                ->toArray();
        } catch (\Exception $e) {
            \Log::error('Error fetching order status distribution: ' . $e->getMessage());
            $orderStatusDistribution = [];
        }

        // Payment Method Distribution
        try {
            $paymentMethodDistribution = Payment::selectRaw('payment_method, COUNT(*) as count')
                ->groupBy('payment_method')
                ->get()
                ->pluck('count', 'payment_method')
                ->toArray();
        } catch (\Exception $e) {
            \Log::error('Error fetching payment method distribution: ' . $e->getMessage());
            $paymentMethodDistribution = [];
        }

        // Recent Orders
        try {
            $recentOrders = Order::with(['customer', 'payment'])
                ->latest()
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching recent orders: ' . $e->getMessage());
            $recentOrders = collect();
        }

        // Top Categories by Product Count
        try {
            $topCategories = Category::withCount('products')
                ->orderBy('products_count', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching top categories: ' . $e->getMessage());
            $topCategories = collect();
        }

        // Vendor Performance
        try {
            $vendorPerformance = Vendor::withCount('products')
                ->withSum('products', 'stock')
                ->orderBy('products_count', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching vendor performance: ' . $e->getMessage());
            $vendorPerformance = collect();
        }

        // Daily Sales (Last 7 days)
        try {
            $dailySales = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders')
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get()
                ->map(function ($item) {
                    return [
                        'date' => Carbon::parse($item->date)->format('M d'),
                        'revenue' => $item->revenue,
                        'orders' => $item->orders
                    ];
                });
        } catch (\Exception $e) {
            \Log::error('Error fetching daily sales: ' . $e->getMessage());
            $dailySales = collect();
        }

        // Customer Demographics
        try {
            $customerDemographics = [
                'new_customers' => Customer::where('created_at', '>=', $currentMonth)->count(),
                'returning_customers' => Customer::where('created_at', '<', $currentMonth)->count(),
                'total_customers' => Customer::count(),
            ];
        } catch (\Exception $e) {
            \Log::error('Error fetching customer demographics: ' . $e->getMessage());
            $customerDemographics = [
                'new_customers' => 0,
                'returning_customers' => 0,
                'total_customers' => 0,
            ];
        }

        // Inventory Value
        try {
            $inventoryValue = Product::sum(DB::raw('price * stock'));
        } catch (\Exception $e) {
            \Log::error('Error calculating inventory value: ' . $e->getMessage());
            $inventoryValue = 0;
        }

        return view('admin.dashboard', compact(
            'currentMonthSales',
            'lastMonthSales',
            'salesGrowth',
            'currentMonthOrders',
            'lastMonthOrders',
            'orderGrowth',
            'currentMonthCustomers',
            'lastMonthCustomers',
            'customerGrowth',
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'monthlyRevenue',
            'topSellingProducts',
            'orderStatusDistribution',
            'paymentMethodDistribution',
            'recentOrders',
            'topCategories',
            'vendorPerformance',
            'dailySales',
            'customerDemographics',
            'inventoryValue'
        ));
    }

    public function getChartData(): JsonResponse
    {
        try {
            // API endpoint for AJAX chart data updates
            $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_amount) as revenue')
                ->where('created_at', '>=', Carbon::now()->subMonths(12))
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();

            return response()->json($monthlyRevenue);
        } catch (\Exception $e) {
            \Log::error('Error fetching chart data: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch chart data'], 500);
        }
    }
}
