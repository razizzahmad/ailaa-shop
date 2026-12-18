@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Manajemen Toko')
@section('page_subtitle', 'Pantau metrik penjualan, stok kritis produk brand lokal, dan pesanan terbaru')

@section('content')
<div class="space-y-8">
    
    <!-- KPI Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Omset -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Omset Penjualan</span>
                <span class="text-2xl font-black text-slate-900 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                <span class="text-[11px] text-emerald-600 font-semibold mt-1 inline-flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> Dari pesanan terkonfirmasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-rupiah-sign"></i>
            </div>
        </div>

        <!-- Total Pesanan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pesanan Masuk</span>
                <span class="text-2xl font-black text-slate-900 block">{{ $totalOrders }} Pesanan</span>
                <span class="text-[11px] text-amber-600 font-semibold mt-1 inline-flex items-center gap-1">
                    <i class="fa-solid fa-clock"></i> {{ $pendingOrders }} menunggu diproses
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <!-- Produk & Varian -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Katalog Aktif</span>
                <span class="text-2xl font-black text-slate-900 block">{{ $totalProducts }} Produk</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 block">
                    {{ $totalVariants }} varian ukuran & warna
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-shirt"></i>
            </div>
        </div>

        <!-- Peringatan Stok Menipis -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Peringatan Stok Brand Lokal</span>
                <span class="text-2xl font-black text-rose-600 block">{{ $brandSendiriLowStock->count() }} Varian</span>
                <span class="text-[11px] text-rose-600 font-semibold mt-1 inline-flex items-center gap-1">
                    <i class="fa-solid fa-bell"></i> Perlu produksi ulang!
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>

    </div>

    <!-- NOTIFIKASI KHUSUS STOK MENIPIS BRAND LOKAL BRAND SENDIRI -->
    <div class="bg-gradient-to-r from-rose-900 via-rose-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute right-0 top-0 bottom-0 w-1/3 opacity-10 bg-[radial-gradient(#ffffff_2px,transparent_2px)] [background-size:16px_16px]"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-rose-700/60 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/30 border border-rose-400/40 flex items-center justify-center text-2xl text-amber-300">
                        <i class="fa-solid fa-bell-concierge animate-bounce"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-black uppercase tracking-wider">
                                Sistem Peringatan Produksi
                            </span>
                            <span class="text-xs text-rose-200">Inventori Brand Sendiri</span>
                        </div>
                        <h2 class="text-xl font-bold text-white mt-1">Notifikasi Stok Menipis Produk Brand Lokal Ailaa Signature</h2>
                    </div>
                </div>

                <a href="{{ route('admin.inventory.index', ['status' => 'brand_mukena']) }}" class="px-5 py-2.5 rounded-xl bg-white text-rose-900 font-bold text-xs hover:bg-rose-50 transition shadow-md flex items-center gap-2">
                    <span>Lihat Semua Stok Kritis</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- List of Low-Stock Brand Sendiri Variants -->
            <div class="mt-6">
                @if($brandSendiriLowStock->isEmpty())
                    <div class="p-6 rounded-2xl bg-rose-950/40 border border-rose-700/50 text-center">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-2xl mb-2"></i>
                        <p class="text-xs text-rose-100 font-medium">Seluruh varian brand lokal dan produk brand sendiri saat ini memiliki stok aman di atas ambang batas produksi.</p>
                    </div>
                @else
                    <p class="text-xs text-rose-200 mb-4">
                        Terdapat <strong>{{ $brandSendiriLowStock->count() }} varian</strong> di bawah ambang batas minimal. Harap koordinasikan jadwal potong kain dan jahit ke konveksi untuk restock:
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($brandSendiriLowStock->take(6) as $variant)
                            <div class="bg-slate-900/90 border border-rose-500/40 rounded-2xl p-4 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between text-[11px] mb-1.5">
                                        <span class="text-amber-300 font-mono font-bold">{{ $variant->sku }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/30 text-rose-200 border border-rose-500/40">
                                            Ambang Min: {{ $variant->product->min_stock_alert }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-white text-xs line-clamp-1">{{ $variant->product->name }}</h4>
                                    <div class="flex items-center gap-2 text-xs text-slate-300 mt-1">
                                        <span class="w-2.5 h-2.5 rounded-full border border-slate-600" style="background-color: {{ $variant->color_hex }}"></span>
                                        <span>Warna: <strong>{{ $variant->color }}</strong></span>
                                        <span>•</span>
                                        <span>Ukuran: <strong>{{ $variant->size }}</strong></span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block">Sisa Stok:</span>
                                        <span class="text-lg font-black {{ $variant->stock <= 2 ? 'text-rose-400 animate-pulse' : 'text-amber-300' }}">
                                            {{ $variant->stock }} Unit
                                        </span>
                                    </div>
                                    <button type="button" onclick="openRestockModal('{{ $variant->id }}', '{{ addslashes($variant->product->name) }}', '{{ $variant->color }}', '{{ $variant->size }}', {{ $variant->stock }})" class="px-3 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold transition flex items-center gap-1 shadow-sm">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Restock Cepat</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Two Columns: Recent Orders & Best Sellers -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-slate-700"></i>
                    <h3 class="text-sm font-bold text-slate-900">Pesanan Masuk Terbaru</h3>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-sage-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-100">
                            <th class="pb-3 font-semibold">No. Order</th>
                            <th class="pb-3 font-semibold">Pembeli</th>
                            <th class="pb-3 font-semibold">Total</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3 font-mono font-bold text-slate-900">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-sage-700">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="py-3">
                                    <div class="font-semibold text-slate-900">{{ $order->customer_name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->customer_phone }}</div>
                                </td>
                                <td class="py-3 font-bold text-slate-900">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $order->status_badge_class }}">
                                        {{ $order->order_status }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-sage-700 hover:text-white transition">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Best-Selling Products (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-fire text-amber-500"></i>
                    <h3 class="text-sm font-bold text-slate-900">Produk Terlaris (Top Seller)</h3>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-sage-700 hover:underline">
                    Laporan Lengkap &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @foreach($bestSellers as $idx => $seller)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/60 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full {{ $idx === 0 ? 'bg-amber-400 text-slate-950' : 'bg-slate-200 text-slate-700' }} font-bold text-xs flex items-center justify-center flex-shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="max-w-[180px]">
                                <h4 class="font-bold text-xs text-slate-900 truncate">{{ $seller->product->name }}</h4>
                                <span class="text-[10px] text-slate-400 block">{{ $seller->product->category->name }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-xs text-slate-900 block">{{ $seller->total_sold }} pcs terjual</span>
                            <span class="text-[10px] text-emerald-600 font-semibold">Rp {{ number_format($seller->total_sales, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

<!-- Quick Restock Modal (Popup) -->
<div id="restockModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-boxes-packing text-sage-700"></i>
                <span>Restock Hasil Produksi Ulang</span>
            </h3>
            <button type="button" onclick="closeRestockModal()" class="text-slate-400 hover:text-slate-700">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('admin.inventory.restock') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="variant_id" id="modalVariantId" value="">

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                <div class="font-bold text-slate-900" id="modalProductName">Nama Produk</div>
                <div class="text-slate-500 mt-0.5" id="modalVariantDetail">Warna - Ukuran</div>
                <div class="text-xs font-bold text-slate-700 mt-2">
                    Stok Saat Ini: <span id="modalCurrentStock" class="text-rose-600">0</span> unit
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Penambahan Stok</label>
                <select name="type" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                    <option value="restock">Restock Produksi Baru (Konveksi)</option>
                    <option value="adjustment">Penyesuaian Manual (Koreksi Opname)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Tambahan Stok (Unit)</label>
                <input type="number" name="quantity" value="20" min="1" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Restock</label>
                <input type="text" name="notes" placeholder="Contoh: Batch jahit brand lokal selesai 20 pcs" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200">
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="button" onclick="closeRestockModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md">
                    Simpan Penambahan Stok
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRestockModal(variantId, productName, color, size, currentStock) {
        document.getElementById('modalVariantId').value = variantId;
        document.getElementById('modalProductName').textContent = productName;
        document.getElementById('modalVariantDetail').textContent = `Warna: ${color} | Ukuran: ${size}`;
        document.getElementById('modalCurrentStock').textContent = currentStock;
        document.getElementById('restockModal').classList.remove('hidden');
    }

    function closeRestockModal() {
        document.getElementById('restockModal').classList.add('hidden');
    }
</script>
@endpush
@endsection

