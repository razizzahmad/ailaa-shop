<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /**
     * Show the "Forgot Password" request form.
     */
    public function showForgotForm(): View
    {
        $storeInfo = User::storePaymentInfo();

        return view('auth.forgot-password', compact('storeInfo'));
    }

    /**
     * Generate a secure reset token and send reset instructions via email.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tersebut belum terdaftar di sistem Ailaa Shop.',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
        $plainToken = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $plainToken,
            'email' => $user->email,
        ]);

        // Use Gmail SMTP configured dynamically in Admin Portal if present
        $dynamicSmtp = User::storeSmtpConfig();
        if ($dynamicSmtp) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => 'smtp.gmail.com',
                'mail.mailers.smtp.port' => 587,
                'mail.mailers.smtp.username' => $dynamicSmtp['email'],
                'mail.mailers.smtp.password' => $dynamicSmtp['password'],
                'mail.from.address' => $dynamicSmtp['email'],
                'mail.from.name' => 'Ailaa Shop',
            ]);
            Mail::purge('smtp');
        }

        try {
            Mail::send('emails.reset-password', [
                'user' => $user,
                'resetUrl' => $resetUrl,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Reset Kata Sandi Akun - Ailaa Shop');
            });

            if (config('mail.default') === 'log') {
                return back()->with('success', 'Permintaan reset kata sandi tercatat. Admin dapat mengaktifkan Gmail pengirim di Portal Admin → Rekening & Toko agar tautan otomatis masuk ke email, atau hubungi CS WhatsApp.');
            }

            return back()->with('success', 'Tautan reset kata sandi telah dikirim ke email ' . $user->email . '. Silakan cek Kotak Masuk atau folder Spam (berlaku 60 menit).');
        } catch (\Throwable $e) {
            return back()->with('error', 'Email gagal dikirim (periksa Gmail & App Password di Portal Admin → Rekening & Toko). Anda juga dapat menghubungi CS via WhatsApp.');
        }
    }

    /**
     * Show the form to create a new password using a valid reset token.
     */
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Verify reset token and update the user's password.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.exists' => 'Akun dengan email tersebut tidak ditemukan.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan reset kata sandi tidak valid atau sudah digunakan.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan reset kata sandi sudah kedaluwarsa (lebih dari 60 menit). Silakan minta tautan baru.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Kata sandi Anda berhasil direset! Silakan masuk menggunakan kata sandi baru.');
    }
}
