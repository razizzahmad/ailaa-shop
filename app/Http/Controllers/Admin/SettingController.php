<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show store bank account & profile settings page in Admin Portal.
     */
    public function index(): View
    {
        $storeInfo = User::storePaymentInfo();

        return view('admin.settings.index', compact('storeInfo'));
    }

    /**
     * Update store bank account & contact settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:60',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $owner = User::where('role', 'admin')->orderBy('id')->first() ?? Auth::user();

        $owner->update([
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => $validated['bank_account_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ]);

        return back()->with('success', 'Pengaturan rekening bank & informasi toko berhasil diperbarui! Perubahan langsung tampil di halaman Checkout & Invoice pembeli.');
    }

    /**
     * Update the currently logged-in admin's login email address.
     */
    public function updateAdminEmail(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'admin_email' => 'required|email|max:150|unique:users,email,' . $user->id,
        ], [
            'admin_email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'email' => $validated['admin_email'],
        ]);

        return back()->with('success', 'Email login Admin berhasil diubah menjadi ' . $validated['admin_email'] . '. Email ini sekarang dapat digunakan untuk login dan fitur Lupa Kata Sandi!');
    }

    /**
     * Update encrypted Gmail SMTP sender credentials from Admin Portal (no Vercel/code edit needed).
     */
    public function updateSmtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'smtp_email' => 'required|email|max:150',
            'smtp_password' => 'nullable|string|min:8|max:100',
        ], [
            'smtp_email.required' => 'Alamat Gmail pengirim wajib diisi.',
            'smtp_password.min' => 'App Password Gmail minimal 8 karakter (biasanya 16 karakter).',
        ]);

        $owner = User::where('role', 'admin')->orderBy('id')->first() ?? Auth::user();

        $updateData = [
            'smtp_email' => $validated['smtp_email'],
        ];

        if ($request->filled('smtp_password')) {
            // Strip spaces from Google's 16-char App Password format (e.g. "abcd efgh ijkl mnop")
            $cleanPass = preg_replace('/\s+/', '', $validated['smtp_password']);
            $updateData['smtp_password'] = Crypt::encryptString($cleanPass);
        } elseif (empty($owner->smtp_password)) {
            return back()->withErrors([
                'smtp_password' => 'App Password Gmail wajib diisi saat pertama kali mengaktifkan pengirim email.',
            ]);
        }

        $owner->update($updateData);

        return back()->with('success', 'Pengaturan Gmail pengirim Lupa Kata Sandi berhasil disimpan & terenkripsi! Website kini otomatis mengirim email reset menggunakan ' . $validated['smtp_email'] . '.');
    }
}
