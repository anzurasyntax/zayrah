<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function index(): Factory|View
    {
        $cartItems = $this->getCartItems();
        $cartTotal = $cartItems->sum('total');

        $customer = auth('customer')->user();
        return view('customer.checkout.index', compact('cartItems', 'cartTotal', 'customer'));
    }

    public function process(Request $request): RedirectResponse
    {
        // Base validation rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'payment_method' => 'required|string|in:cod,jazzcash,easypaisa,debit_card',
        ];
        $validatedData = $request->validate($rules);
        $paymentMethod = $validatedData['payment_method'];

        // Check if payment method is COD
        if ($paymentMethod === 'cod') {

        } else {
            // For other payment methods, show service not available message
            return redirect()->back()
                ->withErrors(['payment_method' => 'This payment service is currently not available. Please use Cash on Delivery (COD).'])
                ->withInput();
        }
        $cartItems = $this->getCartItems();
        $cartTotal = $cartItems->sum('total');

        // Check for empty cart
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Random order number
        $orderNumber = substr('ORD-' . strtoupper(uniqid()), 0, 20);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => auth('customer')->id() ?? '1', // allow null for guests
                'status' => 'pending',
                'subtotal' => $cartTotal,
                'total_amount' => $cartTotal,
                'currency' => 'PKR',
                'shipping_first_name' => $validatedData['first_name'],
                'shipping_last_name' => $validatedData['last_name'],
                'shipping_email' => auth('customer')->check() ? auth('customer')->user()->email : 'guest@example.com',
                'shipping_phone' => $validatedData['phone'],
                'shipping_address' => $validatedData['address'],
                'shipping_city' => $validatedData['city'],
                'shipping_state' => 'N/A',
                'shipping_postal_code' => 'N/A',
                'shipping_country' => 'Pakistan',
                'billing_same_as_shipping' => true,
                'notes' => 'Payment Method: ' . strtoupper($validatedData['payment_method'])
            ]);


            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku ?? 'SKU-' . $cartItem->product_id,
                    'product_description' => $cartItem->product->description,
                    'product_image' => $cartItem->product->image,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->price,
                    'total_price' => $cartItem->total
                ]);
            }

            // Clear the cart
            Cart::where('customer_id', auth('customer')->id())->delete();

            DB::commit();

            // Process payment directly for COD
            $paymentDetails = $this->getPaymentDetails($validatedData);
            $paymentRequest = new Request(array_merge(
                ['payment_method' => $validatedData['payment_method']],
                $paymentDetails
            ));

            $paymentController = new \App\Http\Controllers\Customer\PaymentController();
            return $paymentController->processPayment($paymentRequest, $order);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout process failed: ' . $e->getMessage());

            return redirect()->route('checkout.index')->withErrors(['checkout' => 'Checkout failed, please try again.']);
        }
    }

    public function success(Order $order): Factory|View
    {
        return view('customer.checkout.success', compact('order'));
    }

    private function getCartItems()
    {
        $customerId = auth('customer')->id();

        return Cart::where('customer_id', $customerId)->with('product')->get()->map(function ($cartItem) {
            $cartItem->total = $cartItem->quantity * $cartItem->price;
            return $cartItem;
        });
    }

    private function getPaymentDetails($validatedData): array
    {
        $paymentDetails = [];

        // For COD, no additional payment details needed
        if ($validatedData['payment_method'] === 'cod') {
            $paymentDetails['payment_note'] = 'Cash on Delivery - Payment will be collected upon delivery';
        }

        return $paymentDetails;
    }
}
