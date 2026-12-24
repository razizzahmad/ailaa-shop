<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Kata Sandi - Ailaa Shop</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 24px; color: #1e293b;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 28px;">
        <h2 style="margin: 0 0 8px; color: #344634; font-family: Georgia, serif;">Ailaa Shop</h2>
        <p style="font-size: 13px; color: #64748b; margin-top: 0;">Permintaan Reset Kata Sandi Akun</p>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 16px 0;">

        <p style="font-size: 14px; line-height: 1.6;">
            Halo <strong>{{ $user->name }}</strong>,
        </p>
        <p style="font-size: 14px; line-height: 1.6;">
            Kami menerima permintaan untuk mereset kata sandi akun Ailaa Shop Anda (<strong>{{ $user->email }}</strong>). Klik tombol di bawah ini untuk membuat kata sandi baru:
        </p>

        <div style="text-align: center; margin: 24px 0;">
            <a href="{{ $resetUrl }}" style="display: inline-block; background-color: #3e573e; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; padding: 12px 24px; border-radius: 10px;">
                Reset Kata Sandi Saya
            </a>
        </div>

        <p style="font-size: 12px; color: #64748b; line-height: 1.6;">
            Tautan ini hanya berlaku selama <strong>60 menit</strong>. Jika Anda tidak merasa meminta reset kata sandi, abaikan email ini — akun Anda tetap aman.
        </p>
        <p style="font-size: 11px; color: #94a3b8; word-break: break-all;">
            Jika tombol tidak berfungsi, salin tautan ini ke browser:<br>
            {{ $resetUrl }}
        </p>
    </div>
</body>
</html>
