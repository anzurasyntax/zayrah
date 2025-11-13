@extends('customer.layouts.app')

@section('title', 'Deals of the Day')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-orange-500 to-red-600 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-white mb-4">🔥 Amazing Deals 🔥</h1>
            <p class="text-xl text-orange-100 mb-8">Don't miss out on these incredible limited-time offers!</p>
            <div class="text-white">
                <div class="inline-flex items-center bg-white bg-opacity-20 rounded-full px-6 py-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">Limited Time Only!</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        @if($todayDeals->count() > 0)
            <!-- Today's Active Deals -->
            <section class="mb-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-4xl font-bold text-gray-800">Today's Hot Deals</h2>
                    <div class="flex items-center text-red-600">
                        <svg class="w-6 h-6 mr-2 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                        </svg>
                        <span class="font-semibold">{{ $todayDeals->count() }} Active Deal{{ $todayDeals->count() > 1 ? 's' : '' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($todayDeals as $deal)
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition duration-300 border border-gray-100">
                            <!-- Deal Status Badge -->
                            <div class="relative">
                                @if($deal->isRunning())
                                    <div class="absolute top-4 left-4 z-10">
                                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold animate-pulse">
                                            🔴 LIVE NOW
                                        </span>
                                    </div>
                                @else
                                    <div class="absolute top-4 left-4 z-10">
                                        <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                            ⏰ STARTS {{ $deal->start_time->format('g:i A') }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Discount Badge -->
                                <div class="absolute top-4 right-4 z-10">
                                    <div class="bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg">
                                        <div class="text-center">
                                            <div class="text-xs font-bold">{{ $deal->discount_percentage }}%</div>
                                            <div class="text-xs">OFF</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product Image -->
                                <div class="h-64 bg-gray-200 overflow-hidden">
                                    <img src="{{ $deal->image_url }}"
                                         alt="{{ $deal->title }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </div>

                            <!-- Deal Content -->
                            <div class="p-6">
                                <!-- Deal Title -->
                                <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $deal->title }}</h3>

                                <!-- Product Info -->
                                <p class="text-sm text-gray-600 mb-3">{{ $deal->product->name }}</p>

                                <!-- Pricing -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-2xl font-bold text-green-600">PKR {{ number_format($deal->deal_price, 2) }}</span>
                                        <span class="text-lg text-gray-500 line-through">PKR {{ number_format($deal->original_price, 2) }}</span>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-green-600 font-semibold">Save PKR {{ number_format($deal->original_price - $deal->deal_price, 2) }}</p>
                                    </div>
                                </div>

                                <!-- Countdown Timer -->
                                @if($deal->isRunning())
                                    <div class="mb-4 p-3 bg-red-50 rounded-lg">
                                        <p class="text-sm text-red-600 font-semibold mb-2 text-center">⏰ Deal ends in:</p>
                                        <div class="countdown-timer grid grid-cols-4 gap-2 text-center"
                                             data-end-time="{{ $deal->deal_date->format('Y-m-d') }} {{ $deal->end_time->format('H:i:s') }}">
                                            <div class="bg-red-600 text-white rounded-lg p-2">
                                                <div class="hours text-lg font-bold">00</div>
                                                <div class="text-xs">Hours</div>
                                            </div>
                                            <div class="bg-red-600 text-white rounded-lg p-2">
                                                <div class="minutes text-lg font-bold">00</div>
                                                <div class="text-xs">Mins</div>
                                            </div>
                                            <div class="bg-red-600 text-white rounded-lg p-2">
                                                <div class="seconds text-lg font-bold">00</div>
                                                <div class="text-xs">Secs</div>
                                            </div>
                                            <div class="bg-red-600 text-white rounded-lg p-2">
                                                <div class="ms text-lg font-bold">00</div>
                                                <div class="text-xs">Ms</div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-4 p-3 bg-yellow-50 rounded-lg">
                                        <p class="text-sm text-yellow-600 font-semibold text-center">
                                            ⏳ Starts at {{ $deal->start_time->format('g:i A') }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Quantity Progress -->
                                @if($deal->max_quantity)
                                    <div class="mb-4">
                                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                                            <span>{{ $deal->sold_quantity }} sold</span>
                                            <span>{{ $deal->remaining_quantity }} left</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-orange-500 h-2 rounded-full transition-all duration-500"
                                                 style="width: {{ ($deal->sold_quantity / $deal->max_quantity) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Action Button -->
                                <div class="space-y-2">
                                    <a href="{{ route('deals.show', $deal) }}"
                                       class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-3 px-4 rounded-lg font-semibold text-center block hover:from-orange-600 hover:to-red-700 transition duration-300 transform hover:scale-105">
                                        View Deal Details
                                    </a>
                                    @if($deal->isRunning() && !$deal->isSoldOut())
                                        <button class="w-full bg-green-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                                            🛒 Add to Cart - PKR {{ number_format($deal->deal_price, 2) }}
                                        </button>
                                    @elseif($deal->isSoldOut())
                                        <button class="w-full bg-gray-400 text-white py-2 px-4 rounded-lg font-semibold cursor-not-allowed" disabled>
                                            😞 Sold Out
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($upcomingDeals->count() > 0)
            <!-- Upcoming Deals -->
            <section class="mb-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-4xl font-bold text-gray-800">Coming Soon</h2>
                    <div class="flex items-center text-blue-600">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">{{ $upcomingDeals->count() }} Upcoming Deal{{ $upcomingDeals->count() > 1 ? 's' : '' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($upcomingDeals as $deal)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 border border-gray-100">
                            <div class="relative">
                                <!-- Coming Soon Badge -->
                                <div class="absolute top-4 left-4 z-10">
                                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        📅 {{ $deal->deal_date->format('M j') }}
                                    </span>
                                </div>

                                <!-- Discount Badge -->
                                <div class="absolute top-4 right-4 z-10">
                                    <div class="bg-orange-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                        <span class="text-xs font-bold">{{ $deal->discount_percentage }}%</span>
                                    </div>
                                </div>

                                <div class="h-48 bg-gray-200 overflow-hidden">
                                    <img src="{{ $deal->image_url }}"
                                         alt="{{ $deal->title }}"
                                         class="w-full h-full object-cover opacity-75">
                                </div>
                            </div>

                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $deal->title }}</h3>
                                <p class="text-sm text-gray-600 mb-3">{{ $deal->product->name }}</p>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-lg font-bold text-green-600">${{ number_format($deal->deal_price, 2) }}</span>
                                        <span class="text-sm text-gray-500 line-through">${{ number_format($deal->original_price, 2) }}</span>
                                    </div>
                                    <div class="text-xs text-blue-600 font-semibold">
                                        {{ $deal->start_time->format('g:i A') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($featuredDeals->count() > 0)
            <!-- Featured Deals -->
            <section class="mb-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-4xl font-bold text-gray-800">Best Discounts</h2>
                    <div class="flex items-center text-purple-600">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="font-semibold">Top Deals</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredDeals as $deal)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 border border-gray-100">
                            <div class="relative">
                                <div class="absolute top-2 right-2 z-10">
                                    <div class="bg-purple-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                        <span class="text-xs font-bold">{{ $deal->discount_percentage }}%</span>
                                    </div>
                                </div>

                                <div class="h-40 bg-gray-200 overflow-hidden">
                                    <img src="{{ $deal->image_url }}"
                                         alt="{{ $deal->title }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </div>

                            <div class="p-4">
                                <h3 class="text-md font-bold text-gray-800 mb-1 line-clamp-1">{{ $deal->title }}</h3>
                                <p class="text-xs text-gray-600 mb-2 line-clamp-1">{{ $deal->product->name }}</p>

                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-lg font-bold text-green-600">${{ number_format($deal->deal_price, 2) }}</span>
                                    <span class="text-sm text-gray-500 line-through">${{ number_format($deal->original_price, 2) }}</span>
                                </div>

                                <a href="{{ route('deals.show', $deal) }}"
                                   class="w-full bg-purple-600 text-white py-2 px-3 rounded-lg text-sm font-semibold text-center block hover:bg-purple-700 transition duration-300">
                                    View Deal
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($todayDeals->count() == 0 && $upcomingDeals->count() == 0 && $featuredDeals->count() == 0)
            <!-- No Deals Available -->
            <div class="text-center py-16">
                <div class="w-32 h-32 mx-auto mb-8 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">No Deals Available</h3>
                <p class="text-gray-600 mb-8">Check back later for amazing deals and discounts!</p>
                <a href="{{ route('products.all') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                    Browse Products
                </a>
            </div>
        @endif
    </div>

    <!-- Countdown Timer JavaScript -->
    <script>
        function updateCountdown() {
            const timers = document.querySelectorAll('.countdown-timer');

            timers.forEach(timer => {
                const endTime = new Date(timer.dataset.endTime).getTime();
                const now = new Date().getTime();
                const distance = endTime - now;

                if (distance > 0) {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    const milliseconds = Math.floor((distance % 1000) / 10);

                    timer.querySelector('.hours').textContent = hours.toString().padStart(2, '0');
                    timer.querySelector('.minutes').textContent = minutes.toString().padStart(2, '0');
                    timer.querySelector('.seconds').textContent = seconds.toString().padStart(2, '0');
                    timer.querySelector('.ms').textContent = milliseconds.toString().padStart(2, '0');
                } else {
                    timer.innerHTML = '<div class="col-span-4 text-red-500 font-bold">EXPIRED</div>';
                }
            });
        }

        // Update countdown every 100ms for smooth animation
        setInterval(updateCountdown, 100);
        updateCountdown(); // Initial call
    </script>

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
    </style>
@endsection
