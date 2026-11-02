<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $variantId => $item) {
            $variant = ProductVariant::with('product')->find($variantId);
            if (! $variant || ! $variant->product || ! $variant->product->is_active) {
                // If variant or product was removed/deactivated, clear it from cart
                unset($cart[$variantId]);
                session()->put('cart', $cart);
                continue;
            }

            // Ensure cart quantity does not exceed current live stock
            $qty = min($item['quantity'], max(0, $variant->stock));
            if ($qty <= 0) {
                // Stock is now zero
                $item['quantity'] = 0;
                $item['out_of_stock'] = true;
            } else {
                $item['quantity'] = $qty;
                $item['out_of_stock'] = false;
            }

            $lineTotal = $item['price'] * $item['quantity'];
            $subtotal += $lineTotal;

            $cartItems[$variantId] = [
                'variant_id' => $variant->id,
                'product_id' => $variant->product->id,
                'name' => $variant->product->name,
                'slug' => $variant->product->slug,
                'image' => $variant->product->image,
                'size' => $variant->size,
                'color' => $variant->color,
                'price' => $item['price'],
                'stock' => $variant->stock,
                'quantity' => $item['quantity'],
                'subtotal' => $lineTotal,
                'out_of_stock' => $item['out_of_stock'],
            ];
        }

        return view('shop.cart', compact('cartItems', 'subtotal'));
    }

    /**
     * Add item to guest cart with live stock check.
     */
    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
        $requestedQty = (int) $request->quantity;

        if ($variant->stock <= 0) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, stok untuk varian ini sudah habis!',
                ], 422);
            }

            return back()->with('error', 'Maaf, stok untuk varian ini sudah habis!');
        }

        $cart = session()->get('cart', []);
        $currentCartQty = isset($cart[$variant->id]) ? (int) $cart[$variant->id]['quantity'] : 0;
        $newQty = $currentCartQty + $requestedQty;

        if ($newQty > $variant->stock) {
            $allowedQty = $variant->stock - $currentCartQty;
            $msg = $allowedQty > 0
                ? "Stok terbatas! Hanya bisa menambahkan {$allowedQty} unit lagi (stok tersedia: {$variant->stock})."
                : "Jumlah di keranjang Anda sudah mencapai batas maksimal stok yang tersedia ({$variant->stock} unit).";

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $cart[$variant->id] = [
            'variant_id' => $variant->id,
            'product_id' => $variant->product->id,
            'name' => $variant->product->name,
            'size' => $variant->size,
            'color' => $variant->color,
            'price' => $variant->effective_price,
            'quantity' => $newQty,
            'image' => $variant->product->image,
        ];

        session()->put('cart', $cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang belanja!',
                'cart_count' => $cartCount,
            ]);
        }

        if ($request->filled('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang belanja!');
    }

    /**
     * Update quantity of an item in cart.
     */
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);
        $cart = session()->get('cart', []);

        if (! isset($cart[$variant->id])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $newQty = (int) $request->quantity;

        if ($newQty > $variant->stock) {
            return back()->with('error', "Jumlah melebihi stok yang tersedia ({$variant->stock} unit).");
        }

        $cart[$variant->id]['quantity'] = $newQty;
        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah belanja berhasil diperbarui.');
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request): RedirectResponse
    {
        $request->validate([
            'variant_id' => 'required',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$request->variant_id])) {
            unset($cart[$request->variant_id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Clear all items in cart.
     */
    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja telah dikosongkan.');
    }
}
