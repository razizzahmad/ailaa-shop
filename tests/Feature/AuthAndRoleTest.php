<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_does_not_see_portal_admin_and_is_redirected_from_protected_routes(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Portal Admin');
        $response->assertSee('Masuk');
        $response->assertSee('Daftar');

        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/akun')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_public_registration_always_creates_customer_with_protected_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Pembeli',
            'email' => 'siti@example.com',
            'phone' => '082279156932',
            'address' => 'Jl. Raden Intan No. 10',
            'city' => 'Bandar Lampung',
            'province' => 'Lampung',
            'postal_code' => '35111',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Siti Pembeli',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin', // Attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect('/');

        $user = User::where('email', 'siti@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertSame('Jl. Raden Intan No. 10', $user->address);
        $this->assertSame('BCA', $user->bank_name);
        $this->assertSame('1234567890', $user->bank_account_number);
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_can_access_account_but_is_blocked_from_admin_portal(): void
    {
        $customer = User::create([
            'name' => 'Pembeli Biasa',
            'email' => 'customer@example.com',
            'phone' => '081200000001',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $this->post('/login', [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->actingAs($customer)->get('/')
            ->assertStatus(200)
            ->assertDontSee('Portal Admin')
            ->assertSee('Pembeli Biasa');

        $this->actingAs($customer)->get('/akun')->assertStatus(200);
        $this->actingAs($customer)->get('/admin')->assertRedirect('/');
        $this->actingAs($customer)->get('/admin/inventori')->assertRedirect('/');
    }

    public function test_admin_login_redirects_directly_to_admin_dashboard_without_second_login(): void
    {
        $admin = User::create([
            'name' => 'Owner Ailaa Shop',
            'email' => 'admin@ailaashop.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@ailaashop.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/')
            ->assertStatus(200)
            ->assertSee('Portal Admin');
    }

    public function test_authenticated_users_can_change_password_with_valid_current_password(): void
    {
        $customer = User::create([
            'name' => 'Pembeli Ganti Sandi',
            'email' => 'ganti@example.com',
            'phone' => '081200000002',
            'password' => Hash::make('lama123'),
            'role' => 'customer',
        ]);

        // Wrong current password must fail cleanly and render the error message (no 500)
        $this->actingAs($customer)
            ->from('/akun')
            ->followingRedirects()
            ->put('/akun/password', [
                'current_password' => 'salah999',
                'password' => 'baru1234',
                'password_confirmation' => 'baru1234',
            ])
            ->assertStatus(200)
            ->assertSee('Kata sandi saat ini tidak sesuai.');

        // Valid current password succeeds
        $this->actingAs($customer)->put('/akun/password', [
            'current_password' => 'lama123',
            'password' => 'baru1234',
            'password_confirmation' => 'baru1234',
        ])->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('baru1234', $customer->password));
    }

    public function test_forgot_password_reset_flow_and_admin_email_update(): void
    {
        $admin = User::create([
            'name' => 'Owner Ailaa Shop',
            'email' => 'admin@ailaashop.com',
            'phone' => '0897-2233-456',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Admin updates email from dummy to real Gmail directly in Admin Portal
        $this->actingAs($admin)->put('/admin/pengaturan/email', [
            'admin_email' => 'ailaashop.real@gmail.com',
        ])->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('ailaashop.real@gmail.com', $admin->email);

        // Forgot password request creates token for the new email
        $this->get('/lupa-password')->assertStatus(200);
        $this->post('/lupa-password', [
            'email' => 'ailaashop.real@gmail.com',
        ])->assertSessionHas('success');

        $this->assertTrue(DB::table('password_reset_tokens')->where('email', 'ailaashop.real@gmail.com')->exists());

        // Admin can also configure encrypted Gmail SMTP sender directly from Admin Portal
        $this->actingAs($admin)->put('/admin/pengaturan/smtp', [
            'smtp_email' => 'ailaashop.sender@gmail.com',
            'smtp_password' => 'abcd efgh ijkl mnop',
        ])->assertSessionHas('success');

        $smtpConfig = User::storeSmtpConfig();
        $this->assertNotNull($smtpConfig);
        $this->assertSame('ailaashop.sender@gmail.com', $smtpConfig['email']);
        $this->assertSame('abcdefghijklmnop', $smtpConfig['password']);

        // Reset password with known token succeeds
        $token = 'test-reset-token-123456';
        DB::table('password_reset_tokens')->where('email', 'ailaashop.real@gmail.com')->update([
            'token' => Hash::make($token),
        ]);

        $this->get('/reset-password/' . $token . '?email=ailaashop.real@gmail.com')->assertStatus(200);
        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'ailaashop.real@gmail.com',
            'password' => 'sandibaru99',
            'password_confirmation' => 'sandibaru99',
        ])->assertRedirect('/login');

        $admin->refresh();
        $this->assertTrue(Hash::check('sandibaru99', $admin->password));
        $this->assertFalse(DB::table('password_reset_tokens')->where('email', 'ailaashop.real@gmail.com')->exists());
    }
}
