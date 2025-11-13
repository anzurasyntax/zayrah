@extends('customer.layouts.app')

@section('content')
    <style>
        .deal-image-glow {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }
        .btn-add-cart {
            background: linear-gradient(135deg, #222222 0%, #4a5568 100%);
            transition: all 0.3s ease;
        }
        .btn-add-cart:hover {
            background: linear-gradient(135deg, #4a5568 0%, #222222 100%);
            transform: translateY(-2px);
        }
        .deal-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .expired-badge {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
    </style>

    <section class="min-h-screen bg-gradient-to-br from-[#EDF6F5] to-white py-16">
        <div class="container mx-auto px-6">
            <!-- Breadcrumb -->
            <nav class="mb-8 text-sm">
                <a href="{{ url('/') }}" class="text-gray-500 hover:text-[#222222]">Home</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('deals.all') }}" class="text-gray-500 hover:text-[#222222]">Deals</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-[#222222] font-semibold">{{ Str::limit($deal->product->name, 30) }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Deal Image -->
                <div class="relative">
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden deal-image-glow">
                        <img src="{{ asset('storage/' . $deal->product->image) }}"
                             alt="{{ $deal->product->name }}"
                             class="w-full h-96 lg:h-[500px] object-cover hover:scale-105 transition-transform duration-500">

                        <!-- Deal Status -->
                        <div class="absolute top-6 right-6">
                            @if($deal->isRunning())
                                <span class="deal-badge text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                Running Now
                            </span>
                            @elseif($deal->deal_date->isFuture())
                                <span class="bg-yellow-500 px-4 py-2 rounded-full text-white text-sm font-bold shadow-lg">
                                Upcoming
                            </span>
                            @else
                                <span class="expired-badge text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                Expired
                            </span>
                            @endif
                        </div>

                        <!-- Category -->
                        <div class="absolute top-6 left-6">
                        <span class="bg-[#222222]/90 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                            {{ $deal->product->category->name ?? 'Premium' }}
                        </span>
                        </div>
                    </div>
                </div>

                <!-- Deal Details -->
                <div class="space-y-8">
                    <!-- Header -->
                    <div>
                        <h1 class="font-second text-4xl lg:text-5xl font-bold text-[#222222] mb-4">
                            {{ $deal->product->name }}
                        </h1>
                        <div class="flex items-center gap-4 mb-6">
                        <span class="text-4xl font-bold text-[#222222]">
                            PKR {{ number_format($deal->product->price, 2) }}
                        </span>
                            <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $deal->deal_date->toFormattedDateString() }}
                        </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-semibold text-xl text-[#222222] mb-4">Description</h3>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            {{ $deal->product->description }}
                        </p>
                    </div>

                    <!-- Vendor -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-semibold text-xl text-[#222222] mb-4">Vendor</h3>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[#222222] rounded-full flex items-center justify-center">
                            <span class="text-white font-bold">
                                {{ substr($deal->product->vendor->name ?? 'S', 0, 1) }}
                            </span>
                            </div>
                            <div>
                                <p class="font-semibold text-[#222222]">
                                    {{ $deal->product->vendor->name ?? 'Store' }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $deal->product->vendor->company_name ?? 'Premium Seller' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Add to Cart -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <button onclick="addToCart({{ $deal->product->id }}, 1)"
                                class="btn-add-cart w-full text-white py-4 rounded-2xl font-bold text-lg shadow-lg {{ !$deal->isRunning() ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ !$deal->isRunning() ? 'disabled' : '' }}>
                            @if($deal->isRunning())
                                Add to Cart
                            @elseif($deal->deal_date->isFuture())
                                Not Started Yet
                            @else
                                Expired
                            @endif
                        </button>
                    </div>
                </div>
            </div>

            <!-- Related Deals -->
            @if($relatedDeals->count() > 0)
                <div class="mt-20">
                    <div class="text-center mb-12">
                        <h2 class="font-second text-3xl md:text-4xl font-bold text-[#222222] mb-4">
                            Related Deals
                        </h2>
                        <p class="text-gray-600">You might also like these deals</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        @foreach($relatedDeals as $related)
                            <a href="{{ route('deals.show', $related->id) }}"
                               class="block group bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden">
                                <img src="{{ asset('storage/' . $related->product->image) }}"
                                     alt="{{ $related->product->name }}"
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="p-6">
                                    <h3 class="font-second text-xl font-semibold mb-2">
                                        {{ $related->product->name }}
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-4">
                                        {{ Str::limit($related->product->description, 60) }}
                                    </p>
                                    <div class="text-2xl font-bold text-[#222222] mb-4">
                                        PKR {{ number_format($related->product->price, 2) }}
                                    </div>
                                    <button class="w-full bg-gradient-to-r from-[#222222] to-gray-700 text-white py-3 rounded-xl font-semibold">
                                        View Deal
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
    </script>
@endsection
