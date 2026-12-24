@extends('layouts.app')

@section('title', 'Akun Saya - Ailaa Shop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-200">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-sage-700 text-white flex items-center justify-center font-serif-luxury text-2xl font-bold shadow-md">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="font-serif-luxury text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-sage-100 text-sage-800' }}">
                        {{ $user->isAdmin() ? 'Administrator' : 'Customer' }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">{{ $user->email }} &bull; {{ $user->phone ?? 'Belum ada nomor HP' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition flex items-center gap-2">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Buka Portal Admin</span>
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Left: Protected Profile & Password Forms -->
        <div class="lg:col-span-6 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-sage-700"></i>
                        <span>Data Pribadi, Alamat & Rekening</span>
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Terlindungi dalam akun Anda & otomatis terisi saat checkout.</p>
                </div>
            </div>

            <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">No. WhatsApp / HP</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap Pengiriman</label>
                    <textarea name="address" rows="2" placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kota / Kab.</label>
                        <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Bandar Lampung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $user->province) }}" placeholder="Lampung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kode Pos</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="35111" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                </div>

                @if($user->isAdmin())
                    <div class="pt-3 border-t border-gray-100">
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="text-xs text-amber-900">
                                <span class="font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-building-columns text-amber-700"></i>
                                    <span>Pengaturan Rekening Bank Toko</span>
                                </span>
                                <span class="text-[11px] text-amber-800 block mt-0.5">Sebagai Administrator, pengelolaan rekening penerima pembayaran dilakukan melalui Portal Admin.</span>
                            </div>
                            <a href="{{ route('admin.settings.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold whitespace-nowrap text-center transition">
                                Atur Rekening Toko &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    <div class="pt-3 border-t border-gray-100 space-y-3">
                        <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-building-columns text-sage-700"></i>
                            <span>Rekening Bank Pembeli (Verifikasi Pembayaran & Refund)</span>
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Bank / E-Wallet</label>
                                <select name="bank_name" class="w-full text-xs px-3 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-sage-600">
                                    <option value="">-- Pilih --</option>
                                    @foreach(['BCA', 'BRI', 'Mandiri', 'BNI', 'BSI', 'DANA', 'OVO', 'GoPay', 'ShopeePay'] as $bank)
                                        <option value="{{ $bank }}" {{ old('bank_name', $user->bank_name) === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">No. Rekening</label>
                                <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $user->bank_account_number) }}" placeholder="Nomor rekening" class="w-full text-xs px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Atas Nama</label>
                                <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $user->bank_account_name) }}" placeholder="Nama pemilik" class="w-full text-xs px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                            </div>
                        </div>
                    </div>
                @endif

                <button type="submit" class="w-full py-3 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition">
                    Simpan Perubahan Data Akun
                </button>
            </form>
        </div>

        <!-- Change Password Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div class="pb-3 border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-key text-sage-700"></i>
                    <span>Ubah Kata Sandi</span>
                </h2>
                <p class="text-[11px] text-gray-500 mt-0.5">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

            @if($errors->has('current_password') || $errors->has('password'))
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                    @error('current_password')
                        <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                    @enderror
                    @error('password')
                        <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                    @enderror
                </div>
            @endif

            <form action="{{ route('account.password.update') }}" method="POST" autocomplete="off" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" autocomplete="current-password" placeholder="Masukkan kata sandi lama" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    <span>Perbarui Kata Sandi</span>
                </button>
            </form>
        </div>
        </div>

        <!-- Right: Order History -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-sage-700"></i>
                        <span>Riwayat Pesanan Saya</span>
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Pantau seluruh transaksi yang Anda buat dengan akun ini.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-sage-50 text-sage-800 text-xs font-bold">{{ $orders->count() }} Pesanan</span>
            </div>

            @if($orders->isEmpty())
                <div class="text-center py-10 space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <p class="text-xs text-gray-500">Anda belum memiliki riwayat pesanan.</p>
                    <a href="{{ route('shop.catalog') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-bold transition">
                        <span>Mulai Belanja Sekarang</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($orders as $order)
                        <div class="p-4 rounded-xl border border-gray-100 hover:border-sage-200 bg-gray-50/40 transition space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <span class="font-mono text-xs font-bold text-gray-900">{{ $order->order_number }}</span>
                                    <span class="text-[10px] text-gray-400 block">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </div>

                            <div class="text-xs text-gray-600">
                                {{ $order->items->count() }} item &bull; Kurir: <strong>{{ $order->shipping_courier }}</strong>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                                <span class="text-sm font-bold text-sage-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                <a href="{{ route('order.invoice', $order->order_number) }}" class="text-xs font-bold text-sage-700 hover:text-sage-900 flex items-center gap-1">
                                    <span>Lihat Invoice</span>
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
