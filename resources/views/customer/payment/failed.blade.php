@extends('customer.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Payment Failed</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Payment was not successful</h2>
                        <p class="lead">Unfortunately, your payment could not be processed.</p>
                    </div>

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="payment-details">
                        <h5>Order Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Order Amount:</strong> PKR {{ number_format($order->total_amount ?? 0, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                @if($payment)
                                <p><strong>Transaction ID:</strong> {{ $payment->transaction_id }}</p>
                                <p><strong>Payment Status:</strong> {{ ucfirst($payment->payment_status) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center mt-4">
                        <form action="{{ route('payment.process', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="payment_method" value="{{ $payment->payment_method ?? 'jazzcash' }}">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Try Again
                            </button>
                        </form>
                        <a href="{{ route('checkout.index') }}" class="btn btn-secondary btn-lg ml-2">
                            Modify Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
