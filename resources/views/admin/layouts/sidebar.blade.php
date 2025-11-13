
    <nav class="p-6 space-y-2 text-sm">
        <a href="/admin/dashboard"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/dashboard') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/dashboard') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8h4a2 2 0 012 2v6a2 2 0 01-2 2h-4m-4 0H5a2 2 0 01-2-2v-6a2 2 0 012-2h4"/>
            </svg>
            Dashboard
        </a>

        <a href="/admin/vendor"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/vendor*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/vendor*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="m22 21-3-3m0 0a5.196 5.196 0 0 0 0-7.071 5.196 5.196 0 0 0-7.071 0 5.196 5.196 0 0 0 0 7.071 5.196 5.196 0 0 0 7.071 0z"></path>
            </svg>
            Vendors
        </a>

        <a href="/admin/category"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/category*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/category*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            Categories
        </a>

        <a href="{{ route('admin.category.pending') }}"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-orange-100 font-medium transition-all duration-200 {{ request()->is('admin/category/pending') ? 'bg-orange-100 text-orange-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/category/pending') ? 'text-orange-600' : 'text-orange-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12,6 12,12 16,14"></polyline>
            </svg>
            Pending Categories
            @php
                use App\Models\Category;
                $pendingCategoriesCount = Category::pending()->count();
            @endphp
            @if($pendingCategoriesCount > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingCategoriesCount }}</span>
            @endif
        </a>

        <a href="/admin/product"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/product*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/product*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 13V7a2 2 0 00-2-2h-6l-2-2H6a2 2 0 00-2 2v6"/>
                <rect x="8" y="16" width="8" height="6" rx="1"/>
            </svg>
            Products
        </a>
        <a href="/admin/activity"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/product*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12h3l2.5-5 4 10 2.5-5H21"/>
            </svg>

            Activity
        </a>
        <!-- Hero Slider Section -->
        <div class="space-y-1">
            <a href="{{ route('admin.hero_sliders.index') }}"
               class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/hero_sliders*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
                <svg class="w-5 h-5 {{ request()->is('admin/hero_sliders*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Hero Sliders
                @php
                    use App\Models\HeroSlider;
                    $activeSlidersCount = HeroSlider::where('is_active', true)->count();
                @endphp
                @if($activeSlidersCount > 0)
                    <span class="ml-auto bg-green-500 text-white text-xs rounded-full px-2 py-1">{{ $activeSlidersCount }}</span>
                @endif
            </a>

            <!-- Hero Slider Sub-menu -->
            @if(request()->is('admin/hero_sliders*'))
                <div class="ml-8 space-y-1">
                    <a href="{{ route('admin.hero_sliders.index') }}"
                       class="flex items-center gap-2 py-1 px-3 rounded-md text-sm hover:bg-blue-50 transition-all duration-200 {{ request()->is('admin/hero_sliders') && !request()->is('admin/hero_sliders/create') && !request()->is('admin/hero_sliders/*/edit') ? 'text-blue-600 bg-blue-50' : 'text-gray-600' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        View All
                    </a>

                    <a href="{{ route('admin.hero_sliders.create') }}"
                       class="flex items-center gap-2 py-1 px-3 rounded-md text-sm hover:bg-green-50 transition-all duration-200 {{ request()->is('admin/hero_sliders/create') ? 'text-green-600 bg-green-50' : 'text-gray-600' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add New
                    </a>
                </div>
            @endif
        </div>

        <!-- Deal of Day Section -->
        <div class="space-y-1">
            <a href="{{ route('admin.deals.index') }}"
               class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/deals*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
                <svg class="w-5 h-5 {{ request()->is('admin/deals*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Deal of Day
                @php
                    use App\Models\DealOfDay;
                    $todayDealsCount = DealOfDay::today()->active()->count();
                    $upcomingDealsCount = DealOfDay::upcoming()->active()->count();
                @endphp
                @if($todayDealsCount > 0)
                    <span class="ml-auto bg-green-500 text-white text-xs rounded-full px-2 py-1">{{ $todayDealsCount }} Live</span>
                @elseif($upcomingDealsCount > 0)
                    <span class="ml-auto bg-blue-500 text-white text-xs rounded-full px-2 py-1">{{ $upcomingDealsCount }}</span>
                @endif
            </a>

            <!-- Deal of Day Sub-menu -->
            @if(request()->is('admin/deals*'))
                <div class="ml-8 space-y-1">
                    <a href="{{ route('admin.deals.index') }}"
                       class="flex items-center gap-2 py-1 px-3 rounded-md text-sm hover:bg-blue-50 transition-all duration-200 {{ request()->is('admin/deals') && !request()->is('admin/deals/create') && !request()->is('admin/deals/*/edit') ? 'text-blue-600 bg-blue-50' : 'text-gray-600' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        View All
                    </a>

                    <a href="{{ route('admin.deals.create') }}"
                       class="flex items-center gap-2 py-1 px-3 rounded-md text-sm hover:bg-green-50 transition-all duration-200 {{ request()->is('admin/deals/create') ? 'text-green-600 bg-green-50' : 'text-gray-600' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add New Deal
                    </a>
                </div>
            @endif
        </div>

        <a href="{{ route('admin.product.pending') }}"
           class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-orange-100 font-medium transition-all duration-200 {{ request()->is('admin/product/pending') ? 'bg-orange-100 text-orange-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/product/pending') ? 'text-orange-600' : 'text-orange-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12,6 12,12 16,14"></polyline>
            </svg>
            Pending Products
            @php

                $pendingProductsCount = App\Models\Product::pending()->count();
            @endphp
            @if($pendingProductsCount > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingProductsCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 font-medium transition-all duration-200 {{ request()->is('admin/orders*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/orders*') ? 'text-blue-600' : 'text-blue-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3h18v4H3V3zm0 6h18v4H3V9zm0 6h18v4H3v-4z"/>
            </svg>
            Orders
            @php
                use App\Models\Order;
                $pendingOrdersCount = Order::where('status', 'pending')->count();
            @endphp
            @if($pendingOrdersCount > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingOrdersCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-green-100 font-medium transition-all duration-200 {{ request()->is('admin/inventory*') ? 'bg-green-100 text-green-700' : 'text-gray-700' }}">
            <svg class="w-5 h-5 {{ request()->is('admin/inventory*') ? 'text-green-600' : 'text-green-500' }}" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Inventory
            @php
                use App\Models\Product;
                $lowStockCount = Product::where('stock', '<=', 10)->count();
            @endphp
            @if($lowStockCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $lowStockCount }}</span>
            @endif
        </a>

        <a href="#" class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-blue-100 text-gray-700 font-medium transition-all duration-200">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 1v22M4.93 4.93l14.14 14.14M1 12h22M4.93 19.07l14.14-14.14"/>
            </svg>
            Settings
        </a>
        <!-- Analytics Section -->
        <div class="space-y-1">
            <a href="{{ route('admin.analytics.index') }}"
               class="flex items-center gap-3 py-2 px-4 rounded-lg hover:bg-purple-100 font-medium transition-all duration-200 {{ request()->is('admin/analytics*') ? 'bg-purple-100 text-purple-700' : 'text-gray-700' }}">
                <svg class="w-5 h-5 {{ request()->is('admin/analytics*') ? 'text-purple-600' : 'text-purple-500' }}" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M3 12h18M9 6h6m-3 0v12"/>
                </svg>
                Analytics
            </a>

        </div>

    </nav>
