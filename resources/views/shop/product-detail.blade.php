@extends('layouts.app')

@section('title', $product->name . ' - Ailaa Shop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Breadcrumb -->
    <nav class="flex text-xs text-gray-500 mb-6 gap-2 items-center">
        <a href="{{ route('shop.home') }}" class="hover:text-sage-700">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
        <a href="{{ route('shop.catalog') }}" class="hover:text-sage-700">Katalog</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
        <a href="{{ route('shop.catalog', ['category' => $product->category->slug]) }}" class="hover:text-sage-700">{{ $product->category->name }}</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
        <span class="text-gray-900 font-medium truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-10 mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left: Product Image Gallery -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 shadow-inner group">
                    <img id="mainProductImage" src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    
                    @if($product->is_brand_sendiri)
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full bg-amber-500 text-slate-950 text-xs font-black uppercase tracking-wider shadow-md flex items-center gap-1.5">
                                <i class="fa-solid fa-crown text-slate-950"></i> Brand Sendiri Ailaa
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Product Guarantees -->
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="p-3 rounded-xl bg-sage-50/60 border border-sage-100 text-xs text-sage-900 flex items-center gap-2.5">
                        <i class="fa-solid fa-gem text-sage-700 text-base"></i>
                        <div>
                            <div class="font-bold">Bahan Premium</div>
                            <div class="text-[10px] text-sage-700">Jatuh, adem & lembut</div>
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-sage-50/60 border border-sage-100 text-xs text-sage-900 flex items-center gap-2.5">
                        <i class="fa-solid fa-bolt text-sage-700 text-base"></i>
                        <div>
                            <div class="font-bold">Transaksi Aman</div>
                            <div class="text-[10px] text-sage-700">Data akun & alamat terlindungi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Product Details & Variant Picker -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <!-- Category & SKU -->
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                        <span class="font-semibold text-sage-800 uppercase tracking-wider">{{ $product->category->name }}</span>
                        <span class="font-mono">SKU: {{ $product->sku }}</span>
                    </div>

                    <!-- Product Name -->
                    <h1 class="font-serif-luxury text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 leading-snug mb-3">
                        {{ $product->name }}
                    </h1>

                    <!-- Price Display -->
                    <div class="flex items-baseline gap-3 mb-6 p-4 rounded-2xl bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-500 font-medium">Harga:</span>
                        <span id="displayPrice" class="text-2xl sm:text-3xl font-black text-sage-800">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span id="priceAdjustmentNotice" class="text-xs font-semibold text-amber-700 hidden">
                            (+ Penyesuaian Varian)
                        </span>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-2">Deskripsi Produk:</h3>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Form Add to Cart & Buy Now -->
                    <form id="orderForm" action="{{ route('cart.add') }}" method="POST" class="space-y-6 pt-4 border-t border-gray-100">
                        @csrf
                        <input type="hidden" name="variant_id" id="selectedVariantId" value="">

                        <!-- Interactive Variant Selector -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-gray-900 uppercase tracking-wider">
                                    Pilih Varian (Ukuran & Warna):
                                </label>
                                <span id="selectedVariantInfo" class="text-xs text-sage-800 font-bold">
                                    Silakan pilih salah satu varian
                                </span>
                            </div>

                            <!-- Variant Chips Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @foreach($product->variants as $variant)
                                    <button type="button" 
                                            class="variant-option-btn p-3 rounded-xl border text-left transition duration-200 flex flex-col justify-between relative {{ $variant->stock <= 0 ? 'opacity-50 cursor-not-allowed border-gray-200 bg-gray-50' : 'border-gray-200 hover:border-sage-500 hover:bg-sage-50/50 bg-white' }}"
                                            data-id="{{ $variant->id }}"
                                            data-size="{{ $variant->size }}"
                                            data-color="{{ $variant->color }}"
                                            data-price="{{ $variant->effective_price }}"
                                            data-price-formatted="Rp {{ number_format($variant->effective_price, 0, ',', '.') }}"
                                            data-stock="{{ $variant->stock }}"
                                            data-min-alert="{{ $product->min_stock_alert }}"
                                            {{ $variant->stock <= 0 ? 'disabled' : '' }}>
                                        
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-900">
                                                <span class="w-2.5 h-2.5 rounded-full border border-gray-300" style="background-color: {{ $variant->color_hex }}"></span>
                                                <span>{{ $variant->color }}</span>
                                            </span>
                                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600">
                                                {{ $variant->size }}
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between text-[11px] mt-1 pt-1 border-t border-gray-100">
                                            @if($variant->stock <= 0)
                                                <span class="text-rose-600 font-bold text-[10px]">Stok Habis</span>
                                            @elseif($variant->stock <= $product->min_stock_alert)
                                                <span class="text-amber-700 font-bold text-[10px]">Sisa {{ $variant->stock }} unit!</span>
                                            @else
                                                <span class="text-emerald-700 font-medium text-[10px]">Stok: {{ $variant->stock }}</span>
                                            @endif
                                            
                                            @if($variant->price_adjustment > 0)
                                                <span class="text-[10px] text-gray-500 font-mono">+{{ number_format($variant->price_adjustment, 0, ',', '.') }}</span>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Live Stock Status Banner -->
                        <div id="stockNoticeBox" class="p-3.5 rounded-xl text-xs font-medium border flex items-center justify-between bg-blue-50 border-blue-200 text-blue-900">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-info text-blue-600"></i>
                                <span id="stockNoticeText">Pilih salah satu varian warna dan ukuran di atas untuk melihat ketersediaan stok terbaru.</span>
                            </div>
                            <span id="stockCountBadge" class="hidden px-2.5 py-0.5 rounded-full text-[11px] font-bold"></span>
                        </div>

                        <!-- Quantity Selector & Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                            <!-- Quantity Stepper -->
                            <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 p-1 w-full sm:w-auto justify-between sm:justify-start">
                                <button type="button" id="btnMinus" class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-700 hover:bg-gray-100 disabled:opacity-50" disabled>
                                    <i class="fa-solid fa-minus text-xs"></i>
                                </button>
                                <input type="number" id="inputQuantity" name="quantity" value="1" min="1" max="1" class="w-14 text-center font-bold text-sm bg-transparent focus:outline-none" readonly>
                                <button type="button" id="btnPlus" class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-700 hover:bg-gray-100 disabled:opacity-50" disabled>
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>

                            <!-- CTA Buttons -->
                            <div class="flex items-center gap-3 w-full">
                                <button type="submit" id="btnAddToCart" class="flex-1 py-3.5 px-6 rounded-xl bg-sage-700 hover:bg-sage-800 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2" disabled>
                                    <i class="fa-solid fa-bag-shopping"></i>
                                    <span>Tambah ke Keranjang</span>
                                </button>

                                <button type="button" id="btnBuyNow" class="py-3.5 px-6 rounded-xl bg-amber-400 hover:bg-amber-300 disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed text-slate-950 font-bold text-sm shadow-md transition flex items-center justify-center gap-2" disabled>
                                    <i class="fa-solid fa-bolt"></i>
                                    <span class="hidden sm:inline">Beli Langsung</span>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

                <!-- Quick Help / Note -->
                <div class="mt-8 pt-4 border-t border-gray-100 text-xs text-gray-500 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-sage-600"></i>
                    <span>Sistem secara otomatis mengunci dan mengurangi stok varian saat Anda menyelesaikan pemesanan melalui akun pembeli.</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="mt-12">
            <h3 class="font-serif-luxury text-2xl font-bold text-gray-900 mb-6">Produk Terkait dalam Kategori Ini</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-3 group">
                        <div class="aspect-square rounded-lg overflow-hidden bg-gray-50 mb-3">
                            <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <h4 class="text-xs font-bold text-gray-900 line-clamp-1 group-hover:text-sage-700">
                            <a href="{{ route('shop.product', $rel->slug) }}">{{ $rel->name }}</a>
                        </h4>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-sage-800">Rp {{ number_format($rel->price, 0, ',', '.') }}</span>
                            <a href="{{ route('shop.product', $rel->slug) }}" class="text-[10px] text-sage-700 font-bold hover:underline">Lihat</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const variantButtons = document.querySelectorAll('.variant-option-btn');
        const selectedVariantIdInput = document.getElementById('selectedVariantId');
        const selectedVariantInfo = document.getElementById('selectedVariantInfo');
        const displayPrice = document.getElementById('displayPrice');
        const priceAdjustmentNotice = document.getElementById('priceAdjustmentNotice');
        
        const stockNoticeBox = document.getElementById('stockNoticeBox');
        const stockNoticeText = document.getElementById('stockNoticeText');
        const stockCountBadge = document.getElementById('stockCountBadge');

        const btnMinus = document.getElementById('btnMinus');
        const btnPlus = document.getElementById('btnPlus');
        const inputQuantity = document.getElementById('inputQuantity');
        const btnAddToCart = document.getElementById('btnAddToCart');
        const btnBuyNow = document.getElementById('btnBuyNow');
        const orderForm = document.getElementById('orderForm');

        let currentStock = 0;

        variantButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                if (btn.hasAttribute('disabled')) return;

                // Highlight active button
                variantButtons.forEach(b => {
                    b.classList.remove('border-sage-600', 'bg-sage-50', 'ring-2', 'ring-sage-500');
                    if (!b.hasAttribute('disabled')) {
                        b.classList.add('border-gray-200', 'bg-white');
                    }
                });
                btn.classList.remove('border-gray-200', 'bg-white');
                btn.classList.add('border-sage-600', 'bg-sage-50', 'ring-2', 'ring-sage-500');

                // Extract data
                const variantId = btn.getAttribute('data-id');
                const size = btn.getAttribute('data-size');
                const color = btn.getAttribute('data-color');
                const priceFormatted = btn.getAttribute('data-price-formatted');
                const stock = parseInt(btn.getAttribute('data-stock'), 10);
                const minAlert = parseInt(btn.getAttribute('data-min-alert'), 10);

                currentStock = stock;
                selectedVariantIdInput.value = variantId;
                selectedVariantInfo.textContent = `Terpilih: Warna ${color} - Ukuran ${size}`;
                displayPrice.textContent = priceFormatted;

                // Reset quantity
                inputQuantity.value = 1;
                inputQuantity.max = stock;

                // Update stock notice banner
                if (stock <= 0) {
                    stockNoticeBox.className = 'p-3.5 rounded-xl text-xs font-medium border flex items-center justify-between bg-rose-50 border-rose-200 text-rose-900';
                    stockNoticeText.innerHTML = `<strong>Stok Habis!</strong> Varian warna ${color} (${size}) saat ini belum tersedia. Silakan pilih varian warna lain.`;
                    stockCountBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-600 text-white';
                    stockCountBadge.textContent = '0 Unit';
                    stockCountBadge.classList.remove('hidden');

                    btnMinus.disabled = true;
                    btnPlus.disabled = true;
                    btnAddToCart.disabled = true;
                    btnBuyNow.disabled = true;
                } else if (stock <= minAlert) {
                    stockNoticeBox.className = 'p-3.5 rounded-xl text-xs font-medium border flex items-center justify-between bg-amber-50 border-amber-200 text-amber-900 animate-pulse';
                    stockNoticeText.innerHTML = `⚠️ <strong>Stok Menipis!</strong> Hanya tersisa <strong>${stock} unit</strong> untuk warna ${color} (${size}). Pesan sekarang sebelum kehabisan!`;
                    stockCountBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500 text-slate-900';
                    stockCountBadge.textContent = `Sisa ${stock} Unit`;
                    stockCountBadge.classList.remove('hidden');

                    btnMinus.disabled = false;
                    btnPlus.disabled = (stock <= 1);
                    btnAddToCart.disabled = false;
                    btnBuyNow.disabled = false;
                } else {
                    stockNoticeBox.className = 'p-3.5 rounded-xl text-xs font-medium border flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-900';
                    stockNoticeText.innerHTML = `✓ <strong>Stok Tersedia!</strong> Stok saat ini: <strong>${stock} unit</strong> siap dikirim.`;
                    stockCountBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white';
                    stockCountBadge.textContent = `${stock} Unit Ready`;
                    stockCountBadge.classList.remove('hidden');

                    btnMinus.disabled = false;
                    btnPlus.disabled = (stock <= 1);
                    btnAddToCart.disabled = false;
                    btnBuyNow.disabled = false;
                }
            });
        });

        // Quantity Stepper logic
        btnMinus.addEventListener('click', function () {
            let val = parseInt(inputQuantity.value, 10) || 1;
            if (val > 1) {
                val--;
                inputQuantity.value = val;
            }
            btnPlus.disabled = (val >= currentStock);
        });

        btnPlus.addEventListener('click', function () {
            let val = parseInt(inputQuantity.value, 10) || 1;
            if (val < currentStock) {
                val++;
                inputQuantity.value = val;
            }
            btnPlus.disabled = (val >= currentStock);
        });

        // Buy Now Button logic (Adds to cart and redirects to checkout)
        btnBuyNow.addEventListener('click', function () {
            if (!selectedVariantIdInput.value) {
                alert('Silakan pilih varian warna & ukuran terlebih dahulu.');
                return;
            }

            // Create temporary hidden input or change form destination
            const buyNowInput = document.createElement('input');
            buyNowInput.type = 'hidden';
            buyNowInput.name = 'buy_now';
            buyNowInput.value = '1';
            orderForm.appendChild(buyNowInput);

            orderForm.submit();
        });

        // Auto-select first available variant
        const firstAvailable = document.querySelector('.variant-option-btn:not([disabled])');
        if (firstAvailable) {
            firstAvailable.click();
        }
    });
</script>
@endpush

