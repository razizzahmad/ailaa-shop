<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard overview.
     */
    public function index(): View
    {
        // 1. Core KPIs
        $totalRevenue = Order::whereIn('order_status', ['processing', 'shipped', 'completed'])->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalProducts = Product::count();
        $totalVariants = ProductVariant::count();

        // 2. Low-Stock Alerts for Brand Sendiri (Mukena & Gamis Produksi Sendiri)
        $brandSendiriLowStock = ProductVariant::with(['product.category'])
            ->whereHas('product', function ($q) {
                $q->where('is_brand_sendiri', true);
            })
            ->get()
            ->filter(function ($variant) {
                return $variant->stock <= ($variant->product->min_stock_alert ?? 5);
            });

        // All low stock variants
        $allLowStock = ProductVariant::with(['product.category'])
            ->get()
            ->filter(function ($variant) {
                return $variant->stock <= ($variant->product->min_stock_alert ?? 5);
            });

        // 3. Recent 6 Orders
        $recentOrders = Order::with('items')
            ->latest()
            ->take(6)
            ->get();

        // 4. Best Selling Products
        $bestSellers = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->with('product.category')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalVariants',
            'brandSendiriLowStock',
            'allLowStock',
            'recentOrders',
            'bestSellers'
        ));
    }
}

