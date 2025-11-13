@extends('customer.layouts.app')

@section('content')
    <style>
        .cart-item-enter {
            animation: slideInUp 0.5s ease-out forwards;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .cart-glow {
            box-shadow: 0 0 20px rgba(34, 34, 34, 0.1);
        }
        
        .quantity-input {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .btn-remove {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-remove:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        
        .btn-checkout:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
        }
        
        .empty-cart {
            background: linear-gradient(135deg, #EDF6F5 0%, #ffffff 50%, #EDF6F5 100%);
        }
    </style>

    <div class="min-h-screen bg-gradient-to-br from-[#EDF6F5] to-white py-12">
        <div class="container mx-auto px-6">
            <!-- Page Header -->
            <div class="text-center mb-12">
                <h1 class="font-second text-4xl md:text-5xl font-bold text-[#222222] mb-4">
                    Shopping Cart
                </h1>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mb-6"></div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Review your selected items and proceed to checkout
                </p>
            </div>

            @if($cartItems->isEmpty())
                <!-- Empty Cart State -->
                <div class="empty-cart rounded-3xl shadow-xl p-12 text-center max-w-2xl mx-auto">
                    <div class="mb-8">
                        <svg class="w-24 h-24 mx-auto text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m.6 8l1.6 8H19M7 13v5a2 2 0 002 2h8a2 2 0 002-2v-5m-4 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                        <h3 class="font-second text-2xl font-bold text-[#222222] mb-4">Your Cart is Empty</h3>
                        <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet. Start shopping to fill it up!</p>
                    </div>
                    <a href="{{ route('products.all') }}" 
                       class="inline-flex items-center gap-3 bg-gradient-to-r from-[#222222] to-gray-700 text-white px-8 py-4 rounded-xl font-second font-semibold text-lg hover:from-gray-700 hover:to-[#222222] transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                        </svg>
                        <span>Continue Shopping</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
                    <!-- Cart Items -->
                    <div class="xl:col-span-3">
                        <div class="bg-white rounded-3xl shadow-xl p-8 cart-glow">
                            <h2 class="font-second text-2xl font-bold text-[#222222] mb-8 flex items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Cart Items ({{ $cartCount }})
                            </h2>
                            
                            <div class="space-y-6">
                                @foreach($cartItems as $index => $cartItem)
                                    <div class="cart-item-enter bg-gradient-to-r from-gray-50 to-white rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden" 
                                         data-cart-id="{{ $cartItem->id }}" 
                                         style="animation-delay: {{ $index * 0.1 }}s">
                                        <div class="flex flex-col lg:flex-row">
                                            <!-- Product Image -->
                                            <div class="lg:w-48 h-48 lg:h-auto relative overflow-hidden">
                                                <img src="{{ asset('storage/' . $cartItem->product->image) }}" 
                                                     alt="{{ $cartItem->product->name }}" 
                                                     class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                                                <!-- Category Badge -->
                                                <div class="absolute top-4 left-4">
                                                    <span class="bg-[#222222] text-white px-3 py-1 rounded-full text-xs font-medium">
                                                        {{ $cartItem->product->category->name ?? 'Product' }}
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <!-- Product Details -->
                                            <div class="flex-1 p-6">
                                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between h-full">
                                                    <div class="flex-1 mb-4 lg:mb-0">
                                                        <h3 class="font-second text-xl font-bold text-[#222222] mb-2">
                                                            {{ $cartItem->product->name }}
                                                        </h3>
                                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                                            {{ Str::limit($cartItem->product->description, 100) }}
                                                        </p>
                                                        <div class="flex items-center gap-4">
                                                            <span class="text-2xl font-bold text-[#222222]">
                                                                PKR {{ number_format($cartItem->price, 2) }}
                                                            </span>
                                                            <span class="text-sm text-gray-500">
                                                                per item
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Quantity Controls -->
                                                    <div class="flex flex-col lg:items-end gap-4">
                                                        <div class="flex items-center gap-3">
                                                            <label class="text-sm font-medium text-gray-700">Quantity:</label>
                                                            <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                                                                <button onclick="decreaseQuantity({{ $cartItem->id }})" 
                                                                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                                    </svg>
                                                                </button>
                                                                <input type="number" 
                                                                       value="{{ $cartItem->quantity }}" 
                                                                       min="1" 
                                                                       max="{{ $cartItem->product->stock }}"
                                                                       class="quantity-input w-16 py-2 text-center border-0 focus:ring-0 font-semibold text-[#222222]" 
                                                                       id="quantity-{{ $cartItem->id }}"
                                                                       onchange="updateCart('{{ route('cart.update', $cartItem) }}', this.value)">
                                                                <button onclick="increaseQuantity({{ $cartItem->id }})" 
                                                                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="flex items-center gap-3">
                                                            <div class="text-right">
                                                                <div class="text-sm text-gray-500">Subtotal:</div>
                                                                <div class="text-xl font-bold text-[#222222]" id="item-total-{{ $cartItem->id }}">
                                                                    PKR {{ number_format($cartItem->total, 2) }}
                                                                </div>
                                                            </div>
                                                            <button onclick="removeFromCart('{{ route('cart.remove', $cartItem) }}')" 
                                                                    class="btn-remove text-white px-4 py-2 rounded-xl font-semibold shadow-lg flex items-center gap-2">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                                Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Clear Cart Button -->
                            <div class="mt-8 pt-8 border-t border-gray-200">
                                <button onclick="clearCart()" 
                                        class="text-red-600 hover:text-red-800 font-semibold flex items-center gap-2 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Clear All Items
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="xl:col-span-1">
                        <div class="bg-white rounded-3xl shadow-xl p-8 cart-glow sticky top-8">
                            <h3 class="font-second text-2xl font-bold text-[#222222] mb-8 flex items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Order Summary
                            </h3>
                            
                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Items:</span>
                                    <span class="font-semibold text-[#222222]" id="cart-summary-count">{{ $cartCount }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-semibold text-[#222222]" id="cart-summary-subtotal">PKR {{ number_format($cartTotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Shipping:</span>
                                    <span class="font-semibold text-green-600">Free</span>
                                </div>
                                <div class="flex justify-between items-center py-4 border-t-2 border-[#222222]">
                                    <span class="text-xl font-bold text-[#222222]">Total:</span>
                                    <span class="text-2xl font-bold text-[#222222]" id="cart-summary-total">PKR {{ number_format($cartTotal, 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <a href="{{ route('checkout.index') }}" class="btn-checkout w-full text-white py-4 rounded-xl font-second font-bold text-lg shadow-lg flex items-center justify-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    Proceed to Checkout
                                </a>
                                
                                <a href="{{ route('products.all') }}" 
                                   class="w-full bg-gray-100 text-[#222222] py-3 rounded-xl font-semibold text-center hover:bg-gray-200 transition-colors duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                                    </svg>
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function updateCart(url, quantity) {
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({quantity: quantity})
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showNotification(data.error, 'error');
                    return;
                }
                
                // Update cart count
                updateCartCount();
                
                // Update totals
                document.getElementById('cart-summary-total').textContent = 'PKR ' + data.cart_total;
                document.getElementById('cart-summary-subtotal').textContent = 'PKR ' + data.cart_total;
                document.getElementById('cart-summary-count').textContent = data.cart_count;
                
                // Update item total if element exists
                const itemTotalElement = document.querySelector(`[id^="item-total-"]`);
                if (itemTotalElement) {
                    const cartId = itemTotalElement.id.split('-')[2];
                    const newTotal = (parseFloat(data.cart_total.replace(/,/g, '')) / data.cart_count * quantity).toFixed(2);
                    itemTotalElement.textContent = 'PKR ' + newTotal;
                }
                
                showNotification('Cart updated successfully!', 'success');
            })
            .catch(error => {
                console.error('Error updating cart:', error);
                showNotification('Error updating cart', 'error');
            });
        }

        function removeFromCart(url) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) return;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showNotification(data.error, 'error');
                    return;
                }
                
                showNotification('Item removed from cart!', 'success');
                location.reload();
            })
            .catch(error => {
                console.error('Error removing item from cart:', error);
                showNotification('Error removing item', 'error');
            });
        }
        
        function clearCart() {
            if (!confirm('Are you sure you want to clear all items from your cart?')) return;
            
            fetch('{{ route('cart.clear') }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showNotification(data.error, 'error');
                    return;
                }
                
                showNotification('Cart cleared successfully!', 'success');
                location.reload();
            })
            .catch(error => {
                console.error('Error clearing cart:', error);
                showNotification('Error clearing cart', 'error');
            });
        }
        
        function increaseQuantity(cartId) {
            const input = document.getElementById(`quantity-${cartId}`);
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.max);
            
            if (currentValue < maxValue) {
                input.value = currentValue + 1;
                input.dispatchEvent(new Event('change'));
            } else {
                showNotification('Maximum available quantity reached', 'warning');
            }
        }
        
        function decreaseQuantity(cartId) {
            const input = document.getElementById(`quantity-${cartId}`);
            const currentValue = parseInt(input.value);
            
            if (currentValue > 1) {
                input.value = currentValue - 1;
                input.dispatchEvent(new Event('change'));
            }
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
                }, 300);
            }, 3000);
        }
        
        // Line clamp utility
        document.addEventListener('DOMContentLoaded', function() {
            const style = document.createElement('style');
            style.textContent = `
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

