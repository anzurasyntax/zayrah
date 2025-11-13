@extends('customer.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Order Placed Successfully!</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Thank you for your order!</h2>
                        <p class="lead">Your order has been placed successfully.</p>
                    </div>

                    <div class="order-details">
                        <h5>Order Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                                <p><strong>Total Amount:</strong> PKR {{ number_format($order->total_amount ?? 0, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                                <p><strong>Payment Method:</strong> {{ $order->payment_method ?? 'Pending' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="shipping-details">
                        <h5>Shipping Address</h5>
                        <address>
                            {{ $order->shipping_first_name }} {{ $order->shipping_last_name }}<br>
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                            {{ $order->shipping_country }}<br>
                            <strong>Phone:</strong> {{ $order->shipping_phone }}<br>
{{--                            <strong>Email:</strong> {{ $order->shipping_email }}--}}
                        </address>
                    </div>

                    <hr>

                    <div class="order-items">
                        <h5>Order Items</h5>
                        @foreach($order->items as $item)
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <h6>{{ $item->product_name }}</h6>
                                <p class="text-muted">Quantity: {{ $item->quantity }}</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <p><strong>PKR {{ number_format($item->total_price ?? 0, 2) }}</strong></p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('payment.process', $order->id) }}" class="btn btn-primary btn-lg">
                            Proceed to Payment
                        </a>
                        <a href="/" class="btn btn-secondary btn-lg ml-2">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
