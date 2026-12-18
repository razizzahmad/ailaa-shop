@extends('layouts.app')

@section('title', 'Keranjang Belanja - Ailaa Shop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-200">
        <div>
            <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
            <p class="text-xs text-gray-500 mt-1">Belanja mudah & cepat tanpa harus registrasi atau login akun.</p>
        </div>
        @if(!empty($cartItems))
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua barang di keranjang?')">
                @csrf
                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 flex items-center gap-1.5 p-2 rounded-lg hover:bg-rose-50 transition">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Kosongkan Keranjang</span>
                </button>
            </form>
        @endif
    </div>

    @if(empty($cartItems))
        <div class="bg-white rounded-3xl border border-gray-100 p-16 text-center shadow-sm">
            <div class="w-20 h-20 rounded-full bg-sage-50 text-sage-600 flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h2 class="font-serif-luxury text-2xl font-bold text-gray-900 mb-2">Keranjang Belanja Masih Kosong</h2>
            <p class="text-xs text-gray-500 max-w-md mx-auto mb-6 leading-relaxed">
                Anda belum memilih produk pakaian atau brand lokal. Silakan telusuri koleksi kami dan masukkan pilihan varian yang Anda sukai.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="px-6 py-3 rounded-full bg-amber-400 text-slate-950 font-bold text-xs shadow-md hover:bg-amber-300 transition">
                    🌟 Lihat Koleksi Brand Lokal
                </a>
                <a href="{{ route('shop.catalog') }}" class="px-6 py-3 rounded-full bg-sage-700 text-white font-semibold text-xs hover:bg-sage-800 transition">
                    Semua Katalog Pakaian
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Items Table / Cards -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 divide-y divide-gray-100">
                @foreach($cartItems as $variantId => $item)
                    <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        
                        <!-- Product Info -->
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-20 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 border border-gray-200">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-gray-900 hover:text-sage-700">
                                    <a href="{{ route('shop.product', $item['slug']) }}">{{ $item['name'] }}</a>
                                </h3>
                                <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium">Ukuran: {{ $item['size'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium">Warna: {{ $item['color'] }}</span>
                                </div>
                                <div class="text-xs font-bold text-sage-800 mt-1">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </div>

                                @if($item['out_of_stock'])
                                    <span class="inline-block px-2 py-0.5 rounded bg-rose-100 text-rose-800 text-[10px] font-bold mt-1">
                                        Stok Varian Ini Habis!
                                    </span>
                                @elseif($item['stock'] <= 5)
                                    <span class="inline-block text-amber-700 text-[10px] font-semibold mt-0.5">
                                        Sisa stok: {{ $item['stock'] }} unit
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Quantity and Actions -->
                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-0 border-gray-100">
                            
                            <!-- Quantity Form -->
                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-gray-200 rounded-lg p-0.5 bg-gray-50">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $variantId }}">
                                <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" {{ $item['quantity'] <= 1 ? 'disabled' : '' }} class="w-7 h-7 rounded bg-white text-gray-600 hover:bg-gray-100 flex items-center justify-center text-xs disabled:opacity-40">
                                    -
                                </button>
                                <span class="w-9 text-center font-bold text-xs">{{ $item['quantity'] }}</span>
                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }} class="w-7 h-7 rounded bg-white text-gray-600 hover:bg-gray-100 flex items-center justify-center text-xs disabled:opacity-40" title="{{ $item['quantity'] >= $item['stock'] ? 'Batas maksimal stok tercapai' : 'Tambah kuantitas' }}">
                                    +
                                </button>
                            </form>

                            <!-- Subtotal for item -->
                            <div class="text-right min-w-[100px]">
                                <div class="text-xs text-gray-400">Subtotal</div>
                                <div class="font-extrabold text-sm text-gray-900">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </div>
                            </div>

                            <!-- Remove item form -->
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $variantId }}">
                                <button type="submit" class="text-gray-400 hover:text-rose-600 p-1.5 transition" title="Hapus dari keranjang">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </form>

                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-28 space-y-6">
                    <h2 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100">Ringkasan Belanja</h2>

                    <div class="space-y-3 text-xs text-gray-600">
                        <div class="flex justify-between items-center">
                            <span>Total Item</span>
                            <span class="font-bold text-gray-900">{{ array_sum(array_column($cartItems, 'quantity')) }} pcs</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-gray-500">
                            <span>Estimasi Ongkos Kirim</span>
                            <span>Dihitung di Checkout</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <div class="flex justify-between items-baseline mb-1">
                            <span class="text-xs font-bold text-gray-700">Total Sementara</span>
                            <span class="text-xl font-black text-sage-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[10px] text-gray-400 leading-normal">Belum termasuk ongkos kirim kurir yang Anda pilih di langkah berikutnya.</p>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ route('checkout.index') }}" class="w-full py-4 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2 text-center">
                        <span>Lanjut ke Checkout</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/60 text-[11px] text-amber-900 flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-amber-600 mt-0.5"></i>
                        <span><strong>Proteksi Akun Pembeli:</strong> Masuk atau daftar akun saat checkout agar alamat pengiriman dan nomor rekening Anda tersimpan aman.</span>
                    </div>

                    <a href="{{ route('shop.catalog') }}" class="block text-center text-xs font-semibold text-sage-700 hover:underline">
                        &larr; Lanjut Belanja Produk Lain
                    </a>
                </div>
            </div>

        </div>
    @endif
</div>
@endsection

