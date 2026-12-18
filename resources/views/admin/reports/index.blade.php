@extends('layouts.admin')

@section('title', 'Laporan Penjualan & Produk Terlaris')
@section('page_title', 'Laporan Penjualan & Produk Terlaris')
@section('page_subtitle', 'Analisis omset pendapatan, performa penjualan, dan peringkat produk best-seller')

@section('content')
<div class="space-y-6">

    <!-- Filter & Period Selector -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Periode Laporan</span>
                <h3 class="text-base font-bold text-slate-900 mt-0.5">
                    {{ $startDate->format('d M Y') }} &mdash; {{ $endDate->format('d M Y') }}
                </h3>
            </div>

            <!-- Quick Period Filter Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.index', ['period' => 'today']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'today' ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Hari Ini
                </a>
                <a href="{{ route('admin.reports.index', ['period' => 'last_7_days']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'last_7_days' ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    7 Hari Terakhir
                </a>
                <a href="{{ route('admin.reports.index', ['period' => 'this_month']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'this_month' ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('admin.reports.index', ['period' => 'last_month']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'last_month' ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Bulan Lalu
                </a>
                <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="px-4 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Laporan</span>
                </a>
            </div>
        </div>

        <!-- Custom Date Range Form -->
        <form action="{{ route('admin.reports.index') }}" method="GET" class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3">
            <input type="hidden" name="period" value="custom">
            <span class="text-xs font-semibold text-slate-600">Rentang Tanggal Kustom:</span>
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-white">
            <span class="text-xs text-slate-400">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-white">
            <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Sales Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Omset Pendapatan</span>
            <span class="text-2xl font-black text-slate-900 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            <span class="text-[11px] text-emerald-600 font-semibold mt-1 inline-flex items-center gap-1">
                <i class="fa-solid fa-circle-check"></i> Pesanan terkonfirmasi
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Transaksi Selesai</span>
            <span class="text-2xl font-black text-slate-900 block">{{ $totalOrdersCount }} Transaksi</span>
            <span class="text-[11px] text-slate-500 mt-1 block">Tingkat keberhasilan pesanan tinggi</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Rata-rata Nilai Pesanan (AOV)</span>
            <span class="text-2xl font-black text-slate-900 block">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</span>
            <span class="text-[11px] text-slate-500 mt-1 block">Rata-rata belanja per pembeli</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Unit Terjual</span>
            <span class="text-2xl font-black text-slate-900 block">{{ $totalUnitsSold }} Pcs</span>
            <span class="text-[11px] text-purple-600 font-semibold mt-1 block">Brand Lokal & busana terkirim</span>
        </div>

    </div>

    <!-- Best-Selling Products Ranking Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-trophy text-amber-500"></i>
                    <span>Peringkat Produk Terlaris (Best Seller)</span>
                </h3>
                <p class="text-[11px] text-slate-500">Daftar produk pakaian dengan frekuensi dan kuantitas penjualan tertinggi pada periode ini.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-3 text-center">Peringkat</th>
                        <th class="py-3 px-3">Nama Produk Pakaian</th>
                        <th class="py-3 px-3">Kategori & Brand</th>
                        <th class="py-3 px-3 text-center">Unit Terjual</th>
                        <th class="py-3 px-3 text-right">Kontribusi Omset</th>
                        <th class="py-3 px-3 text-center">Pangsa Penjualan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bestSellers as $rank => $item)
                        @php
                            $percentage = $totalUnitsSold > 0 ? round(($item->units_sold / $totalUnitsSold) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-3 text-center">
                                <span class="w-6 h-6 rounded-full inline-flex items-center justify-center font-bold text-xs {{ $rank === 0 ? 'bg-amber-400 text-slate-950' : ($rank === 1 ? 'bg-slate-300 text-slate-800' : ($rank === 2 ? 'bg-amber-700 text-white' : 'bg-slate-100 text-slate-600')) }}">
                                    {{ $rank + 1 }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-bold text-slate-900 text-xs">{{ $item->product->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono block">SKU: {{ $item->product->sku }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="text-slate-600 font-medium block">{{ $item->product->category->name }}</span>
                                @if($item->product->is_brand_sendiri)
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 text-[9px] font-black uppercase">
                                        🌟 Brand Sendiri
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-black text-slate-900 text-sm">
                                {{ $item->units_sold }} pcs
                            </td>
                            <td class="py-3 px-3 text-right font-black text-slate-900 text-sm">
                                Rp {{ number_format($item->sales_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-20 bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-sage-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-600">{{ $percentage }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada transaksi penjualan pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Orders Log in Period -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 uppercase tracking-wider">
            Rincian Transaksi Penjualan pada Periode Terpilih
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold">
                    <tr>
                        <th class="py-2.5 px-3">No. Order</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Nama Pembeli</th>
                        <th class="py-2.5 px-3">Metode Bayar</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="hover:text-sage-700">
                                    {{ $ord->order_number }}
                                </a>
                            </td>
                            <td class="py-2.5 px-3 font-mono text-slate-500 text-[11px]">
                                {{ $ord->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">
                                {{ $ord->customer_name }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">
                                {{ $ord->payment_method_label }}
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $ord->status_badge_class }}">
                                    {{ $ord->order_status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-black text-slate-900 font-mono">
                                Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

