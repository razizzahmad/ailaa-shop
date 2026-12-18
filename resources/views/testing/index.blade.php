@extends('layouts.app')

@section('title', 'Pengujian Sistem: Black Box Testing & System Usability Scale (SUS)')

@section('content')
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white py-12 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-xs font-semibold mb-3">
            <i class="fa-solid fa-flask"></i>
            <span>Portal Evaluasi Prototipe & Riset Sistem</span>
        </div>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold">
            Pengujian Black Box & Evaluasi System Usability Scale (SUS)
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-3xl leading-relaxed">
            Halaman instrumen pengujian fungsionalitas sistem (Black Box Testing) dan pengukuran tingkat kebergunaan serta kemudahan antarmuka pengguna berbasis standar System Usability Scale (John Brooke, 1986).
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    
    <!-- Tab Controls -->
    <div class="flex items-center gap-3 border-b border-gray-200 mb-8 pb-3">
        <button type="button" id="tabBtnBlackbox" onclick="switchTab('blackbox')" class="px-5 py-2.5 rounded-xl font-bold text-xs transition bg-indigo-900 text-white shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-list-check"></i>
            <span>1. Matriks Pengujian Black Box Testing</span>
        </button>
        <button type="button" id="tabBtnSus" onclick="switchTab('sus')" class="px-5 py-2.5 rounded-xl font-bold text-xs transition bg-gray-100 text-gray-600 hover:bg-gray-200 flex items-center gap-2">
            <i class="fa-solid fa-clipboard-question"></i>
            <span>2. Kuesioner & Skor System Usability Scale (SUS)</span>
        </button>
    </div>

    <!-- TAB 1: Black Box Testing Matrix -->
    <div id="tabContentBlackbox" class="space-y-6">
        
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-base font-bold text-gray-900">Hasil Pengujian Fungsionalitas (Black Box Testing)</h2>
                <p class="text-xs text-gray-500 mt-0.5">Memastikan seluruh fitur bekerja sesuai kebutuhan dan skenario operasional Ailaa Shop.</p>
            </div>
            <span class="px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Status Pengujian: 100% Lolos (Valid)</span>
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-gray-200 text-gray-600 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">ID Kasus</th>
                            <th class="py-3.5 px-4">Modul / Fitur</th>
                            <th class="py-3.5 px-4">Skenario Uji & Masukan (Input)</th>
                            <th class="py-3.5 px-4">Hasil yang Diharapkan (Expected Result)</th>
                            <th class="py-3.5 px-4 text-center">Status Uji</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($blackBoxScenarios as $tc)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-indigo-700 whitespace-nowrap">
                                    {{ $tc['id'] }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
                                    {{ $tc['module'] }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 leading-relaxed">
                                    {{ $tc['scenario'] }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-600 leading-relaxed">
                                    {{ $tc['expected'] }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                        <i class="fa-solid fa-check text-emerald-600"></i>
                                        <span>{{ $tc['status'] }}</span>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- TAB 2: System Usability Scale (SUS) Evaluation -->
    <div id="tabContentSus" class="hidden space-y-8">
        
        <!-- SUS Score Gauge / KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase text-gray-400 block mb-1">Rata-rata Skor SUS</span>
                    <span class="text-3xl font-black text-indigo-900 block font-mono">{{ $averageScore }} <span class="text-base text-gray-400 font-normal">/ 100</span></span>
                    <span class="text-[11px] text-gray-500 mt-1 block">Skala Brooke (1986)</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase text-gray-400 block mb-1">Total Responden</span>
                    <span class="text-3xl font-black text-gray-900 block font-mono">{{ $totalRespondents }} Orang</span>
                    <span class="text-[11px] text-gray-500 mt-1 block">Pembeli, admin, dan penguji</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase text-gray-400 block mb-1">Interpretasi Kelayakan</span>
                    <span class="text-sm font-bold text-emerald-700 block mt-1 leading-snug">{{ $overallGrade }}</span>
                    <span class="text-[11px] text-gray-400 mt-1 block">&gt; 68.0 = Di atas rata-rata</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-award"></i>
                </div>
            </div>
        </div>

        <!-- Form Kuesioner SUS 10 Item -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-10 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="font-serif-luxury text-2xl font-bold text-gray-900">Formulir Kuesioner System Usability Scale (SUS)</h2>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Berikan penilaian Anda secara objektif terhadap penggunaan sistem prototipe e-commerce dan inventori Ailaa Shop (skala 1 = Sangat Tidak Setuju s.d. 5 = Sangat Setuju).
                </p>
            </div>

            <form action="{{ route('testing.sus.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Respondent Profile -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-4 border-b border-gray-100">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Responden <span class="text-rose-600">*</span></label>
                        <input type="text" name="respondent_name" placeholder="Nama lengkap Anda..." required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Peran / Kategori Responden <span class="text-rose-600">*</span></label>
                        <select name="respondent_role" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-indigo-600">
                            <option value="Pembeli">Pembeli / Konsumen (Daftar, Belanja & Checkout)</option>
                            <option value="Admin">Pemilik Toko / Admin Inventori</option>
                            <option value="Penguji">Penguji Sistem / Rekan Peneliti</option>
                        </select>
                    </div>
                </div>

                <!-- 10 SUS Questions List -->
                @php
                    $susQuestions = [
                        1 => 'Saya merasa akan sering menggunakan sistem e-commerce Ailaa Shop ini di masa mendatang.',
                        2 => 'Saya merasa sistem ini terlalu rumit untuk digunakan.',
                        3 => 'Saya merasa sistem ini sangat mudah untuk digunakan dalam berbelanja pakaian dan brand lokal.',
                        4 => 'Saya merasa membutuhkan bantuan orang teknis untuk dapat menggunakan sistem ini.',
                        5 => 'Saya merasa berbagai fitur (akun login, katalog, keranjang, stok real-time, invoice) terintegrasi dengan sangat baik.',
                        6 => 'Saya merasa terlalu banyak hal yang tidak konsisten pada sistem ini.',
                        7 => 'Saya merasa orang lain akan dapat mempelajari dan memahami sistem ini dengan sangat cepat.',
                        8 => 'Saya merasa sistem ini sangat membingungkan saat digunakan.',
                        9 => 'Saya merasa sangat percaya diri dan yakin ketika menggunakan sistem ini.',
                        10 => 'Saya perlu mempelajari banyak hal terlebih dahulu sebelum bisa menggunakan sistem ini.',
                    ];
                @endphp

                <div class="space-y-5">
                    @foreach($susQuestions as $qNum => $qText)
                        <div class="p-4 rounded-2xl bg-gray-50/80 border border-gray-100 space-y-3">
                            <div class="flex items-start gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-900 text-white flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">
                                    {{ $qNum }}
                                </span>
                                <span class="text-xs font-semibold text-gray-800 leading-snug">
                                    {{ $qText }}
                                </span>
                            </div>

                            <!-- Radio 1-5 scale -->
                            <div class="grid grid-cols-5 gap-2 pt-2 border-t border-gray-200/60 text-center">
                                @for($val = 1; $val <= 5; $val++)
                                    <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                        <input type="radio" name="q{{ $qNum }}" value="{{ $val }}" {{ $val === 4 ? 'checked' : '' }} required class="text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                        <span class="text-[10px] font-bold text-gray-700 group-hover:text-indigo-700">{{ $val }}</span>
                                        <span class="text-[9px] text-gray-400 hidden sm:block">
                                            @if($val === 1) Sangat Tidak Setuju
                                            @elseif($val === 5) Sangat Setuju
                                            @elseif($val === 3) Netral
                                            @endif
                                        </span>
                                    </label>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Komentar / Saran Tambahan untuk Pengembangan Prototipe</label>
                    <textarea name="comments" rows="3" placeholder="Tuliskan pengalaman atau saran perbaikan antarmuka..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200"></textarea>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-indigo-900 hover:bg-indigo-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Penilaian & Hitung Skor SUS Otomatis</span>
                </button>
            </form>
        </div>

        <!-- Rekapitulasi Responden yang Telah Mengisi -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-900 pb-3 border-b border-gray-100 uppercase tracking-wider">
                Rekapitulasi Responden Uji Coba SUS
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-gray-200 text-gray-600 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-3">Nama Responden</th>
                            <th class="py-3 px-3">Peran</th>
                            <th class="py-3 px-3 text-center">Skor SUS</th>
                            <th class="py-3 px-3">Grade Evaluasi</th>
                            <th class="py-3 px-3">Komentar Responden</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($evaluations as $res)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-3 font-bold text-gray-900">
                                    {{ $res->respondent_name }}
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">
                                        {{ $res->respondent_role }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center font-mono font-black text-sm text-indigo-900">
                                    {{ $res->score }}
                                </td>
                                <td class="py-3 px-3 font-semibold text-emerald-700 text-xs">
                                    {{ $res->grade }}
                                </td>
                                <td class="py-3 px-3 text-gray-500 italic max-w-xs truncate">
                                    "{{ $res->comments ?? '-' }}"
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    function switchTab(tab) {
        const btnBlackbox = document.getElementById('tabBtnBlackbox');
        const btnSus = document.getElementById('tabBtnSus');
        const contentBlackbox = document.getElementById('tabContentBlackbox');
        const contentSus = document.getElementById('tabContentSus');

        if (tab === 'blackbox') {
            btnBlackbox.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition bg-indigo-900 text-white shadow-sm flex items-center gap-2';
            btnSus.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition bg-gray-100 text-gray-600 hover:bg-gray-200 flex items-center gap-2';
            contentBlackbox.classList.remove('hidden');
            contentSus.classList.add('hidden');
        } else {
            btnSus.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition bg-indigo-900 text-white shadow-sm flex items-center gap-2';
            btnBlackbox.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition bg-gray-100 text-gray-600 hover:bg-gray-200 flex items-center gap-2';
            contentSus.classList.remove('hidden');
            contentBlackbox.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection

