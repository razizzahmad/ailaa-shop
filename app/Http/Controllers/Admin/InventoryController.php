<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Show inventory stock status table with low stock alerts.
     */
    public function index(Request $request): View
    {
        $categories = Category::all();
        $query = ProductVariant::with(['product.category']);

        // Filter by category
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter by brand sendiri
        if ($request->filled('brand_sendiri')) {
            $query->whereHas('product', function ($q) {
                $q->where('is_brand_sendiri', true);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%")
                    ->orWhere('size', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%");
                    });
            });
        }

        $allVariants = $query->get();

        // Apply status filter in collection to compare against each product's custom min_stock_alert
        $statusFilter = $request->input('status', 'all');
        $filteredVariants = $allVariants->filter(function ($v) use ($statusFilter) {
            $threshold = $v->product->min_stock_alert ?? 5;
            return match ($statusFilter) {
                'low' => $v->stock <= $threshold && $v->stock > 0,
                'out' => $v->stock <= 0,
                'critical' => $v->stock <= 2,
                'safe' => $v->stock > $threshold,
                'brand_mukena' => $v->product->is_brand_sendiri && $v->stock <= $threshold,
                default => true,
            };
        });

        // Summary metrics
        $totalVariants = $allVariants->count();
        $lowStockCount = $allVariants->filter(fn ($v) => $v->stock <= ($v->product->min_stock_alert ?? 5))->count();
        $outOfStockCount = $allVariants->filter(fn ($v) => $v->stock <= 0)->count();
        $brandSendiriLowCount = $allVariants->filter(fn ($v) => $v->product->is_brand_sendiri && $v->stock <= ($v->product->min_stock_alert ?? 5))->count();

        // Paginate manually for collection
        $page = (int) $request->input('page', 1);
        $perPage = 15;
        $items = $filteredVariants->slice(($page - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $filteredVariants->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.inventory.index', [
            'variants' => $paginator,
            'categories' => $categories,
            'totalVariants' => $totalVariants,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'brandSendiriLowCount' => $brandSendiriLowCount,
            'currentStatus' => $statusFilter,
        ]);
    }

    /**
     * Process quick restock or stock adjustment.
     */
    public function restock(Request $request): RedirectResponse
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'type' => 'required|in:restock,adjustment',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
        $qty = (int) $request->quantity;
        $stockBefore = $variant->stock;
        $stockAfter = $stockBefore + $qty;

        DB::transaction(function () use ($variant, $qty, $stockBefore, $stockAfter, $request) {
            $variant->update(['stock' => $stockAfter]);

            StockLog::create([
                'product_variant_id' => $variant->id,
                'type' => $request->type,
                'quantity_change' => $qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference' => $request->type === 'restock' ? 'PRODUKSI-RESTOCK' : 'MANUAL-ADJUSTMENT',
                'notes' => $request->notes ?? ($request->type === 'restock' ? 'Restock batch produksi baru' : 'Koreksi penyesuaian inventori'),
                'user_id' => Auth::id(),
            ]);
        });

        return back()->with('success', "Stok untuk {$variant->product->name} ({$variant->color} - {$variant->size}) berhasil ditambahkan sebanyak +{$qty} unit! (Total stok sekarang: {$stockAfter}).");
    }

    /**
     * Show audit trail of stock movements.
     */
    public function logs(Request $request): View
    {
        $query = StockLog::with(['variant.product', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('variant.product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.inventory.logs', compact('logs'));
    }
}

