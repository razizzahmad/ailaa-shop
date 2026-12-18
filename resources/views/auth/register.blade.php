@extends('layouts.app')

@section('title', 'Daftar Akun Pembeli - Ailaa Shop')

@section('content')
<div class="py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">

        <!-- Brand Header -->
        <div class="text-center mb-7">
            <div class="w-16 h-16 rounded-2xl bg-sage-900 border border-amber-400/30 flex items-center justify-center p-2 mx-auto mb-3 shadow-lg">
                <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
            </div>
            <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Buat Akun Pembeli</h1>
            <p class="text-xs text-gray-500 mt-1.5">Daftar sekali untuk menyimpan & melindungi alamat pengiriman serta data rekening Anda dengan aman.</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-lg p-6 sm:p-8 space-y-6">

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl space-y-1">
                    <div class="font-bold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                        <span>Mohon periksa kembali data pendaftaran Anda:</span>
                    </div>
                    <ul class="list-disc pl-5 text-[11px]">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" autocomplete="off" class="space-y-6">
                @csrf

                <!-- 1. Data Akun Dasar -->
                <div class="space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sage-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                        <i class="fa-solid fa-user-shield text-sage-700"></i>
                        <span>1. Informasi Akun Pembeli</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina Kartika" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">No. WhatsApp / HP Aktif <span class="text-rose-600">*</span></label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 082279156932" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email <span class="text-rose-600">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi <span class="text-rose-600">*</span></label>
                            <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-600">*</span></label>
                            <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                        </div>
                    </div>
                </div>

                <!-- 2. Alamat Pengiriman Tersimpan -->
                <div class="space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sage-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-sage-700"></i>
                        <span>2. Alamat Pengiriman <span class="text-gray-400 font-normal normal-case">(Opsional, dapat dilengkapi nanti)</span></span>
                    </h2>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap</label>
                        <textarea name="address" rows="2" placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">{{ old('address') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kota / Kabupaten</label>
                            <input type="text" name="city" value="{{ old('city') }}" placeholder="Contoh: Bandar Lampung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Provinsi</label>
                            <input type="text" name="province" value="{{ old('province') }}" placeholder="Contoh: Lampung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="35111" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                    </div>
                </div>

                <!-- 3. Informasi Rekening Pembeli (Untuk Keamanan Transaksi & Refund) -->
                <div class="space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sage-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                        <i class="fa-solid fa-building-columns text-sage-700"></i>
                        <span>3. Rekening Bank Pembeli <span class="text-gray-400 font-normal normal-case">(Opsional, untuk verifikasi transfer & refund)</span></span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Bank / E-Wallet</label>
                            <select name="bank_name" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-sage-600">
                                <option value="">-- Pilih Bank --</option>
                                @foreach(['BCA', 'BRI', 'Mandiri', 'BNI', 'BSI', 'DANA', 'OVO', 'GoPay', 'ShopeePay'] as $bank)
                                    <option value="{{ $bank }}" {{ old('bank_name') === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor Rekening</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" placeholder="Contoh: 1234567890" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Atas Nama Rekening</label>
                            <input type="text" name="bank_account_name" value="{{ old('bank_account_name') }}" placeholder="Sesuai buku tabungan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-2.5 text-[11px] text-emerald-800">
                    <i class="fa-solid fa-lock text-emerald-600 mt-0.5"></i>
                    <span>Akun yang didaftarkan melalui formulir ini otomatis tercatat sebagai <strong>Pembeli (Customer)</strong>. Data alamat dan nomor rekening Anda tersimpan aman dan hanya dapat diakses melalui akun Anda.</span>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Daftar Akun Pembeli</span>
                </button>
            </form>

            <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-sage-700 hover:text-sage-900 underline ml-1">
                    Masuk di Sini
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
