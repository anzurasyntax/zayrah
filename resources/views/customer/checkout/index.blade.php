@extends('customer.layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-[#EDF6F5] to-white py-12">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h1 class="font-second text-4xl md:text-5xl font-bold text-[#222222] mb-4">
                    Checkout
                </h1>
                <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mb-6"></div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Please review your order and enter your details below
                </p>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                <h2 class="font-second text-xl font-bold text-[#222222] mb-6 flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Order Summary
                </h2>

                @if(isset($cartItems) && $cartItems->count() > 0)
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded-lg">
                                    <div>
                                        <h4 class="font-medium text-gray-800">{{ $item->product->name }}</h4>
                                        <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-[#222222]">PKR {{ number_format($item->total, 2) }}</span>
                            </div>
                        @endforeach

                        <div class="pt-4 border-t-2 border-[#222222]">
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-[#222222]">Total:</span>
                                <span class="text-2xl font-bold text-[#222222]">PKR {{ number_format($cartTotal ?? 0, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-center text-gray-500">Your cart is empty.</p>
                @endif
            </div>

            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Display Session Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                    <!-- Shipping Information -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="font-second text-xl font-bold text-[#222222] mb-4">
                            Shipping Information
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-600">First Name</label>
                                <input type="text" name="first_name" id="first_name" value="" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-600">Last Name</label>
                                <input type="text" name="last_name" id="last_name" value="" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div class="col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-600">Address</label>
                                <input type="text" name="address" id="address" value="" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-600">City</label>
                                <input type="text" name="city" id="city" value="" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-600">Phone Number</label>
                                <input type="tel" name="phone" id="phone" value="" placeholder="+92 300 1234567" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="font-second text-xl font-bold text-[#222222] mb-6 flex items-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Payment Method
                        </h2>

                        <div class="space-y-4">
                            <!-- Cash on Delivery -->
                            <div class="border-2 border-green-200 rounded-lg p-4 hover:border-green-400 transition-colors">
                                <div class="flex items-center">
                                    <input id="cod" name="payment_method" type="radio" value="cod" class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300" checked>
                                    <label for="cod" class="ml-3 flex items-center gap-3 cursor-pointer">
                                        <div class="bg-green-100 p-2 rounded-full">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 0h4a2 2 0 002-2v-7a2 2 0 00-2-2H9a2 2 0 00-2 2v3"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-800">Cash on Delivery (COD)</span>
                                            <p class="text-xs text-gray-500">Pay when your order is delivered</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- JazzCash -->
                            <div class="border-2 border-gray-200 rounded-lg p-4 opacity-50 cursor-not-allowed">
                                <div class="flex items-center">
                                    <input id="jazzcash" name="payment_method" type="radio" value="jazzcash" class="focus:ring-gray-400 h-4 w-4 text-gray-400 border-gray-300" disabled>
                                    <label for="jazzcash" class="ml-3 flex items-center gap-3 cursor-not-allowed">
                                        <div class="bg-gray-100 p-2 rounded-full">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-400">JazzCash</span>
                                            <p class="text-xs text-red-500">Service currently not available</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- EasyPaisa -->
                            <div class="border-2 border-gray-200 rounded-lg p-4 opacity-50 cursor-not-allowed">
                                <div class="flex items-center">
                                    <input id="easypaisa" name="payment_method" type="radio" value="easypaisa" class="focus:ring-gray-400 h-4 w-4 text-gray-400 border-gray-300" disabled>
                                    <label for="easypaisa" class="ml-3 flex items-center gap-3 cursor-not-allowed">
                                        <div class="bg-gray-100 p-2 rounded-full">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-400">EasyPaisa</span>
                                            <p class="text-xs text-red-500">Service currently not available</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Debit Card -->
                            <div class="border-2 border-gray-200 rounded-lg p-4 opacity-50 cursor-not-allowed">
                                <div class="flex items-center">
                                    <input id="debit_card" name="payment_method" type="radio" value="debit_card" class="focus:ring-gray-400 h-4 w-4 text-gray-400 border-gray-300" disabled>
                                    <label for="debit_card" class="ml-3 flex items-center gap-3 cursor-not-allowed">
                                        <div class="bg-gray-100 p-2 rounded-full">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-400">Debit Card</span>
                                            <p class="text-xs text-red-500">Service currently not available</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center pt-10">
                    <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-4 px-8 rounded-lg shadow-lg hover:from-green-600 hover:to-green-700 transition-transform transform hover:-translate-y-1">
                        Complete Purchase
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentMethods = document.querySelectorAll('[name="payment_method"]');

            // Only allow COD payment method
            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    if (this.value !== 'cod') {
                        // Reset to COD if other method is selected
                        document.getElementById('cod').checked = true;
                        alert('This payment service is currently not available. Please use Cash on Delivery (COD).');
                    }
                });
            });

            // Form validation
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const selectedPaymentMethod = document.querySelector('[name="payment_method"]:checked');

                    if (!selectedPaymentMethod) {
                        e.preventDefault();
                        alert('Please select a payment method.');
                        return;
                    }

                    // Only allow COD payments
                    if (selectedPaymentMethod.value !== 'cod') {
                        e.preventDefault();
                        alert('This payment service is currently not available. Please use Cash on Delivery (COD).');
                        document.getElementById('cod').checked = true;
                        return;
                    }
                });
            }
        });
    </script>
@endsection
