@extends('customer.layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-[#EDF6F5] to-white py-12">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <!-- Success Header -->
                <div class="text-center mb-8">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h1 class="font-second text-4xl font-bold text-[#222222] mb-2">Order Completed!</h1>
                    <p class="text-gray-600 text-lg">Thank you for your purchase. Your order has been successfully processed.</p>
                </div>

                <!-- Order Receipt -->
                <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="font-second text-2xl font-bold text-[#222222] mb-2">Order Receipt</h2>
                                <p class="text-gray-600">Order placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                    {{ ucfirst($payment->payment_status) }}
                                </div>
                                <p class="text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <h3 class="font-semibold text-[#222222] mb-3">Order Information</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Order Number:</span>
                                    <span class="font-mono font-semibold text-[#222222]">{{ $order->order_number }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Transaction ID:</span>
                                    <span class="font-mono text-gray-800">{{ $payment->transaction_id }}</span>
                                </div>
                                @if($payment->gateway_transaction_id)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Gateway ID:</span>
                                    <span class="font-mono text-gray-800">{{ $payment->gateway_transaction_id }}</span>
                                </div>
                                @endif
                                @if($payment->payment_method === 'cod')
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Payment Method:</span>
                                    <span class="font-mono text-gray-800">Cash on Delivery</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Payment Status:</span>
                                    <span class="font-mono text-gray-800">Pending (Pay on Delivery)</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h3 class="font-semibold text-[#222222] mb-3">Shipping Address</h3>
                            <div class="text-sm text-gray-600">
                                <p class="font-semibold text-gray-800">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                                <p>{{ $order->shipping_address }}</p>
                                <p>{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
                                <p>{{ $order->shipping_country }}</p>
                                @if($order->shipping_phone !== 'N/A')
                                <p class="mt-2">Phone: {{ $order->shipping_phone }}</p>
                                @endif
{{--                                <p>Email: {{ $order->shipping_email }}</p>--}}
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-semibold text-[#222222] mb-4">Order Items</h3>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex items-center space-x-4">
                                    @if($item->product_image)
                                    <img src="{{ asset('storage/' . $item->product_image) }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-cover rounded-lg">
                                    @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    @endif
                                    <div>
                                        <h4 class="font-medium text-gray-800">{{ $item->product_name }}</h4>
                                        <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }} × PKR {{ number_format($item->unit_price ?? 0, 2) }}</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-[#222222]">PKR {{ number_format($item->total_price ?? 0, 2) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Order Total -->
                        <div class="border-t-2 border-[#222222] pt-4 mt-6">
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-[#222222]">Total Amount:</span>
                                <span class="text-2xl font-bold text-[#222222]">PKR {{ number_format($payment->amount, 2) }}</span>
                            </div>
                            @if($payment->payment_method === 'cod')
                            <div class="mt-2 text-sm text-gray-600 text-center">
                                <p>💳 Payment will be collected upon delivery</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center space-y-4">
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button onclick="window.print()" class="bg-[#222222] text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Print Receipt
                        </button>
                        <a href="{{ route('products.all') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-green-600 hover:to-green-700 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Continue Shopping
                        </a>
                    </div>

                    <p class="text-sm text-gray-500 mt-4">
                        Need help? Contact our support team at <a href="mailto:zayrah017@gmail.com" class="text-[#222222] hover:underline">zayrah017@gmail.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style media="print">
        body * {
            visibility: hidden;
        }
        .print-area, .print-area * {
            visibility: visible;
        }
        .print-area {
            position: absolute;
            left: 0;
            top: 0;
        }
        .no-print {
            display: none !important;
        }
    </style>
@endsection
