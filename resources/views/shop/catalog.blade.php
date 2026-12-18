@extends('layouts.app')

@section('title', 'Katalog Produk Pakaian & Brand Lokal - Ailaa Shop')

@section('content')
<div class="bg-sage-900 text-white py-10 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold">Katalog Produk</h1>
        <p class="text-xs sm:text-sm text-sage-200 mt-1">Telusuri ragam koleksi pakaian brand lokal pilihan dan produk eksklusif berkualitas tinggi.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Filters -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-28 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center justify-between">
                        <span>Filter Produk</span>
                        @if(request()->hasAny(['category', 'search', 'brand_sendiri', 'sort']))
                            <a href="{{ route('shop.catalog') }}" class="text-[11px] font-semibold text-rose-600 hover:underline">Reset</a>
                        @endif
                    </h3>
                </div>

                <form action="{{ route('shop.catalog') }}" method="GET" class="space-y-6">
                    <!-- Search Input -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">Pencarian Kata Kunci</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau model..." class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        </div>
                    </div>

                    <!-- Brand Sendiri Filter -->
                    <div class="pt-2 border-t border-gray-100">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="brand_sendiri" value="1" {{ request('brand_sendiri') ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-sage-700 focus:ring-sage-600 w-4 h-4">
                            <span class="text-xs font-bold text-amber-900 bg-amber-100 px-2 py-0.5 rounded-full">🌟 Khusus Brand Sendiri</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mt-1 pl-6">Hanya tampilkan produk brand lokal & busana produksi Ailaa Shop.</p>
                    </div>

                    <!-- Category Filter -->
                    <div class="pt-2 border-t border-gray-100">
                        <label class="block text-xs font-bold text-gray-700 mb-2">Kategori</label>
                        <div class="space-y-1.5">
                            <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()" class="text-sage-700 focus:ring-sage-600">
                                <span>Semua Kategori</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'checked' : '' }} onchange="this.form.submit()" class="text-sage-700 focus:ring-sage-600">
                                    <span>{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sort Filter -->
                    <div class="pt-2 border-t border-gray-100">
                        <label class="block text-xs font-bold text-gray-700 mb-2">Urutkan</label>
                        <select name="sort" onchange="this.form.submit()" class="w-full text-xs py-2 px-3 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-sage-600">
                            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                            <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                            <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama Produk: A - Z</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-semibold text-xs shadow-sm transition">
                        Terapkan Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- Products Grid Container -->
        <div class="lg:col-span-3">
            
            <!-- Filter active pills & Total count -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 mb-6 border-b border-gray-200 gap-2">
                <div class="text-xs text-gray-500">
                    Menampilkan <span class="font-bold text-gray-900">{{ $products->total() }}</span> produk ditemukan
                </div>
                
                @if(request('category') || request('search') || request('brand_sendiri'))
                    <div class="flex flex-wrap items-center gap-2">
                        @if(request('category'))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-sage-100 text-sage-800 text-xs font-medium">
                                Kategori: {{ request('category') }}
                                <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="hover:text-rose-600">&times;</a>
                            </span>
                        @endif
                        @if(request('brand_sendiri'))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold">
                                Brand Sendiri
                                <a href="{{ request()->fullUrlWithQuery(['brand_sendiri' => null]) }}" class="hover:text-rose-600">&times;</a>
                            </span>
                        @endif
                        @if(request('search'))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
                                "{{ request('search') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="hover:text-rose-600">&times;</a>
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-base mb-1">Produk Tidak Ditemukan</h3>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto mb-6">Maaf, kami tidak dapat menemukan produk yang sesuai dengan filter pencarian Anda.</p>
                    <a href="{{ route('shop.catalog') }}" class="px-5 py-2.5 rounded-full bg-sage-700 text-white font-semibold text-xs hover:bg-sage-800 transition">Lihat Semua Produk</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $prod)
                        @php
                            $totStock = $prod->total_stock;
                            $isLow = $totStock <= $prod->min_stock_alert;
                        @endphp
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden group">
                            <div class="relative aspect-[4/5] bg-gray-100 overflow-hidden">
                                <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                
                                <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
                                    @if($prod->is_brand_sendiri)
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-sm">
                                            Brand Sendiri
                                        </span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded-full bg-black/60 text-white text-[9px] font-medium backdrop-blur-md">
                                        {{ $prod->category->name }}
                                    </span>
                                </div>

                                <div class="absolute top-2.5 right-2.5">
                                    @if($totStock <= 0)
                                        <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-bold shadow-sm">Habis</span>
                                    @elseif($isLow)
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-bold shadow-sm">Sisa {{ $totStock }} Unit</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow-sm">Tersedia</span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-sm text-gray-900 group-hover:text-sage-700 transition line-clamp-2">
                                        <a href="{{ route('shop.product', $prod->slug) }}">{{ $prod->name }}</a>
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $prod->description }}</p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-gray-100">
                                    <div class="text-[11px] text-gray-500 mb-2">
                                        {{ $prod->variants->count() }} varian (Ukuran/Warna)
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-base font-extrabold text-sage-800">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                        <a href="{{ route('shop.product', $prod->slug) }}" class="px-3.5 py-1.5 rounded-xl bg-sage-50 text-sage-800 hover:bg-sage-700 hover:text-white transition text-xs font-bold">
                                            Pilih Varian
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif

        </div>

    </div>
</div>
@endsection

