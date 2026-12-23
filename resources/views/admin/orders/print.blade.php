<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan & Invoice - #{{ $order->order_number }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { border: none !important; box-shadow: none !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 text-gray-800">

    <div class="max-w-3xl mx-auto mb-4 no-print flex items-center justify-between">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 inline-block">
            &larr; Kembali ke Detail Pesanan
        </a>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold shadow hover:bg-slate-800">
            Cetak Dokumen (Print / PDF)
        </button>
    </div>

    <!-- Invoice / Shipping Label Paper -->
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200 print-container space-y-6">
        
        <!-- Header -->
        <div class="flex items-center justify-between border-b pb-6 border-gray-200">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-ailaa-square.png') }}" alt="Logo Ailaa Shop" class="w-14 h-14 object-contain rounded-xl border border-gray-100 p-1">
                <div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900 tracking-wide">Ailaa Shop</h1>
                    <p class="text-xs text-gray-500">Fashion Shop &amp; Pakaian Brand Lokal (Buka 10.00 – 20.00 WIB)</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">WhatsApp CS: 0897-2233-456 | IG: @ailaashop</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block">INVOICE & SURAT JALAN</span>
                <span class="font-mono text-lg font-black text-gray-900 block">{{ $order->order_number }}</span>
                <span class="text-xs text-gray-500 block">{{ $order->created_at->format('d F Y, H:i') }} WIB</span>
            </div>
        </div>

        <!-- Addresses -->
        <div class="grid grid-cols-2 gap-8 text-xs">
            <div class="space-y-1 p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] font-bold text-gray-400 uppercase block">PENGIRIM:</span>
                <strong class="text-gray-900 block font-bold text-sm">Ailaa Shop Official</strong>
                <span class="text-gray-600 block">Jl. ZA Pagar Alam No.10, Labuhan Ratu, Bandar Lampung 35142</span>
                <span class="text-gray-600 block">Telp / WA: 0897-2233-456</span>
            </div>

            <div class="space-y-1 p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] font-bold text-gray-400 uppercase block">PENERIMA (TUJUAN):</span>
                <strong class="text-gray-900 block font-bold text-sm">{{ $order->customer_name }}</strong>
                <span class="text-gray-600 block font-mono font-bold">{{ $order->customer_phone }}</span>
                <span class="text-gray-700 block leading-relaxed">{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_province }} {{ $order->postal_code }}</span>
            </div>
        </div>

        <!-- Courier & Shipping Info -->
        <div class="flex items-center justify-between p-3 rounded-xl border border-dashed border-gray-300 text-xs">
            <div>
                <span class="text-gray-500">Ekspedisi:</span>
                <strong class="text-gray-900 ml-1">{{ $order->shipping_courier }}</strong>
            </div>
            <div>
                <span class="text-gray-500">No. Resi:</span>
                <span class="font-mono font-bold text-gray-900 ml-1">{{ $order->tracking_number ?? 'Belum ada resi' }}</span>
            </div>
            <div>
                <span class="text-gray-500">Metode Bayar:</span>
                <span class="font-bold text-gray-900 ml-1">{{ strtoupper($order->payment_method) }}</span>
            </div>
        </div>

        <!-- Items Table -->
        <div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 uppercase font-semibold">
                        <th class="py-2">No</th>
                        <th class="py-2">Nama Produk & Varian</th>
                        <th class="py-2 text-center">Qty</th>
                        <th class="py-2 text-right">Harga Satuan</th>
                        <th class="py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $idx => $item)
                        <tr>
                            <td class="py-2.5 text-gray-400">{{ $idx + 1 }}</td>
                            <td class="py-2.5">
                                <div class="font-bold text-gray-900">{{ $item->product_name }}</div>
                                <div class="text-[10px] text-gray-500">{{ $item->variant_details }}</div>
                            </td>
                            <td class="py-2.5 text-center font-bold text-gray-900">{{ $item->quantity }} pcs</td>
                            <td class="py-2.5 text-right font-mono">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="py-2.5 text-right font-bold font-mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Summary -->
        <div class="border-t border-gray-200 pt-4 flex justify-end">
            <div class="w-64 space-y-1.5 text-xs text-gray-600">
                <div class="flex justify-between">
                    <span>Subtotal Produk:</span>
                    <span class="font-bold font-mono text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim:</span>
                    <span class="font-bold font-mono text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-gray-200 text-sm">
                    <strong class="text-gray-900 font-bold">TOTAL TAGIHAN:</strong>
                    <strong class="text-gray-950 font-black font-mono">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <!-- Footer Notice -->
        <div class="pt-6 border-t border-gray-100 text-center text-[10px] text-gray-400">
            Terima kasih telah berbelanja di butik Ailaa Shop. Mohon sertakan video unboxing bila ada kendala dengan barang pesanan Anda.
        </div>

    </div>

</body>
</html>

