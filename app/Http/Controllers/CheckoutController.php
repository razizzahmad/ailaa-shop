<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show guest checkout page.
     */
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.catalog')->with('info', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart as $variantId => $item) {
            $variant = ProductVariant::with('product')->find($variantId);
            if (! $variant || $variant->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', 'Terdapat produk di keranjang yang stoknya telah berubah atau tidak mencukupi. Silakan tinjau kembali keranjang Anda.');
            }

            $lineTotal = $item['price'] * $item['quantity'];
            $subtotal += $lineTotal;

            $items[] = array_merge($item, [
                'subtotal' => $lineTotal,
                'current_stock' => $variant->stock,
            ]);
        }

        return view('shop.checkout', compact('items', 'subtotal'));
    }

    /**
     * Process order submission, execute atomic inventory stock deduction, and log stock changes.
     */
    public function process(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:100',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'shipping_courier' => 'required|string',
            'payment_method' => 'required|in:bank_transfer,cod,qris',
            'customer_bank_name' => 'nullable|string|max:60',
            'customer_bank_account' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.catalog')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Standard shipping cost lookup
        $shippingCosts = [
            'J&T Express' => 15000,
            'SiCepat REG' => 16000,
            'JNE Regular' => 18000,
            'Ambil di Toko Ailaa' => 0,
        ];
        $courierName = $request->shipping_courier;
        $shippingCost = $shippingCosts[$courierName] ?? 15000;

        try {
            $order = DB::transaction(function () use ($request, $cart, $shippingCost, $courierName) {
                // Generate unique order number
                $orderNumber = 'AIL-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $subtotal = 0;
                $orderItemsData = [];

                // 1. Lock and validate stock for all items
                foreach ($cart as $variantId => $item) {
                    $variant = ProductVariant::where('id', $variantId)
                        ->lockForUpdate()
                        ->with('product')
                        ->first();

                    if (! $variant) {
                        throw new \Exception("Produk varian #{$variantId} tidak ditemukan.");
                    }

                    $requestedQty = (int) $item['quantity'];

                    if ($variant->stock < $requestedQty) {
                        throw new \Exception("Maaf, stok untuk produk '{$variant->product->name} ({$variant->color} - {$variant->size})' tidak mencukupi! Sisa stok tersedia: {$variant->stock} unit.");
                    }

                    $unitPrice = $variant->effective_price;
                    $lineTotal = $unitPrice * $requestedQty;
                    $subtotal += $lineTotal;

                    $orderItemsData[] = [
                        'variant' => $variant,
                        'product_id' => $variant->product_id,
                        'product_name' => $variant->product->name,
                        'variant_details' => "Ukuran: {$variant->size}, Warna: {$variant->color}",
                        'unit_price' => $unitPrice,
                        'quantity' => $requestedQty,
                        'subtotal' => $lineTotal,
                    ];
                }

                // 2. Create Order linked to authenticated user
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => $orderNumber,
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'customer_email' => $request->customer_email,
                    'shipping_address' => $request->shipping_address,
                    'shipping_city' => $request->shipping_city,
                    'shipping_province' => $request->shipping_province,
                    'postal_code' => $request->postal_code,
                    'shipping_courier' => $courierName,
                    'shipping_cost' => $shippingCost,
                    'payment_method' => $request->payment_method,
                    'customer_bank_name' => $request->customer_bank_name,
                    'customer_bank_account' => $request->customer_bank_account,
                    'payment_status' => 'unpaid',
                    'order_status' => 'pending',
                    'subtotal' => $subtotal,
                    'total_amount' => $subtotal + $shippingCost,
                    'notes' => $request->notes,
                ]);

                // Save/update address & bank info on user profile if requested
                if ($request->boolean('save_profile') && Auth::check()) {
                    Auth::user()->update([
                        'phone' => $request->customer_phone,
                        'address' => $request->shipping_address,
                        'city' => $request->shipping_city,
                        'province' => $request->shipping_province,
                        'postal_code' => $request->postal_code,
                        'bank_name' => $request->customer_bank_name ?: Auth::user()->bank_name,
                        'bank_account_number' => $request->customer_bank_account ?: Auth::user()->bank_account_number,
                    ]);
                }

                // 3. Create OrderItems, deduct variant stock, and write stock logs
                foreach ($orderItemsData as $itemData) {
                    $variant = $itemData['variant'];
                    $qty = $itemData['quantity'];
                    $stockBefore = $variant->stock;
                    $stockAfter = $stockBefore - $qty;

                    // Create item record
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $itemData['product_id'],
                        'product_variant_id' => $variant->id,
                        'product_name' => $itemData['product_name'],
                        'variant_details' => $itemData['variant_details'],
                        'unit_price' => $itemData['unit_price'],
                        'quantity' => $qty,
                        'subtotal' => $itemData['subtotal'],
                    ]);

                    // Deduct stock directly
                    $variant->update(['stock' => $stockAfter]);

                    // Audit stock log
                    StockLog::create([
                        'product_variant_id' => $variant->id,
                        'type' => 'sale',
                        'quantity_change' => -$qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'reference' => "Order #{$orderNumber}",
                        'notes' => "Penjualan pesanan web untuk {$request->customer_name}",
                    ]);
                }

                return $order;
            });

            // Clear session cart on successful checkout
            session()->forget('cart');

            return redirect()->route('order.invoice', $order->order_number)
                ->with('success', 'Pesanan Anda berhasil dibuat! Stok produk telah dikurangi otomatis.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show Invoice & Payment Confirmation page for an order.
     */
    public function invoice(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product', 'items.variant'])
            ->firstOrFail();

        return view('shop.invoice', compact('order'));
    }

    /**
     * Upload proof of payment.
     */
    public function uploadProof(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = ImageStorage::store($request->file('payment_proof'), 'payment_proofs', false);
            $order->update([
                'payment_proof' => $path,
                'payment_status' => 'paid',
                'order_status' => 'processing',
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diunggah! Admin akan segera memverifikasi pesanan Anda.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}

