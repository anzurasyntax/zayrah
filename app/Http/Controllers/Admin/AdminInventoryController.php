<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\OrderItem;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminInventoryController extends Controller
{
    public function index(Request $request): Factory|View
    {
        $query = Product::with(['category', 'vendor']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by vendor
        if ($request->filled('vendor')) {
            $query->where('vendor_id', $request->vendor);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $query->where('stock', '>', 10);
                    break;
                case 'low_stock':
                    $query->whereBetween('stock', [1, 10]);
                    break;
                case 'out_of_stock':
                    $query->where('stock', 0);
                    break;
                case 'critical':
                    $query->where('stock', '<=', 5);
                    break;
            }
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        switch ($sortBy) {
            case 'stock':
                $query->orderBy('stock', $sortOrder);
                break;
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'created_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            default:
                $query->orderBy('name', $sortOrder);
        }

        $products = $query->paginate(20);

        // Get categories and vendors for filters
        $categories = Category::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();

        // Inventory statistics
        $stats = $this->getInventoryStats();

        return view('admin.inventory.index', compact('products', 'categories', 'vendors', 'stats'));
    }

    public function show(Product $product): Factory|View
    {
        $product->load(['category', 'vendor', 'orderItems.order']);

        // Get stock movement history
        $stockHistory = $this->getStockHistory($product);

        // Get sales data
        $salesData = $this->getProductSalesData($product);

        return view('admin.inventory.show', compact('product', 'stockHistory', 'salesData'));
    }

    public function edit(Product $product): Factory|View
    {
        $categories = Category::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();

        return view('admin.inventory.edit', compact('product', 'categories', 'vendors'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'vendor_id' => 'required|exists:vendors,id',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,
            'status' => 'required|in:active,inactive',
            'reorder_point' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $oldStock = $product->stock;
            $product->update($validatedData);

            // Log stock change if different
            if ($oldStock != $validatedData['stock']) {
                $this->logStockChange($product, $oldStock, $validatedData['stock'], 'Manual adjustment');
            }

            return redirect()->route('admin.inventory.show', $product)
                ->with('success', 'Product updated successfully!');

        } catch (Exception $e) {
            Log::error('Product update failed: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Failed to update product. Please try again.'])
                ->withInput();
        }
    }

    public function stockAdjustment(Request $request, Product $product): RedirectResponse
    {
        $validatedData = $request->validate([
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $oldStock = $product->stock;
            $newStock = $oldStock;

            switch ($validatedData['adjustment_type']) {
                case 'add':
                    $newStock = $oldStock + $validatedData['quantity'];
                    break;
                case 'subtract':
                    $newStock = max(0, $oldStock - $validatedData['quantity']);
                    break;
                case 'set':
                    $newStock = $validatedData['quantity'];
                    break;
            }

            $product->update(['stock' => $newStock]);

            // Log the stock adjustment
            $this->logStockChange($product, $oldStock, $newStock, $validatedData['reason'], $validatedData['notes']);

            return redirect()->route('admin.inventory.show', $product)
                ->with('success', 'Stock adjusted successfully!');

        } catch (Exception $e) {
            Log::error('Stock adjustment failed: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Failed to adjust stock. Please try again.']);
        }
    }

    public function bulkStockUpdate(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.new_stock' => 'required|integer|min:0',
            'reason' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            foreach ($validatedData['products'] as $productData) {
                $product = Product::find($productData['id']);
                $oldStock = $product->stock;
                $newStock = $productData['new_stock'];

                $product->update(['stock' => $newStock]);

                // Log stock change
                $this->logStockChange($product, $oldStock, $newStock, $validatedData['reason'], 'Bulk update');
            }

            DB::commit();

            return redirect()->route('admin.inventory.index')
                ->with('success', 'Bulk stock update completed successfully!');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Bulk stock update failed: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Failed to update stock. Please try again.']);
        }
    }

    public function lowStockReport(): Factory|View
    {
        $lowStockProducts = Product::with(['category', 'vendor'])
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->get();

        $criticalStock = Product::with(['category', 'vendor'])
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->get();

        $outOfStock = Product::with(['category', 'vendor'])
            ->where('stock', 0)
            ->orderBy('name')
            ->get();

        return view('admin.inventory.low-stock-report', compact('lowStockProducts', 'criticalStock', 'outOfStock'));
    }

    public function inventoryValue(): Factory|View
    {
        $inventoryValue = Product::sum(DB::raw('price * stock'));

        $categoryValues = Category::with('products')
            ->get()
            ->map(function ($category) {
                $value = $category->products->sum(function ($product) {
                    return $product->price * $product->stock;
                });
                return [
                    'name' => $category->name,
                    'value' => $value,
                    'product_count' => $category->products->count(),
                    'stock_count' => $category->products->sum('stock')
                ];
            })
            ->sortByDesc('value');

        $vendorValues = Vendor::with('products')
            ->get()
            ->map(function ($vendor) {
                $value = $vendor->products->sum(function ($product) {
                    return $product->price * $product->stock;
                });
                return [
                    'name' => $vendor->name,
                    'value' => $value,
                    'product_count' => $vendor->products->count(),
                    'stock_count' => $vendor->products->sum('stock')
                ];
            })
            ->sortByDesc('value');

        return view('admin.inventory.value', compact('inventoryValue', 'categoryValues', 'vendorValues'));
    }

    public function exportInventory(Request $request): StreamedResponse
    {
        $query = Product::with(['category', 'vendor']);

        // Apply filters if provided
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'low_stock':
                    $query->where('stock', '<=', 10);
                    break;
                case 'out_of_stock':
                    $query->where('stock', 0);
                    break;
            }
        }

        $products = $query->get();

        $filename = 'inventory_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'Product Name',
                'SKU',
                'Category',
                'Vendor',
                'Current Stock',
                'Price',
                'Total Value',
                'Status',
                'Last Updated'
            ]);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->name,
                    $product->sku ?? 'N/A',
                    $product->category->name ?? 'N/A',
                    $product->vendor->name ?? 'N/A',
                    $product->stock,
                    $product->price,
                    $product->price * $product->stock,
                    $product->status,
                    $product->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getInventoryStats(): array
    {
        try {
            return [
                'total_products' => Product::count(),
                'total_stock' => Product::sum('stock'),
                'total_value' => Product::sum(DB::raw('price * stock')),
                'low_stock_count' => Product::whereBetween('stock', [1, 10])->count(),
                'out_of_stock_count' => Product::where('stock', 0)->count(),
                'critical_stock_count' => Product::where('stock', '<=', 5)->count(),
                'active_products' => Product::where('status', 'active')->count(),
                'avg_price' => Product::avg('price'),
                'avg_stock' => Product::avg('stock'),
            ];
        } catch (Exception $e) {
            Log::error('Error fetching inventory stats: ' . $e->getMessage());
            return [];
        }
    }

    private function getStockHistory(Product $product): Collection
    {
        // This would typically come from a stock_movements table
        // For now, we'll return basic info
        return collect([
            [
                'date' => $product->updated_at,
                'type' => 'Current',
                'old_stock' => 'N/A',
                'new_stock' => $product->stock,
                'reason' => 'Current stock level',
                'user' => 'System'
            ]
        ]);
    }

    private function getProductSalesData(Product $product): array
    {
        try {
            $totalSold = OrderItem::where('product_id', $product->id)->sum('quantity');
            $totalRevenue = OrderItem::where('product_id', $product->id)->sum('total_price');

            return [
                'total_sold' => $totalSold,
                'total_revenue' => $totalRevenue,
                'avg_order_value' => $totalSold > 0 ? $totalRevenue / $totalSold : 0
            ];
        } catch (Exception $e) {
            Log::error('Error fetching product sales data: ' . $e->getMessage());
            return ['total_sold' => 0, 'total_revenue' => 0, 'avg_order_value' => 0];
        }
    }

    private function logStockChange($product, $oldStock, $newStock, $reason, $notes = null): void
    {
        // This would typically log to a stock_movements table
        // For now, we'll just log to the application log
        Log::info("Stock change for product {$product->name} (ID: {$product->id}): {$oldStock} -> {$newStock}. Reason: {$reason}. Notes: {$notes}");
    }
}
