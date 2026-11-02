<?php

namespace App\Http\Controllers;

use App\Models\SusEvaluation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestingController extends Controller
{
    /**
     * Display Black Box test scenario matrix and System Usability Scale (SUS) interface.
     */
    public function index(): View
    {
        $evaluations = SusEvaluation::latest()->get();

        $averageScore = $evaluations->count() > 0 ? round($evaluations->avg('score'), 2) : 0;
        $totalRespondents = $evaluations->count();

        // Determine general SUS grade based on average
        $overallGrade = 'Belum Ada Data';
        if ($averageScore >= 80.3) {
            $overallGrade = 'Grade A (Sangat Baik / Excellent - Usability Sangat Tinggi)';
        } elseif ($averageScore >= 68.0) {
            $overallGrade = 'Grade B (Baik / Good - Di Atas Rata-rata Industri)';
        } elseif ($averageScore >= 51.0) {
            $overallGrade = 'Grade C (Cukup / OK)';
        } elseif ($averageScore > 0) {
            $overallGrade = 'Grade D/F (Perlu Peningkatan)';
        }

        // Black Box Testing Scenarios (Predefined according to software testing methodology)
        $blackBoxScenarios = [
            [
                'id' => 'TC-01',
                'module' => 'Katalog & Filter',
                'scenario' => 'Pengguna memilih kategori "Mukena Brand Sendiri" pada katalog',
                'expected' => 'Sistem hanya menampilkan daftar produk mukena brand lokal Ailaa Shop',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-02',
                'module' => 'Detail Produk & Varian',
                'scenario' => 'Pengguna memilih kombinasi Ukuran dan Warna pada produk',
                'expected' => 'Sistem menampilkan ketersediaan stok real-time varian terpilih dan memperbarui batas maksimal kuantitas',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-03',
                'module' => 'Keranjang Belanja',
                'scenario' => 'Pengguna memasukkan produk ke keranjang tanpa melakukan registrasi akun (Guest Cart)',
                'expected' => 'Item berhasil tersimpan di keranjang sesi dengan validasi stok varian tanpa error login',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-04',
                'module' => 'Checkout & Inventori',
                'scenario' => 'Pengguna mengisi formulir checkout dan mengonfirmasi pesanan 2 unit mukena',
                'expected' => 'Pesanan berhasil terbuat (Nomor Order unik) dan stok varian di inventori otomatis berkurang 2 unit secara atomic',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-05',
                'module' => 'Peringatan Stok Menipis',
                'scenario' => 'Stok produk mukena brand sendiri berkurang hingga mencapai atau di bawah batas ambang (min_stock_alert)',
                'expected' => 'Dashboard admin dan inventori otomatis memunculkan notifikasi peringatan stok menipis khusus brand sendiri untuk produksi ulang',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-06',
                'module' => 'Restock Inventori',
                'scenario' => 'Admin menambahkan stok baru varian mukena pasca produksi ulang melalui modal Quick Restock',
                'expected' => 'Stok varian bertambah seketika dan riwayat penambahan tercatat otomatis pada Stock Audit Log',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-07',
                'module' => 'Pembatalan & Rollback',
                'scenario' => 'Admin mengubah status pesanan menjadi "Dibatalkan" (Cancelled)',
                'expected' => 'Sistem secara otomatis mengembalikan (rollback) stok ke varian terkait dan mencatat audit log pembatalan',
                'status' => 'Berhasil (Pass)',
            ],
            [
                'id' => 'TC-08',
                'module' => 'Pelacakan Pesanan',
                'scenario' => 'Pembeli memasukkan Nomor Pesanan dan No. WhatsApp pada halaman Lacak Pesanan',
                'expected' => 'Sistem menampilkan status terkini, rincian produk, dan timeline pengiriman pesanan',
                'status' => 'Berhasil (Pass)',
            ],
        ];

        return view('testing.index', compact(
            'blackBoxScenarios',
            'evaluations',
            'averageScore',
            'totalRespondents',
            'overallGrade'
        ));
    }

    /**
     * Store new System Usability Scale (SUS) questionnaire response.
     */
    public function storeSus(Request $request): RedirectResponse
    {
        $request->validate([
            'respondent_name' => 'required|string|max:100',
            'respondent_role' => 'required|string',
            'q1' => 'required|integer|between:1,5',
            'q2' => 'required|integer|between:1,5',
            'q3' => 'required|integer|between:1,5',
            'q4' => 'required|integer|between:1,5',
            'q5' => 'required|integer|between:1,5',
            'q6' => 'required|integer|between:1,5',
            'q7' => 'required|integer|between:1,5',
            'q8' => 'required|integer|between:1,5',
            'q9' => 'required|integer|between:1,5',
            'q10' => 'required|integer|between:1,5',
            'comments' => 'nullable|string|max:500',
        ]);

        $score = SusEvaluation::calculateSus($request->only([
            'q1', 'q2', 'q3', 'q4', 'q5', 'q6', 'q7', 'q8', 'q9', 'q10',
        ]));

        SusEvaluation::create([
            'respondent_name' => $request->respondent_name,
            'respondent_role' => $request->respondent_role,
            'q1' => (int) $request->q1,
            'q2' => (int) $request->q2,
            'q3' => (int) $request->q3,
            'q4' => (int) $request->q4,
            'q5' => (int) $request->q5,
            'q6' => (int) $request->q6,
            'q7' => (int) $request->q7,
            'q8' => (int) $request->q8,
            'q9' => (int) $request->q9,
            'q10' => (int) $request->q10,
            'score' => $score,
            'comments' => $request->comments,
        ]);

        return redirect()->route('testing.index')
            ->with('success', "Terima kasih! Kuesioner SUS Anda berhasil disimpan dengan Skor SUS: {$score} / 100.");
    }
}
