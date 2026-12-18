@extends('layouts.admin')

@section('title', 'Manajemen Inventori & Stok')
@section('page_title', 'Manajemen Inventori & Stok')
@section('page_subtitle', 'Pantau stok real-time varian ukuran & warna serta kelola peringatan produksi ulang')

@section('content')
<div class="space-y-6">

    <!-- Overview Metrics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('admin.inventory.index', ['status' => 'all']) }}" class="p-4 rounded-2xl border transition {{ $currentStatus === 'all' ? 'bg-sage-50 border-sage-500 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <span class="text-[11px] font-bold uppercase text-slate-400 block">Total Varian</span>
            <span class="text-xl font-black text-slate-900 block mt-1">{{ $totalVariants }}</span>
            <span class="text-[10px] text-slate-500">Semua item terdaftar</span>
        </a>

        <a href="{{ route('admin.inventory.index', ['status' => 'brand_mukena']) }}" class="p-4 rounded-2xl border transition {{ $currentStatus === 'brand_mukena' ? 'bg-rose-50 border-rose-500 shadow-sm' : 'bg-white border-slate-200 hover:border-rose-300' }}">
            <span class="text-[11px] font-bold uppercase text-rose-600 block">🌟 Brand Lokal Menipis</span>
            <span class="text-xl font-black text-rose-600 block mt-1">{{ $brandSendiriLowCount }}</span>
            <span class="text-[10px] text-rose-500 font-semibold">Butuh Produksi Ulang</span>
        </a>

        <a href="{{ route('admin.inventory.index', ['status' => 'low']) }}" class="p-4 rounded-2xl border transition {{ $currentStatus === 'low' ? 'bg-amber-50 border-amber-500 shadow-sm' : 'bg-white border-slate-200 hover:border-amber-300' }}">
            <span class="text-[11px] font-bold uppercase text-amber-600 block">⚠️ Semua Stok Menipis</span>
            <span class="text-xl font-black text-amber-600 block mt-1">{{ $lowStockCount }}</span>
            <span class="text-[10px] text-amber-500 font-semibold">&le; Batas Ambang</span>
        </a>

        <a href="{{ route('admin.inventory.index', ['status' => 'out']) }}" class="p-4 rounded-2xl border transition {{ $currentStatus === 'out' ? 'bg-rose-50 border-rose-500 shadow-sm' : 'bg-white border-slate-200 hover:border-rose-300' }}">
            <span class="text-[11px] font-bold uppercase text-slate-400 block">🚨 Stok Habis (0)</span>
            <span class="text-xl font-black text-slate-900 block mt-1">{{ $outOfStockCount }}</span>
            <span class="text-[10px] text-slate-400">Tidak dapat dipesan</span>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        
        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
            <a href="{{ route('admin.inventory.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $currentStatus === 'all' ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.inventory.index', ['status' => 'brand_mukena']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $currentStatus === 'brand_mukena' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                🌟 Peringatan Produk Brand Lokal
            </a>
            <a href="{{ route('admin.inventory.index', ['status' => 'low']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $currentStatus === 'low' ? 'bg-amber-500 text-slate-950' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                Stok Menipis
            </a>
            <a href="{{ route('admin.inventory.index', ['status' => 'safe']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $currentStatus === 'safe' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Stok Aman
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative w-full md:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU, produk, warna..." class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700 transition">
                Cari
            </button>
        </form>

    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">SKU & Produk</th>
                        <th class="py-3.5 px-4">Kategori / Brand</th>
                        <th class="py-3.5 px-4">Varian (Warna & Ukuran)</th>
                        <th class="py-3.5 px-4 text-center">Batas Peringatan</th>
                        <th class="py-3.5 px-4 text-center">Stok Saat Ini</th>
                        <th class="py-3.5 px-4">Status & Rekomendasi</th>
                        <th class="py-3.5 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($variants as $v)
                        @php
                            $threshold = $v->product->min_stock_alert ?? 5;
                            $isLow = $v->stock <= $threshold;
                            $isCritical = $v->stock <= 2;
                            $isOut = $v->stock <= 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ $v->product->is_brand_sendiri && $isLow ? 'bg-rose-50/30' : '' }}">
                            
                            <!-- SKU & Product Name -->
                            <td class="py-3.5 px-4">
                                <span class="font-mono text-[11px] font-bold text-slate-500 block">{{ $v->sku }}</span>
                                <span class="font-bold text-slate-900 text-xs block mt-0.5">{{ $v->product->name }}</span>
                            </td>

                            <!-- Brand & Category -->
                            <td class="py-3.5 px-4">
                                <div class="space-y-1">
                                    <span class="text-slate-600 block text-[11px]">{{ $v->product->category->name }}</span>
                                    @if($v->product->is_brand_sendiri)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[9px] font-black uppercase">
                                            <i class="fa-solid fa-crown text-amber-600"></i> Brand Sendiri
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Variant Details -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border border-slate-300 flex-shrink-0" style="background-color: {{ $v->color_hex }}"></span>
                                    <div>
                                        <div class="font-semibold text-slate-800">{{ $v->color }}</div>
                                        <div class="text-[10px] text-slate-400">Ukuran: <strong class="text-slate-700">{{ $v->size }}</strong></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Min Threshold -->
                            <td class="py-3.5 px-4 text-center font-bold text-slate-500">
                                {{ $threshold }} unit
                            </td>

                            <!-- Current Stock -->
                            <td class="py-3.5 px-4 text-center">
                                @if($isOut)
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-black bg-rose-600 text-white shadow-sm">
                                        0 (Habis)
                                    </span>
                                @elseif($isCritical)
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-black bg-rose-500 text-white shadow-sm animate-pulse">
                                        {{ $v->stock }} Unit!
                                    </span>
                                @elseif($isLow)
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-black bg-amber-500 text-slate-950 shadow-sm">
                                        {{ $v->stock }} Unit
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        {{ $v->stock }} Unit
                                    </span>
                                @endif
                            </td>

                            <!-- Recommendation Status -->
                            <td class="py-3.5 px-4">
                                @if($v->product->is_brand_sendiri && $isLow)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 font-bold text-[11px]">
                                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                                        <span>Rencanakan Produksi Ulang</span>
                                    </span>
                                @elseif($isLow)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-semibold text-[11px]">
                                        <span>Stok Menipis (Segera Restock)</span>
                                    </span>
                                @else
                                    <span class="text-emerald-700 font-medium text-[11px]">
                                        ✓ Stok Aman Mencukupi
                                    </span>
                                @endif
                            </td>

                            <!-- Action Button -->
                            <td class="py-3.5 px-4 text-right">
                                <button type="button" onclick="openRestockModal('{{ $v->id }}', '{{ addslashes($v->product->name) }}', '{{ $v->color }}', '{{ $v->size }}', {{ $v->stock }})" class="px-3 py-1.5 rounded-lg bg-sage-50 text-sage-800 hover:bg-sage-700 hover:text-white font-bold text-xs transition border border-sage-200">
                                    <i class="fa-solid fa-plus text-[10px]"></i> Restock
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-boxes-stacked text-3xl mb-2 block"></i>
                                Tidak ada data varian stok yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $variants->links() }}
        </div>
    </div>

</div>

<!-- Quick Restock Modal -->
<div id="restockModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-boxes-packing text-sage-700"></i>
                <span>Restock / Tambah Stok Inventori</span>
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
                    Stok Saat Ini: <span id="modalCurrentStock" class="text-rose-600 font-extrabold">0</span> unit
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Penambahan</label>
                <select name="type" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                    <option value="restock">Restock Hasil Produksi Ulang (Konveksi)</option>
                    <option value="adjustment">Koreksi Penyesuaian Manual (Stock Opname)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Unit yang Ditambahkan</label>
                <input type="number" name="quantity" value="20" min="1" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Restock / Keterangan Batch</label>
                <input type="text" name="notes" placeholder="Contoh: Selesai jahit batch brand lokal 20 pcs" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200">
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="button" onclick="closeRestockModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md">
                    Simpan & Update Stok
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

