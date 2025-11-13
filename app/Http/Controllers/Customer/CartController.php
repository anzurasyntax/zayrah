<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index(): View
    {
        $cartItems = $this->getCartItems();
        $cartTotal = $cartItems->sum('total');
        $cartCount = $cartItems->sum('quantity');

        return view('customer.cart', compact('cartItems', 'cartTotal', 'cartCount'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if product is approved and has enough stock
        if (!$product->isApproved()) {
            return response()->json(['error' => 'Product is not available'], 400);
        }

        if ($product->stock < $request->quantity) {
            return response()->json(['error' => 'Not enough stock available'], 400);
        }

        $sessionId = session()->getId();
        $customerId = auth('customer')->id();

        // Check if item already exists in cart
        $cartItem = Cart::where('product_id', $product->id)
            ->where(function ($query) use ($sessionId, $customerId) {
                if ($customerId) {
                    $query->where('customer_id', $customerId);
                } else {
                    $query->where('session_id', $sessionId)->whereNull('customer_id');
                }
            })
            ->first();

        if ($cartItem) {
            // Update quantity if item exists
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($product->stock < $newQuantity) {
                return response()->json(['error' => 'Not enough stock available'], 400);
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            Cart::create([
                'session_id' => $customerId ? null : $sessionId,
                'customer_id' => $customerId,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
        }

        $cartCount = $this->getCartCount();
        
        return response()->json([
            'success' => 'Product added to cart successfully',
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // Verify ownership
        if (!$this->isUserCart($cart)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check stock availability
        if ($cart->product->stock < $request->quantity) {
            return response()->json(['error' => 'Not enough stock available'], 400);
        }

        $cart->update(['quantity' => $request->quantity]);

        $cartItems = $this->getCartItems();
        $cartTotal = $cartItems->sum('total');
        $cartCount = $cartItems->sum('quantity');
        
        return response()->json([
            'success' => 'Cart updated successfully',
            'item_total' => number_format($cart->total, 2),
            'cart_total' => number_format($cartTotal, 2),
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove(Cart $cart): JsonResponse
    {
        // Verify ownership
        if (!$this->isUserCart($cart)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $cart->delete();

        $cartItems = $this->getCartItems();
        $cartTotal = $cartItems->sum('total');
        $cartCount = $cartItems->sum('quantity');
        
        return response()->json([
            'success' => 'Item removed from cart',
            'cart_total' => number_format($cartTotal, 2),
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Clear all cart items
     */
    public function clear(): JsonResponse
    {
        $sessionId = session()->getId();
        $customerId = auth('customer')->id();

        if ($customerId) {
            Cart::forCustomer($customerId)->delete();
        } else {
            Cart::forSession($sessionId)->delete();
        }
        
        return response()->json([
            'success' => 'Cart cleared successfully',
            'cart_count' => 0
        ]);
    }

    /**
     * Get cart count for AJAX requests
     */
    public function count(): JsonResponse
    {
        $cartCount = $this->getCartCount();
        
        return response()->json(['cart_count' => $cartCount]);
    }

    /**
     * Get cart items for current user/session
     */
    private function getCartItems()
    {
        $sessionId = session()->getId();
        $customerId = auth('customer')->id();

        if ($customerId) {
            return Cart::forCustomer($customerId)->with('product')->get();
        } else {
            return Cart::forSession($sessionId)->with('product')->get();
        }
    }

    /**
     * Get cart count for current user/session
     */
    private function getCartCount(): int
    {
        return $this->getCartItems()->sum('quantity');
    }

    /**
     * Check if cart item belongs to current user/session
     */
    private function isUserCart(Cart $cart): bool
    {
        $sessionId = session()->getId();
        $customerId = auth('customer')->id();

        if ($customerId) {
            return $cart->customer_id == $customerId;
        } else {
            return $cart->session_id == $sessionId && $cart->customer_id === null;
        }
    }
}
