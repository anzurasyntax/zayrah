@extends('customer.layouts.app')

@section('content')
    <!-- Hero Slider Section -->
    <div class="hero-slider relative h-screen md:h-screen sm:h-[70vh] overflow-hidden">
    @if($heroSliders->count() > 0)
            @foreach($heroSliders as $index => $slider)
                <div class="hero-slide {{ $index === 0 ? 'active' : '' }} absolute inset-0 bg-cover bg-center flex items-center justify-center transition-opacity duration-1000" style="background-image: url('{{ asset('storage/' . $slider->image) }}');">
                    <div class="absolute inset-0 bg-opacity-40"></div>
                    <div class="relative z-10 text-center px-6 max-w-4xl animate-fade-in-up space-y-8">
                        <h1 class="text-white text-4xl md:text-6xl font-extrabold leading-tight drop-shadow-md">
                            {{ $slider->title }}
                        </h1>
                        @if($slider->subtitle)
                            <h2 class="text-white text-2xl md:text-3xl font-semibold drop-shadow-md">
                                {{ $slider->subtitle }}
                            </h2>
                        @endif
                        @if($slider->description)
                            <p class="text-white text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                                {{ $slider->description }}
                            </p>
                        @endif
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            @if($slider->button_text && $slider->button_link)
                                <a href="{{ $slider->button_link }}" class="bg-white text-[#222222] font-bold text-lg px-8 py-4 rounded-md border-2 border-transparent transition-all duration-300 hover:bg-[#222222] hover:text-white hover:border-white shadow-md">
                                    {{ $slider->button_text }}
                                </a>
                            @endif
                            @if($slider->button_text_2 && $slider->button_link_2)
                                <a href="{{ $slider->button_link_2 }}" class="bg-transparent text-white font-bold text-lg px-8 py-4 rounded-md border-2 border-white transition-all duration-300 hover:bg-white hover:text-[#222222] shadow-md">
                                    {{ $slider->button_text_2 }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Slider Navigation -->
            @if($heroSliders->count() > 1)
                <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
                    @foreach($heroSliders as $index => $slider)
                        <button class="slider-dot w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white bg-opacity-50' }} transition-all duration-300" data-slide="{{ $index }}"></button>
                    @endforeach
                </div>

                <!-- Slider Arrows -->
                <button class="slider-prev absolute left-4 top-1/2 transform -translate-y-1/2 text-white text-3xl hover:text-gray-300 transition-colors z-20">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-next absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-3xl hover:text-gray-300 transition-colors z-20">
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        @else
            <!-- Default hero content if no sliders -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#222222] to-gray-700 flex items-center justify-center">
                <div class="text-center px-6 max-w-4xl space-y-8">
                    <h1 class="text-white text-4xl md:text-6xl font-extrabold leading-tight">
                        Welcome to Zayrah
                    </h1>
                    <p class="text-white text-lg md:text-xl">
                        Your trusted e-commerce platform
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('products.all') }}" class="bg-white text-[#222222] font-bold text-lg px-8 py-4 rounded-md">
                            SHOP NOW
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>


    <!-- Featured Products Section -->
    <section class="py-20 bg-gradient-to-b from-white via-gray-50 to-white relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Heading -->
            <div class="text-center mb-16">
                <h2 class="font-second text-4xl font-extrabold text-[#222222] tracking-tight">
                    Featured Products
                </h2>
                <div class="w-28 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mt-4 rounded-full"></div>
                <p class="mt-4 text-gray-600 text-lg">Discover our latest & most popular items</p>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($randomProducts as $product)
                    <div class="transform rounded-2xl hover:-translate-y-2 hover:shadow-2xl transition-all duration-500 ease-in-out">
                        @include('customer.partials.product_card', ['product' => $product])
                    </div>
                @endforeach
            </div>

            <!-- Button -->
            <div class="text-center mt-14">
                <a href="{{ route('products.all') }}"
                   class="relative inline-block px-10 py-3 font-semibold text-white bg-[#222222] rounded-lg overflow-hidden group">
                    <span class="absolute inset-0 bg-gradient-to-r from-[#222222] to-gray-700 transition-all duration-300 transform translate-x-full group-hover:translate-x-0"></span>
                    <span class="relative">View All Products</span>
                </a>
            </div>
        </div>

        <!-- Decorative Background Shapes -->
        <div class="absolute top-0 left-0 w-40 h-40 bg-gray-200 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-56 h-56 bg-gray-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    </section>


    <!-- Why Choose Us Section -->
    <section class="py-20 bg-gradient-to-r from-gray-50 to-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2 hover:scale-105">
                    <div class="text-5xl text-red-500 mb-4 transition duration-500 transform group-hover:scale-110">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Fast Shipping</h4>
                    <p class="text-gray-500">On all orders</p>
                </div>
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2 hover:scale-105">
                    <div class="text-5xl text-blue-500 mb-4 transition duration-500 transform group-hover:scale-110">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">24/7 Support</h4>
                    <p class="text-gray-500">Contact us anytime</p>
                </div>
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2 hover:scale-105">
                    <div class="text-5xl text-green-500 mb-4 transition duration-500 transform group-hover:scale-110">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Easy Returns</h4>
                    <p class="text-gray-500">30-day return policy</p>
                </div>
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2 hover:scale-105">
                    <div class="text-5xl text-yellow-500 mb-4 transition duration-500 transform group-hover:scale-110">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Secure Payments</h4>
                    <p class="text-gray-500">100% secure checkout</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Featured Categories Section -->
    <section class="py-20 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-fadeIn">
                <h2 class="font-second text-4xl md:text-5xl font-bold text-[#222222] relative inline-block">
                    Featured Categories
                    <span class="absolute left-0 bottom-0 w-full h-1 bg-gradient-to-r from-[#222222] to-gray-400 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-700 ease-out"></span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mt-4 rounded-full animate-pulse"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredCategories as $i => $category)
                    <a href="{{ route('categories.show', $category->id) }}"
                       class="block group animate-fadeUp"
                       style="animation-delay: {{ $i * 0.15 }}s">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg
                                hover:shadow-2xl transform hover:-translate-y-2 hover:rotate-1
                                transition-all duration-500 ease-out">
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-full h-64 object-cover transform
                                    group-hover:scale-110 group-hover:rotate-1
                                    transition-transform duration-700 ease-in-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent
                                    opacity-70 group-hover:opacity-100
                                    transition-opacity duration-500 ease-in-out"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <h3 class="text-white text-2xl font-bold drop-shadow-lg tracking-wide
                                       opacity-0 group-hover:opacity-100
                                       transform translate-y-6 group-hover:translate-y-0 group-hover:scale-110
                                       transition-all duration-700 ease-out">
                                    {{ $category->name }}
                                </h3>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="{{ route('categories.all') }}"
                   class="relative inline-block bg-[#222222] text-white px-8 py-3 rounded-lg font-semibold
                      hover:bg-gray-900 hover:shadow-xl hover:scale-110
                      transition-all duration-300 ease-in-out
                      after:content-[''] after:absolute after:inset-0 after:rounded-lg
                      after:ring-2 after:ring-white/30 after:scale-105 after:opacity-0 hover:after:opacity-100">
                    View All Categories
                </a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-gray-800 text-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div>
                    <h3 class="text-4xl font-bold">{{ number_format($stats['customers']) }}+</h3>
                    <p class="text-gray-400">Happy Customers</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">{{ number_format($stats['products_sold']) }}+</h3>
                    <p class="text-gray-400">Products Sold</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">{{ $stats['years_experience'] }}+</h3>
                    <p class="text-gray-400">Years of Experience</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">{{ $stats['vendors'] }}+</h3>
                    <p class="text-gray-400">Trusted Vendors</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Deal of the Day -->
    <section class="py-20 bg-gradient-to-br from-white via-gray-50 to-gray-100">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-second text-4xl md:text-5xl font-bold text-gray-900 relative inline-block">
                    Deals of the Day
                    <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-orange-500 to-red-500 rounded-full"></span>
                </h2>
                <p class="text-gray-600 mt-6 text-lg">Grab your favorite items before the deal ends ⏳</p>
            </div>

            @if($dealsOfTheDay->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach($dealsOfTheDay as $deal)
                        <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-200 overflow-hidden transform hover:-translate-y-2">
                            <!-- Image + Badges -->
                            <div class="relative">
                                <!-- Status Badge -->
                                @if($deal->isRunning())
                                    <div class="absolute top-4 left-4 z-10 animate-bounce">
                                    <span class="bg-green-500 text-white px-4 py-1 rounded-full text-sm font-bold shadow">
                                        🔴 LIVE NOW
                                    </span>
                                    </div>
                                @else
                                    <div class="absolute top-4 left-4 z-10">
                                    <span class="bg-yellow-500 text-white px-4 py-1 rounded-full text-sm font-bold shadow">
                                        ⏰ STARTS {{ $deal->start_time->format('g:i A') }}
                                    </span>
                                    </div>
                                @endif

                                <!-- Discount Badge -->
                                <div class="absolute top-4 right-4 z-10">
                                    <div class="bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <div class="text-center">
                                            <div class="text-xs font-bold">{{ $deal->discount_percentage }}%</div>
                                            <div class="text-xs">OFF</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Image -->
                                <div class="h-56 bg-gray-200 overflow-hidden relative">
                                    <img src="{{ $deal->image_url }}" alt="{{ $deal->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors">{{ $deal->title }}</h3>
                                <p class="text-sm text-gray-600 mb-4">{{ $deal->product->name }}</p>

                                <!-- Price -->
                                <div class="flex items-center justify-between mb-5">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-2xl font-bold text-green-600">PKR {{ number_format($deal->deal_price, 2) }}</span>
                                        <span class="text-lg text-gray-400 line-through">PKR {{ number_format($deal->original_price, 2) }}</span>
                                    </div>
                                </div>

                                <!-- Button -->
                                <a href="{{ route('deals.show', $deal) }}" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-3 px-4 rounded-lg font-semibold text-center block hover:from-orange-600 hover:to-red-700 transition-all duration-500 shadow-md hover:shadow-lg transform hover:scale-105">
                                    View Deal
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- View All Deals -->
                <div class="text-center mt-14">
                    <a href="{{ route('deals.all') }}" class="inline-block bg-gray-900 text-white px-10 py-4 rounded-full font-semibold text-lg hover:bg-gray-700 transition-all duration-500 transform hover:scale-105 shadow-lg">
                        View All Deals
                    </a>
                </div>
            @else
                <p class="text-center text-gray-500">No special deals today. Check back tomorrow!</p>
            @endif
        </div>
    </section>


    <!-- New Arrivals Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-second text-4xl font-bold text-[#222222]">New Arrivals</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($newArrivals as $product)
                    @include('customer.partials.product_card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Vendors Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <!-- Section Heading -->
            <div class="text-center mb-16">
                <h2 class="font-second text-4xl font-bold text-[#222222]">Featured Vendors</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mt-4"></div>
            </div>

            <!-- Vendors Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredVendors as $vendor)
                    <a href="{{ route('vendors.show', $vendor->id) }}" class="block group">
                        <div class="relative overflow-hidden rounded-2xl shadow-md
                                hover:shadow-2xl transform hover:-translate-y-2
                                transition-all duration-500 ease-out">

                            <!-- Vendor Image -->
                            <img src="{{ asset('storage/' . $vendor->image) }}"
                                 alt="{{ $vendor->company_name }}"
                                 class="w-full h-48 object-cover transform
                                    group-hover:scale-110 group-hover:rotate-1
                                    transition-transform duration-700 ease-in-out">

                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent
                                    opacity-70 group-hover:opacity-100
                                    transition-opacity duration-500 ease-in-out"></div>

                            <!-- Vendor Name -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <h3 class="text-white text-xl font-bold drop-shadow-lg
                                       opacity-0 group-hover:opacity-100
                                       transform translate-y-6 group-hover:translate-y-0 group-hover:scale-105
                                       transition-all duration-700 ease-out">
                                    {{ $vendor->company_name }}
                                </h3>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="{{ route('vendors.all') }}"
                   class="bg-[#222222] text-white px-8 py-3 rounded-lg font-semibold
                      hover:bg-gray-800 hover:shadow-xl hover:scale-105
                      transition-all duration-300 ease-in-out">
                    View All Vendors
                </a>
            </div>
        </div>
    </section>


    <!-- Testimonials Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-second text-4xl font-bold text-[#222222]">What Our Customers Say</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <p class="text-gray-600 mb-6">"Amazing products and fantastic service! I love shopping here and always find what I need."</p>
                    <div class="flex items-center">
                        <img src="https://i.pravatar.cc/150?u=a042581f4e29026704d" alt="Customer" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="font-semibold">Alice Johnson</p>
                            <p class="text-gray-500">Happy Customer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <p class="text-gray-600 mb-6">"Fast shipping and great quality products. Highly recommended!"</p>
                    <div class="flex items-center">
                        <img src="https://i.pravatar.cc/150?u=a042581f4e29026705d" alt="Customer" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="font-semibold">Bob Williams</p>
                            <p class="text-gray-500">Loyal Customer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <p class="text-gray-600 mb-6">"A wonderful selection of products and very helpful customer support. Will shop again!"</p>
                    <div class="flex items-center">
                        <img src="https://i.pravatar.cc/150?u=a042581f4e29026706d" alt="Customer" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="font-semibold">Charlie Brown</p>
                            <p class="text-gray-500">New Customer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Subscription -->
    <section class="py-20 bg-[#222222] text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-gray-400 mb-8">Get updates on new products, special offers, and more!</p>
            <form action="#" method="POST" class="max-w-md mx-auto">
                <div class="flex">
                    <input type="email" name="email" placeholder="Your email address" class="w-full px-4 py-3 rounded-l-lg text-gray-800" required>
                    <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-r-lg font-semibold hover:bg-red-600 transition-colors">Subscribe</button>
                </div>
            </form>
        </div>
    </section>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
        }

        .hero-slide {
            opacity: 0;
            transition: opacity 1000ms ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .slider-dot.active {
            background-color: white !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.querySelector('.slider-prev');
            const nextBtn = document.querySelector('.slider-next');
            let currentSlide = 0;
            let slideInterval;

            if (slides.length <= 1) return; // No need for slider if only one slide

            function showSlide(index) {
                // Hide all slides
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                // Show current slide
                if (slides[index]) {
                    slides[index].classList.add('active');
                }
                if (dots[index]) {
                    dots[index].classList.add('active');
                }
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function prevSlide() {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(currentSlide);
            }

            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }

            function stopAutoSlide() {
                clearInterval(slideInterval);
            }

            // Event listeners
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    stopAutoSlide();
                    nextSlide();
                    startAutoSlide();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    stopAutoSlide();
                    prevSlide();
                    startAutoSlide();
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    stopAutoSlide();
                    currentSlide = index;
                    showSlide(currentSlide);
                    startAutoSlide();
                });
            });

            // Start auto sliding
            startAutoSlide();

            // Pause on hover
            const heroSlider = document.querySelector('.hero-slider');
            if (heroSlider) {
                heroSlider.addEventListener('mouseenter', stopAutoSlide);
                heroSlider.addEventListener('mouseleave', startAutoSlide);
            }
        });
    </script>
@endsection
