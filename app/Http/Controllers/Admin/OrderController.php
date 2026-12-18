<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display listing of customer orders with status filters.
     */
    public function index(Request $request): View
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        // Metrics
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('order_status', 'pending')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'shipped' => Order::where('order_status', 'shipped')->count(),
            'completed' => Order::where('order_status', 'completed')->count(),
            'cancelled' => Order::where('order_status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    /**
     * Display specific order details.
     */
    public function show(int $id): View
    {
        $order = Order::with(['items.product', 'items.variant'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status, tracking number, and handle automatic stock rollback if cancelled.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $order = Order::with('items.variant')->findOrFail($id);

        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid,verified',
            'tracking_number' => 'nullable|string|max:100',
            'cancellation_reason' => 'nullable|string|max:255',
        ]);

        $previousStatus = $order->order_status;
        $newStatus = $request->order_status;

        DB::transaction(function () use ($order, $request, $previousStatus, $newStatus) {
            // Case: Order is cancelled now, but was not cancelled before -> Restore stock!
            if ($newStatus === 'cancelled' && $previousStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $variant = ProductVariant::find($item->product_variant_id);
                        if ($variant) {
                            $stockBefore = $variant->stock;
                            $stockAfter = $stockBefore + $item->quantity;

                            $variant->update(['stock' => $stockAfter]);

                            StockLog::create([
                                'product_variant_id' => $variant->id,
                                'type' => 'cancellation',
                                'quantity_change' => $item->quantity,
                                'stock_before' => $stockBefore,
                                'stock_after' => $stockAfter,
                                'reference' => "Batal Order #{$order->order_number}",
                                'notes' => 'Pengembalian stok otomatis karena pesanan dibatalkan: ' . ($request->cancellation_reason ?? 'Tanpa alasan'),
                                'user_id' => Auth::id(),
                            ]);
                        }
                    }
                }

                $order->cancelled_at = now();
                $order->cancellation_reason = $request->cancellation_reason ?? 'Dibatalkan oleh admin';
            }

            // Case: If order was cancelled and now reactivated back to processing/shipped -> Deduct stock again
            if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $variant = ProductVariant::find($item->product_variant_id);
                        if ($variant) {
                            $stockBefore = $variant->stock;
                            $stockAfter = max(0, $stockBefore - $item->quantity);

                            $variant->update(['stock' => $stockAfter]);

                            StockLog::create([
                                'product_variant_id' => $variant->id,
                                'type' => 'sale',
                                'quantity_change' => -$item->quantity,
                                'stock_before' => $stockBefore,
                                'stock_after' => $stockAfter,
                                'reference' => "Reaktifasi Order #{$order->order_number}",
                                'notes' => 'Pengurangan stok karena pesanan diaktifkan kembali dari status batal',
                                'user_id' => Auth::id(),
                            ]);
                        }
                    }
                }
                $order->cancelled_at = null;
                $order->cancellation_reason = null;
            }

            $order->update([
                'order_status' => $newStatus,
                'payment_status' => $request->payment_status,
                'tracking_number' => $request->tracking_number,
            ]);
        });

        $msg = "Status pesanan #{$order->order_number} berhasil diperbarui menjadi '" . $order->status_label . "'.";
        if ($newStatus === 'cancelled') {
            $msg .= ' Seluruh stok item pesanan telah berhasil dikembalikan (rollback) ke inventori secara otomatis.';
        }

        return back()->with('success', $msg);
    }

    /**
     * Print invoice / packing slip view.
     */
    public function print(int $id): View
    {
        $order = Order::with(['items.product', 'items.variant'])->findOrFail($id);

        return view('admin.orders.print', compact('order'));
    }
}

