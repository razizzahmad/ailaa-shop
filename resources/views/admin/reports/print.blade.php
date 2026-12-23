<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan ({{ $periodLabel }}) - Ailaa Shop</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ailaa-square.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .print-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; max-width: 100% !important; padding: 0 !important; }
            @page { size: A4 portrait; margin: 14mm; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased p-6">

    <!-- Action Bar (Hidden when printing) -->
    <div class="max-w-4xl mx-auto mb-5 flex items-center justify-between no-print">
        <a href="{{ route('admin.reports.index', request()->query()) }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-sm">
            &larr; Kembali ke Laporan
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Periode cetak: <strong class="text-slate-800">{{ $periodLabel }}</strong></span>
            <button type="button" onclick="window.print()" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold shadow hover:bg-slate-800">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Printable Sales Report Sheet -->
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200 print-sheet space-y-6">

        <!-- Official Header -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-5">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-ailaa-square.png') }}" alt="Logo Ailaa Shop" class="w-14 h-14 object-contain rounded-xl border border-slate-200 p-1">
                <div>
                    <h1 class="text-2xl font-bold tracking-wide text-slate-900" style="font-family: Georgia, serif;">Ailaa Shop</h1>
                    <p class="text-xs text-slate-500">Jl. ZA Pagar Alam No.10, Labuhan Ratu, Bandar Lampung 35142</p>
                    <p class="text-[11px] text-slate-400">WhatsApp CS: 0897-2233-456 | IG: @ailaashop | Buka Setiap Hari 10.00 – 20.00</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-400 block">LAPORAN PENJUALAN</span>
                <span class="text-base font-extrabold text-slate-900 block mt-0.5">{{ $periodLabel }}</span>
                <span class="text-xs text-slate-600 block">{{ $startDate->format('d M Y') }} &mdash; {{ $endDate->format('d M Y') }}</span>
                <span class="text-[10px] text-slate-400 block mt-0.5">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</span>
            </div>
        </div>

        <!-- Summary Metrics -->
        <div class="grid grid-cols-4 gap-3">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Total Omset</span>
                <span class="text-lg font-black text-slate-900 block mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Total Transaksi</span>
                <span class="text-lg font-black text-slate-900 block mt-1">{{ $totalOrdersCount }} Transaksi</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Rata-rata Pesanan</span>
                <span class="text-lg font-black text-slate-900 block mt-1">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Total Unit Terjual</span>
                <span class="text-lg font-black text-slate-900 block mt-1">{{ $totalUnitsSold }} Pcs</span>
            </div>
        </div>

        <!-- Best Sellers Table -->
        <div class="space-y-2.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1.5">
                1. Peringkat Produk Terlaris ({{ $periodLabel }})
            </h2>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-y border-slate-300 text-slate-700">
                        <th class="py-2 px-2.5 text-center w-12">No</th>
                        <th class="py-2 px-2.5">Nama Produk</th>
                        <th class="py-2 px-2.5">Kategori</th>
                        <th class="py-2 px-2.5 text-center">Terjual</th>
                        <th class="py-2 px-2.5 text-right">Kontribusi Omset</th>
                        <th class="py-2 px-2.5 text-right">Pangsa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($bestSellers as $rank => $item)
                        @php
                            $percentage = $totalUnitsSold > 0 ? round(($item->units_sold / $totalUnitsSold) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="py-2 px-2.5 text-center font-bold">{{ $rank + 1 }}</td>
                            <td class="py-2 px-2.5">
                                <span class="font-bold text-slate-900">{{ $item->product->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono block">{{ $item->product->sku }}</span>
                            </td>
                            <td class="py-2 px-2.5 text-slate-600">{{ $item->product->category->name ?? '-' }}</td>
                            <td class="py-2 px-2.5 text-center font-bold">{{ $item->units_sold }} pcs</td>
                            <td class="py-2 px-2.5 text-right font-mono font-bold">Rp {{ number_format($item->sales_amount, 0, ',', '.') }}</td>
                            <td class="py-2 px-2.5 text-right font-semibold">{{ $percentage }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada produk terjual pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Transactions Detail Table -->
        <div class="space-y-2.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1.5">
                2. Rincian Transaksi Penjualan ({{ $periodLabel }})
            </h2>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-y border-slate-300 text-slate-700">
                        <th class="py-2 px-2.5">No. Order</th>
                        <th class="py-2 px-2.5">Tanggal</th>
                        <th class="py-2 px-2.5">Nama Pembeli</th>
                        <th class="py-2 px-2.5">Metode Bayar</th>
                        <th class="py-2 px-2.5">Status</th>
                        <th class="py-2 px-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($orders as $ord)
                        <tr>
                            <td class="py-2 px-2.5 font-mono font-bold text-slate-900">{{ $ord->order_number }}</td>
                            <td class="py-2 px-2.5 font-mono text-slate-600 text-[11px]">{{ $ord->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2 px-2.5 font-semibold text-slate-800">{{ $ord->customer_name }}</td>
                            <td class="py-2 px-2.5 text-slate-600">{{ $ord->payment_method_label }}</td>
                            <td class="py-2 px-2.5 uppercase font-bold text-[10px] text-slate-700">{{ $ord->order_status }}</td>
                            <td class="py-2 px-2.5 text-right font-mono font-bold text-slate-900">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($orders->isNotEmpty())
                    <tfoot>
                        <tr class="bg-slate-50 border-t-2 border-slate-900 font-black text-slate-900">
                            <td colspan="5" class="py-2.5 px-2.5 text-right uppercase text-[11px]">Total Omset Periode {{ $periodLabel }}</td>
                            <td class="py-2.5 px-2.5 text-right font-mono text-sm">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Footer Signature -->
        <div class="pt-6 flex justify-end">
            <div class="text-center w-52 text-xs">
                <p class="text-slate-500">Bandar Lampung, {{ now()->format('d M Y') }}</p>
                <p class="font-bold text-slate-800 mt-1">Pemilik Toko Ailaa Shop</p>
                <div class="h-14"></div>
                <p class="font-bold text-slate-900 border-t border-slate-400 pt-1">{{ auth()->user()->name ?? 'Owner Ailaa Shop' }}</p>
            </div>
        </div>

    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
