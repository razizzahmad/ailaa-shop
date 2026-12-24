@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru - Ailaa Shop')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">

        <div class="text-center mb-7">
            <div class="w-16 h-16 rounded-2xl bg-sage-900 border border-amber-400/30 flex items-center justify-center p-2 mx-auto mb-3 shadow-lg">
                <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
            </div>
            <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Buat Kata Sandi Baru</h1>
            <p class="text-xs text-gray-500 mt-1.5">Silakan masukkan kata sandi baru yang kuat untuk akun Ailaa Shop Anda.</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-lg p-8 space-y-5">

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" autocomplete="off" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:outline-none focus:border-sage-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi Baru</label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" required class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" required class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
