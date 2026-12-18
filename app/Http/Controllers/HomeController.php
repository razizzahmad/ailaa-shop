<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the store homepage.
     */
    public function index(): View
    {
        $categories = Category::where('is_active', true)->withCount('products')->get();

        // Featured: Mukena Brand Sendiri
        $brandSendiriProducts = Product::active()
            ->brandSendiri()
            ->with(['category', 'variants'])
            ->latest()
            ->take(6)
            ->get();

        // Latest Products
        $latestProducts = Product::active()
            ->with(['category', 'variants'])
            ->latest()
            ->take(8)
            ->get();

        return view('shop.index', compact('categories', 'brandSendiriProducts', 'latestProducts'));
    }

    /**
     * Display product catalog with filter, search, and category sorting.
     */
    public function catalog(Request $request): View
    {
        $categories = Category::where('is_active', true)->get();

        $query = Product::active()->with(['category', 'variants']);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('brand_sendiri')) {
            $query->where('is_brand_sendiri', true);
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('shop.catalog', compact('products', 'categories'));
    }

    /**
     * Show single product details with interactive variants and stock status.
     */
    public function showProduct(string $slug): View
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['category', 'variants'])
            ->firstOrFail();

        // Related products from same category
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Guest order tracking lookup.
     */
    public function trackOrder(Request $request): View
    {
        $order = null;
        if ($request->filled('order_number') && $request->filled('phone')) {
            $orderNumber = trim($request->order_number);
            $phone = trim($request->phone);

            $order = Order::where('order_number', $orderNumber)
                ->where(function ($q) use ($phone) {
                    $q->where('customer_phone', 'like', "%{$phone}%");
                })
                ->with(['items.product', 'items.variant'])
                ->first();
        }

        return view('shop.track-order', compact('order'));
    }
}

