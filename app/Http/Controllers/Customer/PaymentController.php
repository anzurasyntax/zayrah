<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function processPayment(Request $request, Order $order): RedirectResponse
    {
        $validatedData = $request->validate([
            'payment_method' => 'required|in:cod,jazzcash,easypaisa,debit_card',
        ]);

        // Only allow COD payments for now
        if ($validatedData['payment_method'] !== 'cod') {
            return redirect()->back()
                ->withErrors(['payment_method' => 'This payment service is currently not available. Please use Cash on Delivery (COD).'])
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $transactionId = 'TXN-' . strtoupper(Str::random(10));

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validatedData['payment_method'],
                'payment_status' => 'pending',
                'amount' => $order->total_amount,
                'currency' => $order->currency,
                'transaction_id' => $transactionId
            ]);

            // Process COD payment
            $paymentResult = $this->processCODPayment($payment, $validatedData);

            if ($paymentResult['success']) {
                $payment->update([
                    'payment_status' => 'completed',
                    'gateway_transaction_id' => $paymentResult['gateway_transaction_id'] ?? null,
                    'gateway_reference' => $paymentResult['gateway_reference'] ?? null,
                    'gateway_response' => $paymentResult['gateway_response'] ?? null,
                    'paid_at' => now()
                ]);

                $order->update(['status' => 'processing']);

                DB::commit();

                return redirect()->route('payment.success', ['order' => $order->id])
                    ->with('success', 'Order placed successfully! Payment will be collected upon delivery.');
            } else {
                $payment->update([
                    'payment_status' => 'failed',
                    'gateway_response' => $paymentResult['gateway_response'] ?? null,
                    'notes' => $paymentResult['error_message'] ?? 'Payment failed',
                    'failed_at' => now()
                ]);

                DB::commit();

                return redirect()->route('payment.failed', ['order' => $order->id])
                    ->withErrors(['payment' => $paymentResult['error_message'] ?? 'Payment failed']);
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Payment processing failed: ' . $e->getMessage());

            return redirect()->route('payment.failed', ['order' => $order->id])
                ->withErrors(['payment' => 'Payment processing failed. Please try again.']);
        }
    }

    private function processCODPayment($payment, $data): array
    {
        // COD payment is always successful - payment will be collected on delivery
        return [
            'success' => true,
            'gateway_transaction_id' => 'COD-' . strtoupper(Str::random(10)),
            'gateway_reference' => 'COD-REF-' . strtoupper(Str::random(8)),
            'gateway_response' => [
                'status' => 'SUCCESS',
                'message' => 'Cash on Delivery order confirmed. Payment will be collected upon delivery.',
                'payment_method' => 'Cash on Delivery'
            ]
        ];
    }

    private function processJazzCashPayment($payment, $data): array
    {
        // This service is not available
        return [
            'success' => false,
            'error_message' => 'JazzCash service is currently not available. Please use Cash on Delivery (COD).',
            'gateway_response' => [
                'status' => 'SERVICE_UNAVAILABLE',
                'message' => 'This payment service is temporarily unavailable'
            ]
        ];
    }

    private function processEasyPaisaPayment($payment, $data): array
    {
        // This service is not available
        return [
            'success' => false,
            'error_message' => 'EasyPaisa service is currently not available. Please use Cash on Delivery (COD).',
            'gateway_response' => [
                'status' => 'SERVICE_UNAVAILABLE',
                'message' => 'This payment service is temporarily unavailable'
            ]
        ];
    }

    private function processDebitCardPayment($payment, $data): array
    {
        // This service is not available
        return [
            'success' => false,
            'error_message' => 'Debit card service is currently not available. Please use Cash on Delivery (COD).',
            'gateway_response' => [
                'status' => 'SERVICE_UNAVAILABLE',
                'message' => 'This payment service is temporarily unavailable'
            ]
        ];
    }

    public function success(Order $order): Factory|View
    {
        $payment = $order->payment()->latest()->first();
        return view('customer.payment.success', compact('order', 'payment'));
    }

    public function failed(Order $order): Factory|View
    {
        $payment = $order->payment()->latest()->first();
        return view('customer.payment.failed', compact('order', 'payment'));
    }
}
