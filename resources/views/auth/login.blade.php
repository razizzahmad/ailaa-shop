@extends('layouts.app')

@section('title', 'Masuk ke Akun - Ailaa Shop')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">

        <!-- Brand Header -->
        <div class="text-center mb-7">
            <div class="w-16 h-16 rounded-2xl bg-sage-900 border border-amber-400/30 flex items-center justify-center p-2 mx-auto mb-3 shadow-lg">
                <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
            </div>
            <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Masuk ke Ailaa Shop</h1>
            <p class="text-xs text-gray-500 mt-1.5">Kelola pesanan, alamat pengiriman, dan data pembayaran Anda secara aman.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-lg p-8 space-y-5">

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" autocomplete="off" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="off" placeholder="Masukkan alamat email Anda" required class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600 transition">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" value="" autocomplete="new-password" placeholder="Masukkan kata sandi" required class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600 transition">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-sage-700 focus:ring-sage-600">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="font-semibold text-sage-700 hover:text-sage-900 hover:underline">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <!-- Security Note -->
            <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex items-start gap-2.5 text-[11px] text-sage-800">
                <i class="fa-solid fa-shield-halved text-sage-700 mt-0.5"></i>
                <span>Sesi login melindungi data pribadi, alamat pengiriman, serta informasi rekening bank Anda saat bertransaksi.</span>
            </div>

            <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
                Belum punya akun pembeli?
                <a href="{{ route('register') }}" class="font-bold text-sage-700 hover:text-sage-900 underline ml-1">
                    Daftar Gratis di Sini
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
