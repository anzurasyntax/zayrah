@extends('admin.layouts.app')

@section('dashboard')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-6">
         <!-- Header Section -->
     <div class="mb-8">
         <h1 class="text-4xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
         <p class="text-gray-600">Welcome back! Here's what's happening with your business today.</p>
         <div class="flex items-center space-x-4 mt-4">
             <div class="flex items-center text-sm text-gray-500">
                 <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
                 Last updated: {{ now()->format('M d, Y \a\t g:i A') }}
             </div>
             <button onclick="refreshDashboard()" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                 <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                 </svg>
                 Refresh
             </button>
             <div id="loading-indicator" class="hidden">
                 <div class="flex items-center text-blue-600">
                     <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                     Loading...
                 </div>
             </div>
         </div>
     </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Revenue Card -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Revenue</p>
                    <p class="text-3xl font-bold">PKR {{ number_format($currentMonthSales ?? 0, 0) }}</p>
                    <p class="text-green-100 text-sm mt-1">
                        @if(isset($salesGrowth))
                            @if($salesGrowth > 0)
                                <span class="text-green-200">↗ +{{ number_format($salesGrowth, 1) }}%</span>
                            @else
                                <span class="text-red-200">↘ {{ number_format($salesGrowth, 1) }}%</span>
                            @endif
                            vs last month
                        @endif
                    </p>
                </div>
                <div class="p-3 bg-green-400 bg-opacity-30 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Orders</p>
                    <p class="text-3xl font-bold">{{ number_format($currentMonthOrders ?? 0) }}</p>
                    <p class="text-blue-100 text-sm mt-1">
                        @if(isset($orderGrowth))
                            @if($orderGrowth > 0)
                                <span class="text-blue-200">↗ +{{ number_format($orderGrowth, 1) }}%</span>
                            @else
                                <span class="text-red-200">↘ {{ number_format($orderGrowth, 1) }}%</span>
                            @endif
                            vs last month
                        @endif
                    </p>
                </div>
                <div class="p-3 bg-blue-400 bg-opacity-30 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">New Customers</p>
                    <p class="text-3xl font-bold">{{ number_format($currentMonthCustomers ?? 0) }}</p>
                    <p class="text-purple-100 text-sm mt-1">
                        @if(isset($customerGrowth))
                            @if($customerGrowth > 0)
                                <span class="text-purple-200">↗ +{{ number_format($customerGrowth, 1) }}%</span>
                            @else
                                <span class="text-red-200">↘ {{ number_format($customerGrowth, 1) }}%</span>
                            @endif
                            vs last month
                        @endif
                    </p>
                </div>
                <div class="p-3 bg-purple-400 bg-opacity-30 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Products Card -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Products</p>
                    <p class="text-3xl font-bold">{{ number_format($totalProducts ?? 0) }}</p>
                    <p class="text-orange-100 text-sm mt-1">
                        <span class="text-orange-200">{{ number_format($activeProducts ?? 0) }} active</span>
                    </p>
                </div>
                <div class="p-3 bg-orange-400 bg-opacity-30 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Revenue Trend</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-full">6 Months</button>
                    <button class="px-3 py-1 text-sm text-gray-500 hover:bg-gray-100 rounded-full">1 Year</button>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center">
                @if(isset($monthlyRevenue) && $monthlyRevenue->count() > 0)
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                @else
                    <div class="text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <p>No revenue data available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Status Distribution -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">Order Status Distribution</h3>
            <div class="space-y-4">
                                 @if(isset($orderStatusDistribution) && is_array($orderStatusDistribution) && count($orderStatusDistribution) > 0)
                     @foreach($orderStatusDistribution as $status => $count)
                        @php
                            $totalOrders = array_sum($orderStatusDistribution);
                            $percentage = $totalOrders > 0 ? ($count / $totalOrders) * 100 : 0;
                            $statusColors = [
                                'pending' => 'bg-yellow-500',
                                'processing' => 'bg-blue-500',
                                'shipped' => 'bg-indigo-500',
                                'delivered' => 'bg-green-500',
                                'cancelled' => 'bg-red-500',
                                'refunded' => 'bg-gray-500'
                            ];
                            $color = $statusColors[$status] ?? 'bg-gray-500';
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 {{ $color }} rounded-full mr-3"></div>
                                <span class="text-sm font-medium text-gray-700 capitalize">{{ $status }}</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-12 text-right">{{ number_format($percentage, 1) }}%</span>
                                <span class="text-sm font-semibold text-gray-800 w-8 text-right">{{ $count }}</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-8">
                        <p>No order data available</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Additional Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Top Selling Products -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Top Selling Products</h3>
            <div class="space-y-3">
                                 @if(isset($topSellingProducts) && $topSellingProducts->count() > 0)
                     @foreach($topSellingProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800 truncate">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">{{ number_format($product->total_sold) }} sold</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600">PKR {{ number_format($product->total_revenue, 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-4">
                        <p>No sales data available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Top Categories -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Top Categories</h3>
            <div class="space-y-3">
                                 @if(isset($topCategories) && $topCategories->count() > 0)
                     @foreach($topCategories as $category)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">{{ $category->name }}</p>
                                <p class="text-sm text-gray-500">{{ $category->products_count }} products</p>
                            </div>
                            <div class="w-16 bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full text-center">
                                {{ $category->products_count }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-4">
                        <p>No category data available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Vendor Performance -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Top Vendors</h3>
            <div class="space-y-3">
                                 @if(isset($vendorPerformance) && $vendorPerformance->count() > 0)
                     @foreach($vendorPerformance as $vendor)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800 truncate">{{ $vendor->name }}</p>
                                <p class="text-sm text-gray-500">{{ $vendor->products_count }} products</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-blue-600">{{ $vendor->products_sum_stock ?? 0 }} stock</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-4">
                        <p>No vendor data available</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Activity and Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
            </div>
            <div class="space-y-4">
                                 @if(isset($recentOrders) && $recentOrders->count() > 0)
                     @foreach($recentOrders as $order)
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 rounded-full 
                                        {{ $order->status === 'pending' ? 'bg-yellow-500' : 
                                           ($order->status === 'processing' ? 'bg-blue-500' : 
                                           ($order->status === 'shipped' ? 'bg-indigo-500' : 
                                           ($order->status === 'delivered' ? 'bg-green-500' : 
                                           ($order->status === 'cancelled' ? 'bg-red-500' : 'bg-gray-500')))) }}">
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">#{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $order->customer->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-800">PKR {{ number_format($order->total_amount, 0) }}</p>
                                <p class="text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-8">
                        <p>No recent orders</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.product.create') }}" class="flex flex-col items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mb-3 group-hover:bg-blue-600 transition-colors">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Add Product</span>
                </a>

                <a href="{{ route('admin.category.create') }}" class="flex flex-col items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
                    <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mb-3 group-hover:bg-purple-600 transition-colors">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Add Category</span>
                </a>

                <a href="{{ route('admin.vendor.create') }}" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-3 group-hover:bg-green-600 transition-colors">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Add Vendor</span>
                </a>

                                 <a href="{{ route('admin.inventory.index') }}" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                     <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-3 group-hover:bg-green-600 transition-colors">
                         <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                         </svg>
                     </div>
                     <span class="text-sm font-medium text-gray-700 text-center">Inventory</span>
                 </a>

                 <a href="{{ route('admin.orders.export') }}" class="flex flex-col items-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors group">
                     <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mb-3 group-hover:bg-orange-600 transition-colors">
                         <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                         </svg>
                     </div>
                     <span class="text-sm font-medium text-gray-700 text-center">Export Data</span>
                 </a>
            </div>
        </div>
    </div>

    <!-- Inventory Alerts -->
    @if(isset($lowStockProducts) && $lowStockProducts > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-8">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.992-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-medium text-yellow-800">Inventory Alert</h3>
                <div class="mt-2 text-yellow-700">
                    <p>You have <strong>{{ $lowStockProducts }} products</strong> with low stock (≤10 units) and <strong>{{ $outOfStockProducts ?? 0 }} products</strong> out of stock.</p>
                </div>
                                 <div class="mt-4">
                     <a href="{{ route('admin.inventory.index') }}" class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-md text-sm font-medium hover:bg-yellow-200 transition-colors">
                         Review Inventory
                     </a>
                 </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Chart.js for Revenue Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Revenue Chart
 @if(isset($monthlyRevenue) && $monthlyRevenue->count() > 0)
 try {
     const ctx = document.getElementById('revenueChart');
     if (ctx) {
         const revenueChart = new Chart(ctx, {
             type: 'line',
             data: {
                 labels: {!! json_encode(array_column($monthlyRevenue->toArray(), 'month')) !!},
                 datasets: [{
                     label: 'Revenue (PKR)',
                     data: {!! json_encode(array_column($monthlyRevenue->toArray(), 'revenue')) !!},
                     borderColor: 'rgb(59, 130, 246)',
                     backgroundColor: 'rgba(59, 130, 246, 0.1)',
                     borderWidth: 3,
                     fill: true,
                     tension: 0.4,
                     pointBackgroundColor: 'rgb(59, 130, 246)',
                     pointBorderColor: '#fff',
                     pointBorderWidth: 2,
                     pointRadius: 6
                 }]
             },
             options: {
                 responsive: true,
                 maintainAspectRatio: false,
                 plugins: {
                     legend: {
                         display: false
                     }
                 },
                 scales: {
                     y: {
                         beginAtZero: true,
                         grid: {
                             color: 'rgba(0, 0, 0, 0.1)'
                         },
                         ticks: {
                             callback: function(value) {
                                 return 'PKR ' + value.toLocaleString();
                             }
                         }
                     },
                     x: {
                         grid: {
                             display: false
                         }
                     }
                 },
                 interaction: {
                     intersect: false,
                     mode: 'index'
                 }
             }
         });
     }
 } catch (error) {
     console.error('Error creating revenue chart:', error);
     // Show fallback message
     const chartContainer = document.getElementById('revenueChart');
     if (chartContainer) {
         chartContainer.innerHTML = '<div class="text-center text-gray-500"><p>Chart could not be loaded</p></div>';
     }
 }
 @endif

 // Refresh Dashboard Function
 function refreshDashboard() {
     const loadingIndicator = document.getElementById('loading-indicator');
     const refreshButton = document.querySelector('button[onclick="refreshDashboard()"]');
     
     if (loadingIndicator && refreshButton) {
         loadingIndicator.classList.remove('hidden');
         refreshButton.classList.add('hidden');
         
         // Simulate loading for better UX
         setTimeout(() => {
             location.reload();
         }, 500);
     } else {
         location.reload();
     }
 }
 
 // Auto-refresh every 5 minutes (optional)
 // setInterval(function() {
 //     // You can implement AJAX refresh here instead of full page reload
 //     console.log('Dashboard data can be refreshed via AJAX');
 // }, 300000);
 
 // Add error handling for chart
 window.addEventListener('error', function(e) {
     console.error('Dashboard error:', e.error);
     // You can show a user-friendly error message here
 });
</script>
@endsection
