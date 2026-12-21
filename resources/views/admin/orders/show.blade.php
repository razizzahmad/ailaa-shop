@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('page_title', 'Detail Pesanan: #' . $order->order_number)
@section('page_subtitle', 'Tinjau rincian barang, proses status pengiriman, atau batalkan pesanan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back and Print actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Pesanan</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Invoice / Label Pengiriman</span>
            </a>
        </div>
    </div>

    <!-- Alert if Cancelled -->
    @if($order->order_status === 'cancelled')
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-center gap-3">
            <i class="fa-solid fa-ban text-rose-600 text-xl flex-shrink-0"></i>
            <div>
                <strong class="block font-bold">Pesanan Ini Berstatus DIBATALKAN</strong>
                <span>Alasan: {{ $order->cancellation_reason ?? 'Dibatalkan oleh admin' }}. Seluruh stok varian pada pesanan ini telah berhasil dikembalikan (rollback) ke inventori.</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Items and Customer Info (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Items Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                    Produk yang Dipesan
                </h3>

                <div class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-14 rounded-lg bg-slate-50 border border-slate-200 overflow-hidden flex-shrink-0">
                                    <img src="{{ $item->product->image ?? 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=400&q=80' }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $item->product_name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->variant_details }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $item->quantity }} pcs &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            <span class="font-extrabold text-slate-900 text-sm">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- Totals -->
                <div class="pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Subtotal Belanja</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Ongkos Kirim ({{ $order->shipping_courier }})</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-2 border-t border-slate-100">
                        <span class="font-bold text-slate-900">Total Tagihan</span>
                        <span class="text-xl font-black text-sage-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer & Delivery Address Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Informasi Pengiriman Pembeli
                    </h3>

                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }

                        $itemSummary = $order->items->map(fn ($i) => "- {$i->product_name} ({$i->quantity} pcs)")->implode("\n");
                        $formattedTotal = 'Rp ' . number_format($order->total_amount, 0, ',', '.');
                        $isPickup = str_contains(strtolower($order->shipping_courier), 'ambil di toko');
                        $resiInfo = $order->tracking_number ? "\nNo. Resi: *{$order->tracking_number}*" : '';

                        $statusDetail = match ($order->order_status) {
                            'pending' => "Saat ini pesanan Anda berstatus *Menunggu Pembayaran / Konfirmasi*.\nSilakan selesaikan pembayaran dan unggah bukti transfer melalui halaman invoice agar pesanan dapat segera kami proses ya Kak.",
                            'processing' => $isPickup
                                ? "Pembayaran Anda sudah kami terima dan saat ini pesanan sedang kami siapkan. Kami akan segera mengabari kembali begitu pesanan *siap diambil di Toko Ailaa* ya Kak!"
                                : "Pembayaran Anda sudah kami terima dan saat ini pesanan sedang kami kemas. Kami akan segera mengirimkan nomor resi begitu paket diserahkan ke kurir *{$order->shipping_courier}* ya Kak!",
                            'shipped' => $isPickup
                                ? "Kabar baik Kak! Pesanan Anda *sudah siap diambil di Toko Ailaa*. Silakan tunjukkan nomor pesanan ini saat pengambilan ya Kak."
                                : "Kabar baik Kak! Pesanan Anda *sudah dikirim* melalui *{$order->shipping_courier}*.{$resiInfo}\nAnda dapat memantau pengirimannya melalui menu Lacak Pesanan di website Ailaa Shop.",
                            'completed' => "Pesanan Anda telah berstatus *Selesai*. Terima kasih banyak sudah berbelanja di Ailaa Shop, semoga produknya cocok dan memuaskan ya Kak! Ditunggu orderan berikutnya.",
                            'cancelled' => "Mohon maaf Kak, pesanan Anda saat ini berstatus *Dibatalkan*" . ($order->cancellation_reason ? " (Alasan: {$order->cancellation_reason})" : '') . ". Jika ingin melakukan pemesanan ulang atau ada pertanyaan, silakan balas pesan ini ya Kak.",
                            default => "Status pesanan Anda saat ini: *{$order->status_label}*. Jika ada pertanyaan lebih lanjut, silakan balas pesan ini ya Kak.",
                        };

                        $waText = "Halo Kak *{$order->customer_name}*, kami dari *Ailaa Shop* menginformasikan update pesanan Anda:\n\n"
                            . "No. Pesanan: *#{$order->order_number}*\n"
                            . "Rincian Produk:\n{$itemSummary}\n"
                            . "Total Tagihan: *{$formattedTotal}*\n"
                            . "Pengiriman: {$order->shipping_courier}\n\n"
                            . "{$statusDetail}\n\n"
                            . "Terima kasih sudah berbelanja di Ailaa Shop!";

                        $waMsg = rawurlencode($waText);
                    @endphp
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMsg }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] transition flex items-center gap-1.5 shadow-sm">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Chat WhatsApp Pembeli</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">Nama Pembeli</span>
                        <strong class="text-slate-900 font-semibold">{{ $order->customer_name }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">No. WhatsApp / HP</span>
                        <strong class="text-slate-900 font-semibold font-mono">{{ $order->customer_phone }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Email</span>
                        <span class="text-slate-700">{{ $order->customer_email ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Ekspedisi Kurir</span>
                        <strong class="text-slate-900 font-semibold">{{ $order->shipping_courier }}</strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-slate-400 block mb-0.5">Alamat Pengiriman Lengkap</span>
                        <p class="text-slate-800 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100">
                            {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_province }} (Kode Pos: {{ $order->postal_code ?? '-' }})
                        </p>
                    </div>
                    @if($order->notes)
                        <div class="col-span-2">
                            <span class="text-slate-400 block mb-0.5">Catatan Khusus dari Pembeli</span>
                            <div class="p-2.5 rounded-lg bg-amber-50 text-amber-900 italic border border-amber-200/60">
                                "{{ $order->notes }}"
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Right Column: Status Update & Payment Proof (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Update Status Form -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                    Proses Status Pesanan
                </h3>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Pesanan</label>
                        <select name="order_status" id="selectOrderStatus" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-bold text-slate-900 focus:outline-none focus:border-sage-600">
                            <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran / Verifikasi)</option>
                            <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Diproses (Packing Pesanan)</option>
                            <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Dikirim (Dalam Pengiriman Kurir)</option>
                            <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }}>Selesai (Diterima Pembeli)</option>
                            <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Kembalikan Stok ke Gudang)</option>
                        </select>
                    </div>

                    <!-- Cancellation Reason Box (Shown when cancelled selected) -->
                    <div id="cancellationBox" class="{{ $order->order_status === 'cancelled' ? '' : 'hidden' }} p-3.5 rounded-xl bg-rose-50 border border-rose-200 space-y-2">
                        <label class="block text-xs font-bold text-rose-900">Alasan Pembatalan Pesanan</label>
                        <input type="text" name="cancellation_reason" value="{{ $order->cancellation_reason }}" placeholder="Contoh: Pembeli minta dibatalkan / salah varian" class="w-full text-xs px-3 py-2 rounded-lg border border-rose-300">
                        <span class="text-[10px] text-rose-700 block leading-tight">
                            ⚠️ Sistem akan otomatis mengembalikan stok seluruh varian produk ke inventori dan mencatat ke audit log.
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Pembayaran</label>
                        <select name="payment_status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-semibold">
                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Lunas / Unpaid</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Sudah Lunas / Paid</option>
                            <option value="verified" {{ $order->payment_status === 'verified' ? 'selected' : '' }}>Terverifikasi (Mutasi Bank Masuk)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Resi Pengiriman</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JT8891029312" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono font-bold">
                        <span class="text-[10px] text-slate-400">Pembeli dapat memantau resi ini di halaman Lacak Pesanan.</span>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition">
                        Perbarui Status Pesanan
                    </button>
                </form>
            </div>

            <!-- Payment Proof Preview -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                    Bukti Transfer Pembeli
                </h3>

                @if($order->payment_proof)
                    <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                        <img src="{{ $order->payment_proof_url }}" alt="Bukti Pembayaran" class="w-full max-h-64 object-contain">
                    </div>
                    <a href="{{ $order->payment_proof_url }}" download="bukti-{{ $order->order_number }}.jpg" class="block text-center text-xs font-semibold text-sage-700 hover:underline">
                        Buka Gambar Ukuran Penuh &rarr;
                    </a>
                @else
                    <div class="p-6 rounded-xl bg-slate-50 border border-slate-100 text-center text-slate-400 text-xs">
                        <i class="fa-solid fa-image text-2xl mb-1.5 block"></i>
                        Belum ada bukti transfer yang diunggah oleh pembeli.
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectOrderStatus = document.getElementById('selectOrderStatus');
        const cancellationBox = document.getElementById('cancellationBox');

        selectOrderStatus.addEventListener('change', function () {
            if (this.value === 'cancelled') {
                cancellationBox.classList.remove('hidden');
            } else {
                cancellationBox.classList.add('hidden');
            }
        });
    });
</script>
@endpush
@endsection

