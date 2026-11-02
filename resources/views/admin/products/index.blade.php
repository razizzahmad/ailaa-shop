@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Katalog Produk & Varian')
@section('page_subtitle', 'Daftar seluruh pakaian, mukena brand sendiri, dan varian ukuran/warna')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        
        <!-- Search & Filter -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau SKU..." class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>

            <select name="category_id" onchange="this.form.submit()" class="text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <label class="flex items-center gap-1.5 text-xs font-semibold text-amber-900 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200 cursor-pointer">
                <input type="checkbox" name="brand_sendiri" value="1" {{ request('brand_sendiri') ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-amber-600">
                <span>Khusus Brand Sendiri</span>
            </label>
        </form>

        <!-- Add Button -->
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>

    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Batas Peringatan</th>
                        <th class="py-3.5 px-4 text-center">Total Stok</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Varian</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        @php
                            $totalStock = $product->total_stock;
                            $isLow = $totalStock <= $product->min_stock_alert;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-14 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-xs">{{ $product->name }}</div>
                                        <div class="font-mono text-[10px] text-slate-400 mt-0.5">SKU: {{ $product->sku }}</div>
                                        @if($product->is_brand_sendiri)
                                            <span class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[9px] font-black uppercase mt-1">
                                                🌟 Brand Sendiri
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-slate-600 font-medium">
                                {{ $product->category->name }}
                            </td>

                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-semibold text-slate-500">
                                {{ $product->min_stock_alert }} unit
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                @if($totalStock <= 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white">Habis</span>
                                @elseif($isLow)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-slate-950 animate-pulse">
                                        {{ $totalStock }} Unit (Menipis)
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        {{ $totalStock }} Unit
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-center font-bold text-slate-700">
                                {{ $product->variants_count }} Varian
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('shop.product', $product->slug) }}" target="_blank" class="p-2 rounded-lg bg-slate-100 text-slate-600 hover:text-slate-900" title="Pratinjau Toko">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100" title="Edit Produk">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini beserta seluruh varian inventori terkait?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100" title="Hapus Produk">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Belum ada data produk pakaian yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
