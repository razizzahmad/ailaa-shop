@extends('layouts.admin')

@section('title', 'Kelola Pesanan Masuk')
@section('page_title', 'Kelola Pesanan Pelanggan')
@section('page_subtitle', 'Pantau status pesanan web, konfirmasi pembayaran, dan input resi pengiriman kurir')

@section('content')
<div class="space-y-6">

    <!-- Status Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ !request('status') ? 'bg-sage-700 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'bg-white border border-slate-200 text-amber-700 hover:bg-amber-50' }}">
            Menunggu ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'processing' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-blue-700 hover:bg-blue-50' }}">
            Diproses ({{ $counts['processing'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'shipped' ? 'bg-purple-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-purple-700 hover:bg-purple-50' }}">
            Dikirim ({{ $counts['shipped'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-emerald-700 hover:bg-emerald-50' }}">
            Selesai ({{ $counts['completed'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'cancelled' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-rose-700 hover:bg-rose-50' }}">
            Dibatalkan ({{ $counts['cancelled'] }})
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Order, Nama, No. HP, Resi..." class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700 transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">No. Pesanan</th>
                        <th class="py-3.5 px-4">Tanggal Masuk</th>
                        <th class="py-3.5 px-4">Pembeli / Customer</th>
                        <th class="py-3.5 px-4">Total Tagihan</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="font-mono font-bold text-slate-900 hover:text-sage-700 block">
                                    {{ $order->order_number }}
                                </a>
                                @if($order->tracking_number)
                                    <span class="text-[10px] text-indigo-700 font-mono">Resi: {{ $order->tracking_number }}</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 font-mono text-slate-500 text-[11px] whitespace-nowrap">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $order->customer_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->customer_phone }} ({{ $order->shipping_city }})</div>
                            </td>

                            <td class="py-3.5 px-4 font-black text-slate-900">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-700">{{ $order->payment_method_label }}</div>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper($order->payment_status) }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1.5 rounded-lg bg-sage-50 text-sage-800 hover:bg-sage-700 hover:text-white font-bold text-xs transition" title="Lihat Detail & Proses">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="p-1.5 rounded-lg bg-slate-100 text-slate-600 hover:text-slate-900" title="Cetak Surat Jalan / Invoice">
                                        <i class="fa-solid fa-print text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data pesanan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection

