@extends('customer.layouts.app')

@section('content')
    <style>
        .product-image-glow {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }

        .quantity-controls {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .btn-add-cart {
            background: linear-gradient(135deg, #222222 0%, #4a5568 100%);
            transition: all 0.3s ease;
        }

        .btn-add-cart:hover {
            background: linear-gradient(135deg, #4a5568 0%, #222222 100%);
            transform: translateY(-2px);
        }

        .product-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .out-of-stock-badge {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
    </style>

    <section class="min-h-screen bg-gradient-to-br from-[#EDF6F5] to-white py-16">
        <div class="container mx-auto px-6">
            <!-- Breadcrumb -->
            <nav class="mb-8 text-sm">
                <a href="{{ url('/') }}" class="text-gray-500 hover:text-[#222222] transition-colors">Home</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('products.all') }}" class="text-gray-500 hover:text-[#222222] transition-colors">Products</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-[#222222] font-semibold">{{ Str::limit($product->name, 30) }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Product Image -->
                <div class="relative">
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden product-image-glow">
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-96 lg:h-[500px] object-cover hover:scale-105 transition-transform duration-500">

                        <!-- Stock Status Badge -->
                        <div class="absolute top-6 right-6">
                            @if($product->stock > 0)
                                <span class="product-badge text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    In Stock
                                </span>
                            @else
                                <span class="out-of-stock-badge text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <!-- Category Badge -->
                        <div class="absolute top-6 left-6">
                            <span class="bg-[#222222]/90 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                {{ $product->category->name ?? 'Premium' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="space-y-8">
                    <!-- Product Header -->
                    <div>
                        <h1 class="font-second text-4xl lg:text-5xl font-bold text-[#222222] mb-4 leading-tight">
                            {{ $product->name }}
                        </h1>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-4xl font-bold text-[#222222]">PKR {{ number_format($product->price, 2) }}</span>
                            <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                Added {{ $product->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>

                    <!-- Product Description -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-semibold text-xl text-[#222222] mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Description
                        </h3>
                        <p class="text-gray-700 text-lg leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <!-- Vendor Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-semibold text-xl text-[#222222] mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Vendor Information
                        </h3>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[#222222] rounded-full flex items-center justify-center">
                                <span class="text-white text-lg font-bold">{{ substr($product->vendor->name ?? 'S', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-[#222222]">{{ $product->vendor->name ?? 'Store' }}</p>
                                <p class="text-sm text-gray-500">{{ $product->vendor->company_name ?? 'Premium Seller' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Add to Cart Section -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="font-semibold text-xl text-[#222222] mb-2">Quantity Available</h3>
                                <p class="text-sm text-gray-600">
                                    @if($product->stock > 0)
                                        {{ $product->stock }} items in stock
                                    @else
                                        Currently out of stock
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="text-sm font-medium text-gray-700">Qty:</label>
                                <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden quantity-controls">
                                    <button onclick="decreaseQuantity()"
                                            class="px-4 py-2 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    <input type="number"
                                           value="1"
                                           min="1"
                                           max="{{ $product->stock }}"
                                           class="w-16 py-2 text-center border-0 focus:ring-0 font-semibold text-[#222222] bg-transparent"
                                           id="quantity-input">
                                    <button onclick="increaseQuantity()"
                                            class="px-4 py-2 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <button onclick="addToCart({{ $product->id }}, document.getElementById('quantity-input').value)"
                                    class="btn-add-cart w-full text-white py-4 rounded-2xl font-bold text-lg shadow-lg {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m.6 8l1.6 8H19M7 13v5a2 2 0 002 2h8a2 2 0 002-2v-5m-4 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                </svg>
                                @if($product->stock > 0)
                                    Add to Cart
                                @else
                                    Out of Stock
                                @endif
                            </button>

                            <div class="flex gap-3">
                                <a href="{{ route('products.all') }}"
                                   class="flex-1 bg-gray-100 text-[#222222] py-3 rounded-xl font-semibold text-center hover:bg-gray-200 transition-colors duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                                    </svg>
                                    Continue Shopping
                                </a>
                                <a href="{{ route('cart.index') }}"
                                   class="flex-1 bg-[#222222] text-white py-3 rounded-xl font-semibold text-center hover:bg-gray-700 transition-colors duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    View Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->count() > 0)
                <div class="mt-20">
                    <div class="text-center mb-12">
                        <h2 class="font-second text-3xl md:text-4xl font-bold text-[#222222] mb-4">
                            Related Products
                        </h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mb-6"></div>
                        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                            You might also like these similar products
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        @foreach($relatedProducts as $related)
                            <a href="{{ route('product.show', $related->id) }}" class="block group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                                <!-- Product Image -->
                                <div class="relative overflow-hidden">
                                    <img src="{{ asset('storage/' . $related->image) }}"
                                         alt="{{ $related->name }}"
                                         class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">

                                    <!-- Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                    <!-- Category Badge -->
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-[#222222] text-white px-3 py-1 rounded-full text-xs font-medium">
                                            {{ $related->category->name ?? 'Featured' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Product Info -->
                                <div class="p-6">
                                    <h3 class="font-second text-xl font-semibold text-[#222222] mb-2 group-hover:text-gray-700 transition-colors line-clamp-1">
                                        {{ $related->name }}
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        {{ Str::limit($related->description, 60) }}
                                    </p>

                                    <!-- Price and Stock -->
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="text-2xl font-bold text-[#222222]">
                                            PKR {{ number_format($related->price, 2) }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $related->stock }} in stock
                                        </div>
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <button onclick="event.preventDefault(); event.stopPropagation(); addToCart({{ $related->id }}, 1)" class="w-full bg-gradient-to-r from-[#222222] to-gray-700 text-white py-3 rounded-xl font-semibold hover:from-gray-700 hover:to-[#222222] transform hover:scale-105 transition-all duration-300 shadow-md">
                                        Add to Cart
                                    </button>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <script>
        function increaseQuantity() {
            const input = document.getElementById('quantity-input');
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.max);

            if (currentValue < maxValue) {
                input.value = currentValue + 1;
            } else {
                showNotification('Maximum available quantity reached', 'warning');
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity-input');
            const currentValue = parseInt(input.value);

            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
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
                    quantity: parseInt(quantity)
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
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg text-white font-semibold transform translate-x-full transition-transform duration-300`;

            // Set colors based on type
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

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 100);

            // Animate out and remove
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                    window.location.href = "/cart";
                }, 300);
            }, 3000);
        }

        // Line clamp utility
        document.addEventListener('DOMContentLoaded', function() {
            const style = document.createElement('style');
            style.textContent = `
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
            `;
            document.head.appendChild(style);
        });
    </script>
@endsection

