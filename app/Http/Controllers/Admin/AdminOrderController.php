<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    public function index(): Factory|View
    {
        $orders = Order::with(['customer', 'items', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): Factory|View
    {
        $order->load(['customer', 'items.product', 'payment']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order): Factory|View
    {
        $order->load(['customer', 'items.product', 'payment']);

        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validatedData = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
            'shipping_first_name' => 'required|string|max:255',
            'shipping_last_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:10',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $order->update($validatedData);

            // Update shipped_at timestamp if status is shipped
            if ($request->status === 'shipped' && $order->status !== 'shipped') {
                $order->update(['shipped_at' => now()]);
            }

            // Update delivered_at timestamp if status is delivered
            if ($request->status === 'delivered' && $order->status !== 'delivered') {
                $order->update(['delivered_at' => now()]);
            }

            DB::commit();

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Order updated successfully!');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order update failed: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update order. Please try again.'])
                ->withInput();
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        DB::beginTransaction();

        try {
            // Delete related records
            $order->items()->delete();
            $order->payment()->delete();
            $order->delete();

            DB::commit();

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully!');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order deletion failed: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Failed to delete order. Please try again.']);
        }
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validatedData = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded'
        ]);

        DB::beginTransaction();

        try {
            $oldStatus = $order->status;
            $newStatus = $validatedData['status'];

            $order->update([
                'status' => $newStatus,
                'shipped_at' => $newStatus === 'shipped' ? now() : $order->shipped_at,
                'delivered_at' => $newStatus === 'delivered' ? now() : $order->delivered_at,
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', "Order status updated from {$oldStatus} to {$newStatus}!");

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order status update failed: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update order status. Please try again.']);
        }
    }

    public function export(): StreamedResponse
    {
        $orders = Order::with(['customer', 'items', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'orders_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'Order Number',
                'Customer Name',
                'Customer Email',
                'Status',
                'Total Amount',
                'Payment Method',
                'Payment Status',
                'Order Date',
                'Shipping Address'
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer->name ?? 'N/A',
                    $order->customer->email ?? 'N/A',
                    $order->status,
                    $order->total_amount,
                    $order->payment->first()->payment_method ?? 'N/A',
                    $order->payment->first()->payment_status ?? 'N/A',
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->shipping_address . ', ' . $order->shipping_city
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
