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
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display product listing.
     */
    public function index(Request $request): View
    {
        $categories = Category::all();
        $query = Product::with(['category', 'variants'])->withCount('variants');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_sendiri')) {
            $query->where('is_brand_sendiri', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show form to create new product.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product and its variants in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock_alert' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url|max:500',
            'is_brand_sendiri' => 'nullable|boolean',
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string',
            'variants.*.color' => 'required|string',
            'variants.*.color_hex' => 'nullable|string',
            'variants.*.price_adjustment' => 'nullable|numeric',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $imagePath = '/storage/' . $imagePath;
            } elseif ($request->filled('image_url')) {
                $imagePath = $request->image_url;
            } else {
                $imagePath = 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80';
            }

            $slug = Str::slug($request->name);
            $count = Product::where('slug', 'like', "{$slug}%")->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            $product = Product::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => $slug,
                'sku' => $request->sku ?? ('AIL-' . strtoupper(Str::random(6))),
                'description' => $request->description,
                'price' => $request->price,
                'cost_price' => $request->cost_price,
                'image' => $imagePath,
                'is_brand_sendiri' => $request->boolean('is_brand_sendiri'),
                'min_stock_alert' => $request->input('min_stock_alert', 5),
                'is_active' => true,
            ]);

            foreach ($request->variants as $v) {
                $variantSku = $product->sku . '-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $v['color']), 0, 4)) . '-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $v['size']), 0, 3));
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $variantSku,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'color_hex' => $v['color_hex'] ?? '#333333',
                    'price_adjustment' => $v['price_adjustment'] ?? 0,
                    'stock' => $v['stock'],
                ]);

                if ($v['stock'] > 0) {
                    StockLog::create([
                        'product_variant_id' => $variant->id,
                        'type' => 'restock',
                        'quantity_change' => $v['stock'],
                        'stock_before' => 0,
                        'stock_after' => $v['stock'],
                        'reference' => 'INITIAL-PRODUCT-CREATION',
                        'notes' => 'Stok awal saat pendaftaran produk baru',
                        'user_id' => Auth::id(),
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk dan varian berhasil ditambahkan ke inventori!');
    }

    /**
     * Show form to edit product.
     */
    public function edit(int $id): View
    {
        $product = Product::with('variants')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update product details and manage variants.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::with('variants')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock_alert' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url|max:500',
            'is_brand_sendiri' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($request, $product) {
            $imagePath = $product->image;
            if ($request->hasFile('image')) {
                $imagePath = '/storage/' . $request->file('image')->store('products', 'public');
            } elseif ($request->filled('image_url')) {
                $imagePath = $request->image_url;
            }

            $product->update([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'sku' => $request->sku ?? $product->sku,
                'description' => $request->description,
                'price' => $request->price,
                'cost_price' => $request->cost_price,
                'image' => $imagePath,
                'is_brand_sendiri' => $request->boolean('is_brand_sendiri'),
                'min_stock_alert' => $request->input('min_stock_alert', 5),
                'is_active' => $request->boolean('is_active'),
            ]);

            // If updating existing variants
            if ($request->has('variants')) {
                foreach ($request->variants as $varId => $vData) {
                    $variant = ProductVariant::where('product_id', $product->id)->find($varId);
                    if ($variant) {
                        $oldStock = $variant->stock;
                        $newStock = (int) $vData['stock'];

                        $variant->update([
                            'size' => $vData['size'],
                            'color' => $vData['color'],
                            'color_hex' => $vData['color_hex'] ?? $variant->color_hex,
                            'price_adjustment' => $vData['price_adjustment'] ?? 0,
                            'stock' => $newStock,
                        ]);

                        if ($oldStock !== $newStock) {
                            $diff = $newStock - $oldStock;
                            StockLog::create([
                                'product_variant_id' => $variant->id,
                                'type' => 'adjustment',
                                'quantity_change' => $diff,
                                'stock_before' => $oldStock,
                                'stock_after' => $newStock,
                                'reference' => 'ADMIN-PRODUCT-EDIT',
                                'notes' => 'Penyesuaian stok saat update data produk',
                                'user_id' => Auth::id(),
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Delete product and its variants.
     */
    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus dari sistem.');
    }
}
