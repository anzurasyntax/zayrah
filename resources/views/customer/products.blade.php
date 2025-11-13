@extends('customer.layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-[#EDF6F5] via-white to-[#EDF6F5] py-20">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-32 h-32 bg-[#222222] rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-48 h-48 bg-gray-400 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="font-second text-5xl md:text-6xl font-bold text-[#222222] mb-6">
                Our Products
            </h1>
            <div class="w-32 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Explore our premium collection of carefully curated products designed to elevate your lifestyle
            </p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            @if($products->count() > 0 || $categories->count() > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Sidebar Filters -->
                    <div class="lg:w-1/4">
                        <div class="bg-gradient-to-br from-[#EDF6F5] to-white rounded-2xl p-6 shadow-lg sticky top-6">
                            <h3 class="font-second text-2xl font-bold text-[#222222] mb-6 flex items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                Filters
                            </h3>

                            <!-- Category Filter -->
                            <div class="mb-8">
                                <h4 class="font-semibold text-[#222222] mb-4 text-lg">Categories</h4>
                                <div class="space-y-3">
                                    <!-- All Categories Option -->
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="radio"
                                               name="category"
                                               value="all"
                                               class="w-4 h-4 text-[#222222] border-gray-300 focus:ring-[#222222] focus:ring-2"
                                               {{ request('category', 'all') == 'all' ? 'checked' : '' }}
                                               onchange="filterProducts()">
                                        <span class="text-gray-700 group-hover:text-[#222222] transition-colors font-medium">
                                            All Categories
                                            <span class="text-sm text-gray-500 ml-2">({{ $products->total() }})</span>
                                        </span>
                                    </label>

                                    @foreach($categories as $category)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="radio"
                                                   name="category"
                                                   value="{{ $category->id }}"
                                                   class="w-4 h-4 text-[#222222] border-gray-300 focus:ring-[#222222] focus:ring-2"
                                                   {{ request('category') == $category->id ? 'checked' : '' }}
                                                   onchange="filterProducts()">
                                            <span class="text-gray-700 group-hover:text-[#222222] transition-colors font-medium">
                                                {{ $category->name }}
                                                <span class="text-sm text-gray-500 ml-2">({{ $category->products()->approved()->count() }})</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Clear Filters -->
                            <button onclick="clearFilters()"
                                    class="w-full bg-white border-2 border-[#222222] text-[#222222] py-3 rounded-xl font-semibold hover:bg-[#222222] hover:text-white transition-all duration-300">
                                Clear All Filters
                            </button>
                        </div>
                    </div>

                    <!-- Products Content -->
                    <div class="lg:w-3/4">
                        <!-- Filter Bar -->
                        <div class="mb-8 flex flex-wrap items-center justify-between gap-4 bg-gray-50 p-4 rounded-xl">
                            <div class="flex items-center gap-2">
                                <span class="text-gray-600 font-medium">Showing {{ $products->count() }} of {{ $products->total() }} products</span>
                                @if(request('category') && request('category') != 'all')
                                    @php $selectedCategory = $categories->find(request('category')); @endphp
                                    @if($selectedCategory)
                                        <span class="bg-[#222222] text-white px-3 py-1 rounded-full text-sm ml-2">
                                            {{ $selectedCategory->name }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                            <div class="flex gap-3">
                                <form method="GET" class="flex gap-3">
                                    <input type="hidden" name="category" value="{{ request('category', 'all') }}">
                                    <select name="sort"
                                            onchange="this.form.submit()"
                                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#222222] focus:outline-none bg-white">
                                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Sort by: Featured</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                                    </select>
                                </form>
                            </div>
                        </div>

                        @if($products->count() > 0)
                            <!-- Products Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                                @foreach($products as $product)
                        <a href="{{ route('product.show', $product->id) }}" class="block group relative bg-white rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition-all duration-500 overflow-hidden border border-gray-100">
                            <!-- Product Image -->
                            <div class="relative overflow-hidden rounded-t-3xl">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-700">

                                <!-- Gradient Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400"></div>

                                <!-- Category Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="bg-[#222222]/90 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-semibold">
                                        {{ $product->category->name ?? 'Premium' }}
                                    </span>
                                </div>

                                <!-- Stock Status -->
                                @if($product->stock > 0)
                                    <div class="absolute top-4 right-4">
                                        <span class="bg-green-500/90 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-semibold">
                                            In Stock
                                        </span>
                                    </div>
                                @else
                                    <div class="absolute top-4 right-4">
                                        <span class="bg-red-500/90 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-semibold">
                                            Out of Stock
                                        </span>
                                    </div>
                                @endif

                                <!-- Quick Actions -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-400">
                                    <div class="flex gap-3">
                                        <button class="bg-white/95 backdrop-blur-sm text-[#222222] p-3 rounded-full hover:bg-[#222222] hover:text-white transition-colors duration-300 shadow-lg">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        <button class="bg-white/95 backdrop-blur-sm text-[#222222] p-3 rounded-full hover:bg-[#222222] hover:text-white transition-colors duration-300 shadow-lg">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-6">
                                <!-- Product Name -->
                                <h3 class="font-second text-xl font-bold text-[#222222] mb-3 group-hover:text-gray-700 transition-colors line-clamp-1">
                                    {{ $product->name }}
                                </h3>

                                <!-- Description -->
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                    {{ $product->description }}
                                </p>

                                <!-- Vendor Info -->
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-6 h-6 bg-[#222222] rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">{{ substr($product->vendor->business_name ?? 'S', 0, 1) }}</span>
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        by {{ $product->vendor->business_name ?? 'Store' }}
                                    </span>
                                </div>

                                <!-- Price and Stock -->
                                <div class="flex items-center justify-between mb-6">
                                    <div class="text-3xl font-bold text-[#222222]">
                                        PKR {{ number_format($product->price, 2) }}
                                    </div>
                                    <div class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                        {{ $product->stock }} left
                                    </div>
                                </div>

                                <!-- Add to Cart Button -->
                                <button onclick="event.preventDefault(); event.stopPropagation(); addToCart({{ $product->id }}, 1)" class="w-full bg-gradient-to-r from-[#222222] to-gray-700 text-white py-4 rounded-2xl font-bold text-lg hover:from-gray-700 hover:to-[#222222] transform hover:scale-[1.02] transition-all duration-300 shadow-lg hover:shadow-xl {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                    @if($product->stock > 0)
                                        Add to Cart
                                    @else
                                        Out of Stock
                                    @endif
                                </button>
                            </div>

                            <!-- Decorative Elements -->
                            <div class="absolute -top-2 -right-2 w-16 h-16 bg-gradient-to-br from-[#EDF6F5] to-transparent rounded-full opacity-50"></div>
                            <div class="absolute -bottom-2 -left-2 w-12 h-12 bg-gradient-to-tr from-gray-200 to-transparent rounded-full opacity-30"></div>
                        </a>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="mt-16 flex justify-center">
                                <div class="bg-white rounded-2xl shadow-lg p-4">
                                    {{ $products->links() }}
                                </div>
                            </div>
                        @else
                            <!-- No Products Found -->
                            <div class="text-center py-20">
                                <div class="w-24 h-24 bg-gray-100 rounded-full mx-auto flex items-center justify-center mb-6">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M9 6l8-3"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-700 mb-4">No Products Found</h3>
                                <p class="text-gray-500 mb-6">Try selecting a different category or clearing your filters.</p>
                                <button onclick="clearFilters()" class="bg-[#222222] text-white px-6 py-3 rounded-xl hover:bg-gray-700 transition-colors">
                                    Clear Filters
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-20">
                    <div class="mb-8">
                        <div class="w-32 h-32 bg-gray-100 rounded-full mx-auto flex items-center justify-center mb-6">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M9 6l8-3"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-4">No Products Found</h3>
                        <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">
                            We're working hard to stock our shelves. Check back soon for amazing products!
                        </p>
                    </div>
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-3 bg-gradient-to-r from-[#222222] to-gray-700 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:from-gray-700 hover:to-[#222222] transform hover:scale-105 transition-all duration-300 shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Back to Home</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #222222;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    <script>
        function filterProducts() {
            const selectedCategory = document.querySelector('input[name="category"]:checked').value;
            const currentSort = new URLSearchParams(window.location.search).get('sort') || 'featured';

            const url = new URL(window.location.href);
            url.searchParams.set('category', selectedCategory);
            url.searchParams.set('sort', currentSort);

            window.location.href = url.toString();
        }

        function clearFilters() {
            const url = new URL(window.location.href);
            url.searchParams.delete('category');
            url.searchParams.delete('sort');

            window.location.href = url.toString();
        }

        function addToCart(productId, quantity = 1) {
            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showNotification(data.error, 'error');
                    return;
                }

                showNotification(data.success, 'success');
                updateCartCount();
            })
            .catch(error => {
                console.error('Error adding to cart:', error);
                showNotification('Error adding item to cart', 'error');
            });
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg text-white font-semibold transform translate-x-full transition-transform duration-300`;
            switch (type) {
                case 'success':
                    notification.classList.add('bg-green-500');
                    break;
                case 'error':
                    notification.classList.add('bg-red-500');
                    break;
                case 'warning':
                    notification.classList.add('bg-yellow-500');
                    break;
                default:
                    notification.classList.add('bg-blue-500');
            }

            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 100);

            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                    window.location.href = "/cart"; // or "{{ route('cart.index') }}" in Blade
                }, 300);
            }, 3000);
        }
    </script>
@endsection
