@extends('layouts.admin')

@section('title', 'Pengaturan Rekening Bank & Toko')
@section('page_title', 'Pengaturan Rekening Bank & Toko')
@section('page_subtitle', 'Kelola rekening bank penerima pembayaran dan informasi toko yang tampil ke pembeli')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Live Preview Card -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-6 text-white shadow-lg border border-slate-700">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 block">Rekening Pembayaran Aktif (Tampil di Invoice Pembeli)</span>
                <div class="flex items-center gap-2.5 pt-1">
                    <span class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-xs font-extrabold tracking-wider">{{ $storeInfo['bank_name'] }}</span>
                    <span class="font-mono text-xl font-black tracking-wide">{{ $storeInfo['bank_account_number'] }}</span>
                </div>
                <span class="text-xs text-slate-300 block">a.n {{ $storeInfo['bank_account_name'] }}</span>
            </div>
            <div class="text-right text-xs text-slate-400">
                <span class="block"><i class="fa-brands fa-whatsapp text-emerald-400 mr-1"></i> {{ $storeInfo['phone'] }}</span>
                <span class="block mt-1 max-w-xs truncate">{{ $storeInfo['address'] }}</span>
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100 flex items-center gap-2">
            <i class="fa-solid fa-building-columns text-sage-700"></i>
            <span>Perbarui Rekening Bank Penerima &amp; Kontak Toko</span>
        </h3>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Bank Penerima <span class="text-rose-600">*</span></label>
                    <select name="bank_name" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-bold text-slate-900 focus:outline-none focus:border-sage-600">
                        @foreach(['BCA', 'BRI', 'Mandiri', 'BNI', 'BSI', 'CIMB Niaga', 'SeaBank', 'DANA', 'OVO', 'GoPay'] as $bank)
                            <option value="{{ $bank }}" {{ old('bank_name', $storeInfo['bank_name']) === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Rekening Toko <span class="text-rose-600">*</span></label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $storeInfo['bank_account_number']) }}" placeholder="Contoh: 829-102-9100" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono font-bold text-slate-900 focus:outline-none focus:border-sage-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Atas Nama Rekening <span class="text-rose-600">*</span></label>
                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $storeInfo['bank_account_name']) }}" placeholder="Contoh: Ailaa Shop Official" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:border-sage-600">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp CS Toko <span class="text-rose-600">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $storeInfo['phone']) }}" placeholder="Contoh: 0897-2233-456" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono focus:outline-none focus:border-sage-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Toko Fisik <span class="text-rose-600">*</span></label>
                    <input type="text" name="address" value="{{ old('address', $storeInfo['address']) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                <span>Perubahan nama bank, nomor rekening, dan atas nama di sini akan <strong>langsung otomatis berubah</strong> pada halaman Checkout, Invoice Pembeli, dan Footer tanpa perlu mengubah kode website.</span>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Pengaturan Bank &amp; Toko</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Admin Email & Change Password Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-key text-amber-600"></i>
                <span>Keamanan Akun Admin &mdash; Email Login &amp; Kata Sandi</span>
            </h3>
            <p class="text-[11px] text-slate-500 mt-0.5">Ubah email login ke Gmail aktif mitra agar fitur Lupa Kata Sandi juga aktif untuk Admin, serta perbarui kata sandi akun Anda.</p>
        </div>

        @if($errors->has('admin_email'))
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first('admin_email') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.email') }}" method="POST" class="flex flex-col sm:flex-row items-end gap-3 pb-5 border-b border-slate-100">
            @csrf
            @method('PUT')
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Login Admin Aktif</label>
                <input type="email" name="admin_email" value="{{ old('admin_email', auth()->user()->email) }}" placeholder="Contoh: ailaashop.lampung@gmail.com" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:border-sage-600">
            </div>
            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs shadow-sm transition whitespace-nowrap">
                Simpan Email Admin
            </button>
        </form>

        @if($errors->has('current_password') || $errors->has('password'))
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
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
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Saat Ini <span class="text-rose-600">*</span></label>
                <input type="password" name="current_password" autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru <span class="text-rose-600">*</span></label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru <span class="text-rose-600">*</span></label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    <span>Perbarui Kata Sandi Admin</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Gmail SMTP Sender Settings Card (For Forgot Password Emails - No Vercel Needed) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-envelope-circle-check text-emerald-600"></i>
                    <span>Pengaturan Email Pengirim (Lupa Kata Sandi)</span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Atur akun Gmail pengirim langsung dari sini tanpa perlu membuka Vercel. Sandi aplikasi disimpan dalam bentuk terenkripsi.</p>
            </div>
            @if($storeInfo['smtp_email'] && $storeInfo['has_smtp_password'])
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold whitespace-nowrap">
                    ● Aktif
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold whitespace-nowrap">
                    Belum Diatur
                </span>
            @endif
        </div>

        @if($errors->has('smtp_email') || $errors->has('smtp_password'))
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                @error('smtp_email')
                    <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
                @error('smtp_password')
                    <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>
        @endif

        <form action="{{ route('admin.settings.smtp') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Gmail Pengirim <span class="text-rose-600">*</span></label>
                    <input type="email" name="smtp_email" value="{{ old('smtp_email', $storeInfo['smtp_email']) }}" placeholder="Contoh: ailaashop.lampung@gmail.com" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:border-sage-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        App Password Gmail (16 Huruf)
                        @if($storeInfo['has_smtp_password'])
                            <span class="text-emerald-600 font-normal">(Sudah tersimpan)</span>
                        @else
                            <span class="text-rose-600">*</span>
                        @endif
                    </label>
                    <input type="password" name="smtp_password" autocomplete="new-password" placeholder="{{ $storeInfo['has_smtp_password'] ? 'Kosongkan jika tidak ingin mengubah' : 'Contoh: abcd efgh ijkl mnop' }}" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono focus:outline-none focus:border-sage-600">
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 leading-relaxed">
                <strong>Cara mendapatkan App Password Gmail (Gratis):</strong>
                Buka <a href="https://myaccount.google.com/apppasswords" target="_blank" class="text-sage-700 font-bold underline">myaccount.google.com/apppasswords</a> &rarr; buat nama aplikasi <em>"Ailaa Shop"</em> &rarr; salin 16 huruf sandi yang muncul lalu tempel di kolom atas. Kapan pun ganti Gmail toko, tinggal ubah langsung di sini!
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Simpan Pengaturan Gmail Pengirim</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
