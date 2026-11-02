<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display sales and top products report.
     */
    public function index(Request $request): View
    {
        $period = $request->input('period', 'this_month');
        $startDate = null;
        $endDate = Carbon::now()->endOfDay();

        switch ($period) {
            case 'today':
                $startDate = Carbon::today()->startOfDay();
                break;
            case 'last_7_days':
                $startDate = Carbon::now()->subDays(6)->startOfDay();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth()->startOfDay();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth()->startOfDay();
                $endDate = Carbon::now()->subMonth()->endOfMonth()->endOfDay();
                break;
            case 'custom':
                if ($request->filled('start_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                } else {
                    $startDate = Carbon::now()->startOfMonth();
                }
                if ($request->filled('end_date')) {
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                }
                break;
            default:
                $startDate = Carbon::now()->startOfMonth()->startOfDay();
                break;
        }

        // Query orders within period
        $ordersQuery = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('order_status', ['processing', 'shipped', 'completed']);

        $totalRevenue = (float) $ordersQuery->sum('total_amount');
        $totalOrdersCount = $ordersQuery->count();
        $averageOrderValue = $totalOrdersCount > 0 ? ($totalRevenue / $totalOrdersCount) : 0;

        // Total products sold
        $orderIds = (clone $ordersQuery)->pluck('id');
        $totalUnitsSold = (int) OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Best Sellers in this period
        $bestSellers = OrderItem::whereIn('order_id', $orderIds)
            ->select('product_id', DB::raw('SUM(quantity) as units_sold'), DB::raw('SUM(subtotal) as sales_amount'))
            ->groupBy('product_id')
            ->orderByDesc('units_sold')
            ->with(['product.category'])
            ->get();

        // Orders list in this period
        $orders = (clone $ordersQuery)->with('items')->latest()->get();

        return view('admin.reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalOrdersCount',
            'averageOrderValue',
            'totalUnitsSold',
            'bestSellers',
            'orders'
        ));
    }
}
