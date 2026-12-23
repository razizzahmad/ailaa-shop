@extends('layouts.app')

@section('title', 'Ailaa Shop - Koleksi Pakaian Brand Lokal Eksklusif')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-sage-900 via-sage-800 to-slate-900 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:16px_16px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold text-amber-300">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    <span>Fashion Brand Lokal Pilihan Modern</span>
                </div>

                <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white leading-tight">
                    Gaya Pakaian Brand Lokal dalam Sentuhan <span class="text-amber-300 italic">Eksklusif</span>
                </h1>

                <p class="text-base sm:text-lg text-sage-100 max-w-2xl leading-relaxed">
                    Koleksi pakaian brand lokal produksi sendiri dengan bahan pilihan yang jatuh, ekstra lembut, dan nyaman dipakai sehari-hari. Data alamat & transaksi Anda terlindungi aman melalui akun pembeli.
                </p>

                <div class="flex flex-col sm:flex-row items-center gap-4 pt-4 justify-center lg:justify-start">
                    <a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-sm shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-sparkles"></i>
                        <span>Koleksi Eksklusif Brand Lokal</span>
                    </a>
                    <a href="{{ route('shop.catalog') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/30 font-semibold text-sm backdrop-blur-md transition flex items-center justify-center gap-2">
                        <span>Lihat Semua Produk</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Fast Features -->
                <div class="grid grid-cols-3 gap-4 pt-8 border-t border-white/10 text-left">
                    <div>
                        <div class="text-amber-300 font-bold text-lg sm:text-xl">100% Asli</div>
                        <div class="text-xs text-sage-200">Produksi Brand Sendiri</div>
                    </div>
                    <div>
                        <div class="text-amber-300 font-bold text-lg sm:text-xl">Data Aman</div>
                        <div class="text-xs text-sage-200">Alamat & Rekening Terlindungi</div>
                    </div>
                    <div>
                        <div class="text-amber-300 font-bold text-lg sm:text-xl">Stok Akurat</div>
                        <div class="text-xs text-sage-200">Tersinkron Real-time</div>
                    </div>
                </div>
            </div>

            <!-- Hero Image Showcase -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-sm lg:max-w-none">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/20 aspect-[4/5]">
                        <img src="{{ asset('storage/products/atasan-wanita-sage-floral.jpg') }}" alt="Atasan Wanita Katun Sage Motif Floral" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 text-white">
                            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/90 text-[11px] font-bold uppercase tracking-wider mb-2">Signature Brand</span>
                            <h3 class="font-serif-luxury text-xl font-bold">Atasan Wanita Katun Sage Floral</h3>
                            <p class="text-xs text-slate-200 mt-1">Bahan katun pilihan yang adem & desain floral klasik untuk gaya harian.</p>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-amber-300 font-bold text-lg">Rp 40.000</span>
                                <a href="{{ route('shop.product', 'atasan-wanita-katun-sage-motif-floral') }}" class="px-4 py-1.5 rounded-full bg-white text-slate-900 text-xs font-bold hover:bg-sage-100 transition">Beli Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Category Chips / Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 text-center sm:text-left">Telusuri Berdasarkan Kategori</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('shop.catalog', ['category' => $cat->slug]) }}" class="group flex flex-col items-center p-4 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-sage-50 hover:border-sage-200 transition duration-300 text-center">
                    <div class="w-14 h-14 rounded-full overflow-hidden mb-3 border-2 border-white shadow-sm group-hover:scale-105 transition">
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                    </div>
                    <span class="text-xs font-bold text-gray-800 group-hover:text-sage-800 transition line-clamp-1">{{ $cat->name }}</span>
                    <span class="text-[10px] text-gray-500 mt-0.5">{{ $cat->products_count }} Produk</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Section: Brand Lokal Brand Sendiri -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold mb-2">
                <i class="fa-solid fa-crown text-amber-600"></i>
                <span>Eksklusif Koleksi Brand Lokal</span>
            </div>
            <h2 class="font-serif-luxury text-3xl font-bold text-gray-900">Brand Sendiri Ailaa Signature</h2>
            <p class="text-sm text-gray-600 mt-1">Produk rancangan asli Ailaa Shop dengan stok terkelola langsung dari konveksi mandiri.</p>
        </div>
        <a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="text-sm font-bold text-sage-700 hover:text-sage-800 flex items-center gap-1 group">
            <span>Lihat Semua Koleksi Brand Lokal</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
        </a>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($brandSendiriProducts as $product)
            @php
                $totalStock = $product->total_stock;
                $isLow = $totalStock <= $product->min_stock_alert;
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition duration-300 flex flex-col overflow-hidden group">
                <!-- Image Container -->
                <div class="relative aspect-[4/5] bg-gray-100 overflow-hidden">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    
                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                        <span class="px-2.5 py-1 rounded-full bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-certificate"></i> Brand Sendiri
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white text-[10px] font-medium shadow-sm">
                            {{ $product->category->name }}
                        </span>
                    </div>

                    <!-- Stock Status Badge -->
                    <div class="absolute top-3 right-3">
                        @if($totalStock <= 0)
                            <span class="px-2.5 py-1 rounded-full bg-rose-600 text-white text-[10px] font-bold shadow-sm">
                                Stok Habis
                            </span>
                        @elseif($isLow)
                            <span class="px-2.5 py-1 rounded-full bg-amber-500 text-white text-[10px] font-bold shadow-sm animate-pulse">
                                Sisa {{ $totalStock }} Unit!
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow-sm">
                                Stok Tersedia
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Product Body -->
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-[11px] text-gray-500 mb-1 font-mono">SKU: {{ $product->sku }}</div>
                        <h3 class="font-bold text-gray-900 group-hover:text-sage-700 transition text-base line-clamp-1">
                            <a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Variants Preview -->
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                            <span>Varian Pilihan:</span>
                            <span class="font-semibold text-gray-700">{{ $product->variants->count() }} Pilihan Warna/Ukuran</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            @foreach($product->variants->take(4) as $v)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-gray-50 border border-gray-200 text-[10px] text-gray-700">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $v->color_hex }}"></span>
                                    <span>{{ $v->color }}</span>
                                </span>
                            @endforeach
                            @if($product->variants->count() > 4)
                                <span class="px-1.5 py-0.5 rounded bg-gray-100 text-[10px] text-gray-600 font-medium">+{{ $product->variants->count() - 4 }}</span>
                            @endif
                        </div>

                        <!-- Price and CTA -->
                        <div class="flex items-center justify-between mt-2">
                            <div>
                                <span class="text-[10px] text-gray-400 block">Harga</span>
                                <span class="text-lg font-extrabold text-sage-800">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('shop.product', $product->slug) }}" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-semibold text-xs shadow-sm transition flex items-center gap-1.5">
                                <span>Pilih Varian</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Latest Products Collection -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="font-serif-luxury text-3xl font-bold text-gray-900">Koleksi Busana Terbaru</h2>
            <p class="text-sm text-gray-600 mt-1">Pilihan pakaian kasual, formal, dan koleksi terbaru untuk melengkapi gaya harian Anda.</p>
        </div>
        <a href="{{ route('shop.catalog') }}" class="text-sm font-bold text-sage-700 hover:text-sage-800 hidden sm:flex items-center gap-1">
            <span>Lihat Semua Katalog</span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($latestProducts as $prod)
            @php
                $totStock = $prod->total_stock;
            @endphp
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden group">
                <div class="relative aspect-square bg-gray-100 overflow-hidden">
                    <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @if($prod->is_brand_sendiri)
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 text-[9px] font-black uppercase">Brand Sendiri</span>
                    @endif
                    <div class="absolute bottom-2 right-2">
                        @if($totStock <= 0)
                            <span class="px-2 py-0.5 rounded bg-rose-600 text-white text-[9px] font-bold">Habis</span>
                        @elseif($totStock <= $prod->min_stock_alert)
                            <span class="px-2 py-0.5 rounded bg-amber-500 text-white text-[9px] font-bold">Sisa {{ $totStock }}</span>
                        @endif
                    </div>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] text-gray-400 block mb-0.5">{{ $prod->category->name }}</span>
                        <h4 class="font-semibold text-xs sm:text-sm text-gray-900 group-hover:text-sage-700 transition line-clamp-2">
                            <a href="{{ route('shop.product', $prod->slug) }}">{{ $prod->name }}</a>
                        </h4>
                    </div>
                    <div class="mt-3 pt-2 border-t border-gray-100 flex items-center justify-between">
                        <span class="font-bold text-sm text-sage-800">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                        <a href="{{ route('shop.product', $prod->slug) }}" class="p-2 rounded-lg bg-sage-50 text-sage-700 hover:bg-sage-100 transition" title="Lihat Produk">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 text-center sm:hidden">
        <a href="{{ route('shop.catalog') }}" class="inline-block px-6 py-2.5 rounded-full bg-sage-700 text-white font-semibold text-xs">Lihat Semua Katalog</a>
    </div>
</section>

<!-- Values / Trust Section -->
<section class="bg-white border-t border-b border-gray-100 py-16 mt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6 rounded-2xl bg-[#faf9f6] border border-gray-100">
                <div class="w-12 h-12 rounded-full bg-sage-100 text-sage-800 flex items-center justify-center mx-auto mb-4 text-xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-1">Akun & Data Terlindungi</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Data alamat pengiriman, nomor rekening, dan riwayat pesanan tersimpan aman di akun pembeli dengan akses berbasis peran.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-[#faf9f6] border border-gray-100">
                <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center mx-auto mb-4 text-xl">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-1">Manajemen Stok Terintegrasi</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Stok varian ukuran & warna terhubung otomatis dengan sistem inventori dan langsung memberi peringatan bila stok brand lokal menipis.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-[#faf9f6] border border-gray-100">
                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mx-auto mb-4 text-xl">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-1">Kualitas Brand Lokal Asli</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Kurasi koleksi fashion pilihan (atasan katun, blazer elegan, kemeja, hingga kaos kasual) yang nyaman, rapi, dan awet dipakai sehari-hari.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

