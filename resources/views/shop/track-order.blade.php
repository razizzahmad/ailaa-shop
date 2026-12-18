@extends('layouts.app')

@section('title', 'Lacak Status Pesanan - Ailaa Shop')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center max-w-xl mx-auto mb-10">
        <div class="w-14 h-14 rounded-full bg-sage-100 text-sage-800 flex items-center justify-center mx-auto mb-3 text-2xl shadow-sm">
            <i class="fa-solid fa-truck-fast"></i>
        </div>
        <h1 class="font-serif-luxury text-3xl font-bold text-gray-900 mb-2">Lacak Status Pesanan</h1>
        <p class="text-xs text-gray-500">
            Masukkan Nomor Pesanan (contoh: AIL-20261102-XXXX) dan Nomor WhatsApp/HP yang Anda gunakan saat checkout.
        </p>
    </div>

    <!-- Lookup Form -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8 max-w-xl mx-auto mb-10">
        <form action="{{ route('shop.track') }}" method="GET" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor Pesanan / Order ID</label>
                <div class="relative">
                    <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="AIL-20261102-XXXX" required class="w-full text-xs pl-9 pr-4 py-3 rounded-xl border border-gray-200 uppercase font-mono font-bold focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                    <i class="fa-solid fa-receipt absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp / HP</label>
                <div class="relative">
                    <input type="tel" name="phone" value="{{ request('phone') }}" placeholder="081234567890" required class="w-full text-xs pl-9 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                    <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Lacak Pesanan Saya</span>
            </button>
        </form>
    </div>

    <!-- Lookup Results -->
    @if(request()->filled('order_number'))
        @if($order)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-gray-100 gap-3">
                    <div>
                        <span class="text-[10px] text-gray-400 font-mono block">NOMOR PESANAN</span>
                        <h2 class="font-mono text-xl font-black text-gray-900">{{ $order->order_number }}</h2>
                    </div>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                        {{ $order->status_label }}
                    </span>
                </div>

                <!-- Timeline -->
                <div class="py-4">
                    <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-4">Perkembangan Pengiriman:</h3>
                    <div class="space-y-4 text-xs">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">Pesanan Telah Dibuat & Stok Berkurang</div>
                                <div class="text-[11px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full {{ in_array($order->order_status, ['processing', 'shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-400' }} flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <div>
                                <div class="font-bold {{ in_array($order->order_status, ['processing', 'shipped', 'completed']) ? 'text-gray-900' : 'text-gray-400' }}">
                                    Pesanan Dipacking oleh Tim Butik Ailaa
                                </div>
                                <div class="text-[11px] text-gray-400">Pengecekan kualitas bahan brand lokal & jahitan</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full {{ in_array($order->order_status, ['shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-400' }} flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-truck"></i>
                            </div>
                            <div>
                                <div class="font-bold {{ in_array($order->order_status, ['shipped', 'completed']) ? 'text-gray-900' : 'text-gray-400' }}">
                                    Diserahkan ke Kurir ({{ $order->shipping_courier }})
                                </div>
                                @if($order->tracking_number)
                                    <div class="text-[11px] text-indigo-700 font-mono font-bold mt-0.5">
                                        Nomor Resi: {{ $order->tracking_number }}
                                    </div>
                                @else
                                    <div class="text-[11px] text-gray-400">Nomor resi akan diperbarui setelah kurir melakukan pick-up</div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full {{ $order->order_status === 'completed' ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-400' }} flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>
                            <div>
                                <div class="font-bold {{ $order->order_status === 'completed' ? 'text-gray-900' : 'text-gray-400' }}">
                                    Pesanan Diterima Pembeli
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products in this Order -->
                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-3">Item Pesanan:</h3>
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs py-2 bg-gray-50 px-3 rounded-xl">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $item->product_name }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $item->variant_details }} &times; {{ $item->quantity }} pcs</div>
                                </div>
                                <span class="font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('order.invoice', $order->order_number) }}" class="text-xs font-bold text-sage-700 hover:underline flex items-center gap-1.5">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span>Lihat Halaman Invoice Lengkap</span>
                    </a>

                    <a href="https://wa.me/6282279156932?text=Halo%20Admin,%20saya%20mau%20tanya%20status%20pesanan%20{{ $order->order_number }}" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-500 transition flex items-center gap-1.5">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>Hubungi CS</span>
                    </a>
                </div>

            </div>
        @else
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12 text-center max-w-xl mx-auto">
                <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3 text-2xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-1">Pesanan Tidak Ditemukan</h3>
                <p class="text-xs text-gray-500 max-w-sm mx-auto">
                    Kombinasi Nomor Pesanan "<strong>{{ request('order_number') }}</strong>" dan nomor telepon yang Anda masukkan tidak cocok atau belum terdaftar dalam sistem.
                </p>
            </div>
        @endif
    @endif

</div>
@endsection

