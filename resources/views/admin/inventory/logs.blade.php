@extends('layouts.admin')

@section('title', 'Riwayat Log Perubahan Stok')
@section('page_title', 'Riwayat Log Perubahan Stok (Audit Trail)')
@section('page_subtitle', 'Catatan terperinci setiap pengurangan penjualan, restock produksi, pembatalan pesanan, dan penyesuaian manual')

@section('content')
<div class="space-y-6">
    
    <!-- Filter Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.inventory.logs') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ !request('type') ? 'bg-sage-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Riwayat
            </a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'sale']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('type') === 'sale' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Penjualan (Pengurangan)
            </a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'restock']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('type') === 'restock' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Restock Produksi (+)
            </a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'cancellation']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('type') === 'cancellation' ? 'bg-purple-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Rollback Pembatalan
            </a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'adjustment']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('type') === 'adjustment' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Koreksi Manual
            </a>
        </div>

        <form action="{{ route('admin.inventory.logs') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <div class="relative w-full md:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari referensi atau produk..." class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700 transition">
                Cari
            </button>
        </form>

    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Waktu & Tanggal</th>
                        <th class="py-3.5 px-4">Produk & Varian</th>
                        <th class="py-3.5 px-4">Jenis Transaksi</th>
                        <th class="py-3.5 px-4 text-center">Perubahan</th>
                        <th class="py-3.5 px-4 text-center">Sebelum &rarr; Sesudah</th>
                        <th class="py-3.5 px-4">Referensi / Catatan</th>
                        <th class="py-3.5 px-4">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->format('d M Y, H:i:s') }} WIB
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $log->variant->product->name ?? 'Produk Dihapus' }}</div>
                                <div class="text-[10px] text-slate-500">
                                    {{ $log->variant->color ?? '-' }} - {{ $log->variant->size ?? '-' }}
                                    @if(optional($log->variant->product)->is_brand_sendiri)
                                        <span class="text-amber-700 font-semibold">(Brand Sendiri)</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($log->type === 'sale')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                        Penjualan Web
                                    </span>
                                @elseif($log->type === 'restock')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Restock Produksi
                                    </span>
                                @elseif($log->type === 'cancellation')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Rollback Pembatalan
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Penyesuaian Manual
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-black text-sm {{ $log->quantity_change > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $log->quantity_change > 0 ? '+' . $log->quantity_change : $log->quantity_change }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono text-[11px]">
                                <span class="text-slate-400">{{ $log->stock_before }}</span>
                                <span class="mx-1 text-slate-300">&rarr;</span>
                                <span class="font-bold text-slate-900">{{ $log->stock_after }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800 font-mono text-[11px]">{{ $log->reference ?? '-' }}</div>
                                <div class="text-[10px] text-slate-500 line-clamp-1">{{ $log->notes ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 text-[11px]">
                                {{ $log->user->name ?? 'Sistem Otomatis (Checkout)' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada log perubahan stok yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection

