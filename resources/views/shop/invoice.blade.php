@extends('layouts.app')

@section('title', 'Invoice Pesanan #' . $order->order_number . ' - Ailaa Shop')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Success Banner -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 mb-8 text-center">
        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner">
            <i class="fa-solid fa-check"></i>
        </div>
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold mb-2">
            Pesanan Berhasil Tercatat & Stok Terpotong Otomatis
        </span>
        <h1 class="font-serif-luxury text-3xl font-bold text-gray-900 mb-1">Terima Kasih, {{ $order->customer_name }}!</h1>
        <p class="text-xs text-gray-500 max-w-md mx-auto">
            Nomor Pesanan Anda adalah <span class="font-mono font-bold text-gray-900 bg-gray-100 px-2 py-0.5 rounded">{{ $order->order_number }}</span>. Simpan nomor ini untuk melacak pengiriman Anda sewaktu-waktu.
        </p>

        <!-- Status Timeline -->
        <div class="mt-8 pt-6 border-t border-gray-100">
            <div class="flex items-center justify-between max-w-xl mx-auto text-center relative">
                <!-- Line background -->
                <div class="absolute left-6 right-6 top-4 h-0.5 bg-gray-200 -z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full {{ in_array($order->order_status, ['pending', 'processing', 'shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold shadow-sm">
                        1
                    </div>
                    <span class="text-[11px] font-bold text-gray-800 mt-2">Dipesan</span>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full {{ in_array($order->order_status, ['processing', 'shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold shadow-sm">
                        2
                    </div>
                    <span class="text-[11px] font-bold text-gray-800 mt-2">Diproses</span>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full {{ in_array($order->order_status, ['shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold shadow-sm">
                        3
                    </div>
                    <span class="text-[11px] font-bold text-gray-800 mt-2">Dikirim</span>
                </div>

                <!-- Step 4 -->
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full {{ $order->order_status === 'completed' ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold shadow-sm">
                        4
                    </div>
                    <span class="text-[11px] font-bold text-gray-800 mt-2">Selesai</span>
                </div>
            </div>

            <div class="mt-4">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                    Status Pesanan Saat Ini: {{ $order->status_label }}
                </span>
            </div>
        </div>
    </div>

    <!-- Payment & Invoice Content -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Payment Instructions -->
        <div class="md:col-span-6 space-y-6">
            
            <!-- Payment Instruction Card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h2 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Instruksi Pembayaran</h2>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $order->payment_status === 'paid' ? 'LUNAS / DITERIMA' : 'BELUM DIBAYAR' }}
                    </span>
                </div>

                @if($order->payment_method === 'bank_transfer')
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Silakan transfer nominal pas <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> ke salah satu rekening resmi butik Ailaa Shop berikut:
                    </p>

                    <div class="space-y-3">
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-gray-500 uppercase block">Bank Central Asia (BCA)</span>
                                <span class="font-mono text-sm font-extrabold text-gray-900">829-102-9100</span>
                                <span class="text-[10px] text-gray-500 block">a.n Ailaa Shop Official</span>
                            </div>
                            <button onclick="navigator.clipboard.writeText('8291029100'); alert('Nomor rekening BCA berhasil disalin!');" class="p-2 rounded-lg bg-white border border-gray-200 text-xs text-gray-600 hover:text-sage-700 hover:bg-gray-50" title="Salin Rekening">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>

                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-gray-500 uppercase block">Bank Syariah Indonesia (BSI)</span>
                                <span class="font-mono text-sm font-extrabold text-gray-900">719-002-8812</span>
                                <span class="text-[10px] text-gray-500 block">a.n Ailaa Butik Busana</span>
                            </div>
                            <button onclick="navigator.clipboard.writeText('7190028812'); alert('Nomor rekening BSI berhasil disalin!');" class="p-2 rounded-lg bg-white border border-gray-200 text-xs text-gray-600 hover:text-sage-700 hover:bg-gray-50" title="Salin Rekening">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>

                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-gray-500 uppercase block">Bank Mandiri</span>
                                <span class="font-mono text-sm font-extrabold text-gray-900">137-00-1928-1122</span>
                                <span class="text-[10px] text-gray-500 block">a.n Ailaa Shop Official</span>
                            </div>
                            <button onclick="navigator.clipboard.writeText('1370019281122'); alert('Nomor rekening Mandiri berhasil disalin!');" class="p-2 rounded-lg bg-white border border-gray-200 text-xs text-gray-600 hover:text-sage-700 hover:bg-gray-50" title="Salin Rekening">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                @elseif($order->payment_method === 'qris')
                    <div class="text-center space-y-3">
                        <p class="text-xs text-gray-600">Scan QRIS menggunakan Gopay, OVO, Dana, ShopeePay, atau m-Banking:</p>
                        
                        <!-- Visual QR Code Mockup -->
                        <div class="w-48 h-48 mx-auto bg-white p-3 rounded-2xl border-2 border-gray-900 shadow-md flex flex-col items-center justify-center">
                            <i class="fa-solid fa-qrcode text-8xl text-gray-900"></i>
                            <span class="text-[10px] font-bold mt-2 text-gray-700 tracking-wider">NMID: ID1029182910</span>
                        </div>
                        <div class="text-xs font-bold text-gray-900">Ailaa Shop Official Store</div>
                    </div>

                @else
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900 space-y-2">
                        <div class="font-bold flex items-center gap-2">
                            <i class="fa-solid fa-truck"></i>
                            <span>Metode COD (Bayar di Tempat) Terpilih</span>
                        </div>
                        <p>Pesanan Anda akan disiapkan dan dikirimkan ke alamat tujuan. Siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> untuk diserahkan kepada kurir pengantar.</p>
                    </div>
                @endif

                <!-- Upload Proof of Transfer -->
                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-xs font-bold text-gray-900 mb-2">Unggah Bukti Transfer (Opsional):</h3>
                    
                    @if($order->payment_proof)
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-file-image text-emerald-600"></i>
                                    <span>Bukti transfer sudah berhasil diunggah.</span>
                                </div>
                                <a href="{{ $order->payment_proof_url }}" download="bukti-{{ $order->order_number }}.jpg" class="text-[11px] font-bold text-emerald-700 underline">Unduh Foto</a>
                            </div>
                            <div class="rounded-lg overflow-hidden border border-emerald-200 bg-white p-1">
                                <img src="{{ $order->payment_proof_url }}" alt="Bukti Pembayaran" class="w-full max-h-56 object-contain rounded">
                            </div>
                        </div>
                    @else
                        <form action="{{ route('order.uploadProof', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <input type="file" name="payment_proof" accept="image/*" required class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sage-50 file:text-sage-700 hover:file:bg-sage-100 cursor-pointer">
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-semibold text-xs transition">
                                Upload Bukti Pembayaran
                            </button>
                        </form>
                    @endif
                </div>

                <!-- WhatsApp Confirmation Link -->
                @php
                    $waText = urlencode("Halo Admin Ailaa Shop, saya ingin konfirmasi pesanan:\n\nNomor Pesanan: {$order->order_number}\nNama: {$order->customer_name}\nTotal: Rp " . number_format($order->total_amount, 0, ',', '.') . "\nMetode: {$order->payment_method_label}\n\nMohon dicek dan diproses ya min, terima kasih!");
                @endphp
                <div class="pt-2">
                    <a href="https://wa.me/6282279156932?text={{ $waText }}" target="_blank" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Konfirmasi Langsung via WhatsApp</span>
                    </a>
                </div>

            </div>

        </div>

        <!-- Right: Order Details Invoice Table -->
        <div class="md:col-span-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <span class="font-serif-luxury font-bold text-base text-gray-900">Rincian Invoice</span>
                <span class="text-xs text-gray-400 font-mono">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
            </div>

            <!-- Customer Shipping Info -->
            <div class="space-y-2 text-xs text-gray-600 bg-gray-50 p-4 rounded-xl">
                <div><span class="text-gray-400">Penerima:</span> <strong class="text-gray-900">{{ $order->customer_name }}</strong> ({{ $order->customer_phone }})</div>
                <div><span class="text-gray-400">Alamat Kirim:</span> <span class="text-gray-800">{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->postal_code }}</span></div>
                <div><span class="text-gray-400">Ekspedisi:</span> <strong class="text-gray-900">{{ $order->shipping_courier }}</strong></div>
                @if($order->tracking_number)
                    <div><span class="text-gray-400">No. Resi:</span> <span class="font-mono font-bold text-indigo-700">{{ $order->tracking_number }}</span></div>
                @endif
                @if($order->notes)
                    <div><span class="text-gray-400">Catatan:</span> <em class="text-gray-700">{{ $order->notes }}</em></div>
                @endif
            </div>

            <!-- Items Table -->
            <div class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-bold text-gray-900">{{ $item->product_name }}</div>
                            <div class="text-[10px] text-gray-500">{{ $item->variant_details }}</div>
                            <div class="text-[10px] text-gray-400">{{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                        </div>
                        <span class="font-bold text-gray-900">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Summary Totals -->
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs text-gray-600">
                <div class="flex justify-between">
                    <span>Subtotal Produk</span>
                    <span class="font-bold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim ({{ $order->shipping_courier }})</span>
                    <span class="font-bold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-baseline pt-2 border-t border-gray-100 text-sm">
                    <span class="font-bold text-gray-900">Total Pembayaran</span>
                    <span class="font-black text-xl text-sage-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-2 flex items-center justify-between">
                <a href="{{ route('shop.track', ['order_number' => $order->order_number, 'phone' => $order->customer_phone]) }}" class="text-xs text-sage-700 hover:underline flex items-center gap-1 font-semibold">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Cek Pelacakan Pengiriman</span>
                </a>
                <a href="{{ route('shop.catalog') }}" class="text-xs text-gray-500 hover:text-gray-900 font-medium">
                    Belanja Lagi &rarr;
                </a>
            </div>

        </div>

    </div>
</div>
@endsection

