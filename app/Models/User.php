<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'phone',
    'address',
    'city',
    'province',
    'postal_code',
    'bank_name',
    'bank_account_number',
    'bank_account_name',
    'smtp_email',
    'smtp_password',
])]
#[Hidden(['password', 'remember_token', 'smtp_password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine whether this user has admin/staff privileges.
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'staff'], true);
    }

    /**
     * Determine whether this user is a customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Orders placed by this customer.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Retrieve store bank account and contact settings from the primary admin account.
     *
     * @return array{bank_name: string, bank_account_number: string, bank_account_name: string, phone: string, address: string}
     */
    public static function storePaymentInfo(): array
    {
        $owner = self::where('role', 'admin')->orderBy('id')->first();

        return [
            'bank_name' => $owner?->bank_name ?: 'BCA',
            'bank_account_number' => $owner?->bank_account_number ?: '829-102-9100',
            'bank_account_name' => $owner?->bank_account_name ?: 'Ailaa Shop Official',
            'phone' => $owner?->phone ?: '0897-2233-456',
            'address' => $owner?->address ?: 'Jl. ZA Pagar Alam No.10, Labuhan Ratu, Bandar Lampung 35142',
            'smtp_email' => $owner?->smtp_email,
            'has_smtp_password' => ! empty($owner?->smtp_password),
        ];
    }

    /**
     * Retrieve decrypted Gmail SMTP credentials configured by admin, if available.
     *
     * @return array{email: string, password: string}|null
     */
    public static function storeSmtpConfig(): ?array
    {
        $owner = self::where('role', 'admin')->orderBy('id')->first();

        if (! $owner || empty($owner->smtp_email) || empty($owner->smtp_password)) {
            return null;
        }

        try {
            $decrypted = Crypt::decryptString($owner->smtp_password);
        } catch (\Throwable) {
            return null;
        }

        return [
            'email' => $owner->smtp_email,
            'password' => $decrypted,
        ];
    }
}
