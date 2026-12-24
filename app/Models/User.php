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
])]
#[Hidden(['password', 'remember_token'])]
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
        ];
    }
}
