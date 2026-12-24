@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - Ailaa Shop')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">

        <div class="text-center mb-7">
            <div class="w-16 h-16 rounded-2xl bg-sage-900 border border-amber-400/30 flex items-center justify-center p-2 mx-auto mb-3 shadow-lg">
                <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
            </div>
            <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Lupa Kata Sandi?</h1>
            <p class="text-xs text-gray-500 mt-1.5">Masukkan alamat email akun Anda. Kami akan mengirimkan tautan aman untuk membuat kata sandi baru.</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-lg p-8 space-y-5">

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email Terdaftar</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email akun Anda" required class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600 transition">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Tautan Reset ke Email</span>
                </button>
            </form>

            @php
                $waNum = preg_replace('/[^0-9]/', '', $storeInfo['phone']);
                if (str_starts_with($waNum, '0')) {
                    $waNum = '62' . substr($waNum, 1);
                }
            @endphp
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900 space-y-2">
                <div class="font-bold flex items-center gap-1.5">
                    <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                    <span>Butuh bantuan cepat?</span>
                </div>
                <p>Jika tidak bisa mengakses email Anda, hubungi Customer Service kami langsung melalui WhatsApp.</p>
                <a href="https://wa.me/{{ $waNum }}?text={{ rawurlencode('Halo Admin Ailaa Shop, saya lupa kata sandi akun saya dan mohon bantuan untuk reset.') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] transition">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Hubungi CS Ailaa Shop</span>
                </a>
            </div>

            <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-bold text-sage-700 hover:text-sage-900 underline ml-1">
                    Kembali ke Halaman Masuk
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
