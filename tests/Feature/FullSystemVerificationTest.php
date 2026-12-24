<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Models\SusEvaluation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullSystemVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Category $category;
    private Product $product;
    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Owner Ailaa Shop',
            'email' => 'admin@ailaashop.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->customer = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'pembeli@example.com',
            'phone' => '082279156932',
            'address' => 'Jl. Raden Intan No. 12',
            'city' => 'Bandar Lampung',
            'province' => 'Lampung',
            'postal_code' => '35111',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Pembeli Uji',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $this->category = Category::create([
            'name' => 'Atasan Wanita',
            'slug' => 'atasan-wanita',
            'description' => 'Koleksi atasan wanita katun',
            'icon' => 'sparkles',
            'image' => '/storage/products/atasan-wanita-sage-floral.jpg',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Atasan Wanita Katun Sage Floral',
            'slug' => 'atasan-wanita-katun-sage-floral',
            'sku' => 'AIL-TST-01',
            'description' => 'Atasan katun lembut untuk harian.',
            'price' => 40000,
            'cost_price' => 24000,
            'image' => '/storage/products/atasan-wanita-sage-floral.jpg',
            'is_brand_sendiri' => true,
            'min_stock_alert' => 5,
            'is_active' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'AIL-TST-01-SGE-ALL',
            'size' => 'All Size (LD 100 / PB 60)',
            'color' => 'Sage Floral',
            'color_hex' => '#9caf88',
            'price_adjustment' => 0,
            'stock' => 10,
        ]);
    }

    public function test_public_storefront_pages_render_properly(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Ailaa Shop');
        $this->get('/katalog')->assertStatus(200)->assertSee($this->product->name);
        $this->get('/katalog?category=atasan-wanita&brand_sendiri=1&search=Sage')
            ->assertStatus(200)
            ->assertSee($this->product->name);
        $this->get('/produk/' . $this->product->slug)
            ->assertStatus(200)
            ->assertSee('Sage Floral');
        $this->get('/lacak-pesanan')->assertStatus(200);
        $this->get('/pengujian-sistem')->assertStatus(200);
    }

    public function test_cart_add_update_stock_validation_and_remove(): void
    {
        // Add 2 units to cart
        $this->post('/keranjang/tambah', [
            'variant_id' => $this->variant->id,
            'quantity' => 2,
        ])->assertRedirect('/keranjang');

        $this->get('/keranjang')
            ->assertStatus(200)
            ->assertSee($this->product->name);

        // Update quantity to 3
        $this->post('/keranjang/update', [
            'variant_id' => $this->variant->id,
            'quantity' => 3,
        ])->assertRedirect();

        $this->assertSame(3, session('cart')[$this->variant->id]['quantity']);

        // Exceeding stock should fail with error flash
        $this->post('/keranjang/update', [
            'variant_id' => $this->variant->id,
            'quantity' => 99,
        ])->assertSessionHas('error');

        // Remove item
        $this->post('/keranjang/hapus', [
            'variant_id' => $this->variant->id,
        ])->assertRedirect();

        $this->assertEmpty(session('cart'));
    }

    public function test_customer_checkout_deducts_stock_and_records_order_and_log(): void
    {
        $this->actingAs($this->customer)
            ->post('/keranjang/tambah', [
                'variant_id' => $this->variant->id,
                'quantity' => 2,
            ]);

        $this->actingAs($this->customer)
            ->get('/checkout')
            ->assertStatus(200)
            ->assertSee($this->customer->name)
            ->assertSee('1234567890');

        $response = $this->actingAs($this->customer)->post('/checkout', [
            'customer_name' => $this->customer->name,
            'customer_phone' => $this->customer->phone,
            'customer_email' => $this->customer->email,
            'shipping_address' => $this->customer->address,
            'shipping_city' => $this->customer->city,
            'shipping_province' => $this->customer->province,
            'postal_code' => $this->customer->postal_code,
            'shipping_courier' => 'J&T Express',
            'payment_method' => 'bank_transfer',
            'customer_bank_name' => 'BCA',
            'customer_bank_account' => '1234567890',
            'save_profile' => 1,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame($this->customer->id, $order->user_id);
        $this->assertEquals(80000, (float) $order->subtotal);
        $this->assertEquals(95000, (float) $order->total_amount);

        // Stock must be deducted automatically from 10 -> 8
        $this->variant->refresh();
        $this->assertSame(8, $this->variant->stock);

        // Stock log recorded
        $this->assertTrue(StockLog::where('product_variant_id', $this->variant->id)
            ->where('type', 'sale')
            ->where('quantity_change', -2)
            ->exists());

        $response->assertRedirect('/pesanan/' . $order->order_number);

        // Invoice page accessible
        $this->actingAs($this->customer)
            ->get('/pesanan/' . $order->order_number)
            ->assertStatus(200)
            ->assertSee($order->order_number);

        // Track order works
        $this->get('/lacak-pesanan?order_number=' . $order->order_number . '&phone=' . $this->customer->phone)
            ->assertStatus(200)
            ->assertSee($order->order_number);

        // Account page shows order history
        $this->actingAs($this->customer)
            ->get('/akun')
            ->assertStatus(200)
            ->assertSee($order->order_number);
    }

    public function test_admin_pages_restock_product_crud_order_status_and_reports(): void
    {
        // Admin pages all return 200
        $this->actingAs($this->admin)->get('/admin')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/inventori')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/inventori/riwayat')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/produk')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/produk/tambah')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/produk/' . $this->product->id . '/edit')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/pesanan')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/laporan')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/laporan/cetak?period=today')->assertStatus(200)->assertSee('Hari Ini');
        $this->actingAs($this->admin)->get('/admin/laporan/cetak?period=last_7_days')->assertStatus(200)->assertSee('7 Hari Terakhir');
        $this->actingAs($this->admin)->get('/admin/laporan/cetak?period=this_month')->assertStatus(200)->assertSee('Bulan Ini');
        $this->actingAs($this->admin)->get('/admin/laporan/cetak?period=last_month')->assertStatus(200)->assertSee('Bulan Lalu');

        // Store Bank & Contact Settings in Admin Portal
        $this->actingAs($this->admin)->get('/admin/pengaturan')->assertStatus(200);
        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'bank_name' => 'Mandiri',
            'bank_account_number' => '137-00-9988-7766',
            'bank_account_name' => 'Ailaa Shop Baru',
            'phone' => '0897-2233-456',
            'address' => 'Jl. ZA Pagar Alam No.10, Labuhan Ratu, Bandar Lampung 35142',
        ])->assertRedirect();

        $this->assertSame('Mandiri', User::storePaymentInfo()['bank_name']);
        $this->assertSame('137-00-9988-7766', User::storePaymentInfo()['bank_account_number']);

        // Quick Restock (+5 units: 10 -> 15)
        $this->actingAs($this->admin)->post('/admin/inventori/restock', [
            'variant_id' => $this->variant->id,
            'type' => 'restock',
            'quantity' => 5,
            'notes' => 'Restock produksi baru',
        ])->assertRedirect();

        $this->variant->refresh();
        $this->assertSame(15, $this->variant->stock);

        // Order cancellation by admin rolls back stock automatically
        $this->actingAs($this->customer)->post('/keranjang/tambah', [
            'variant_id' => $this->variant->id,
            'quantity' => 3,
        ]);
        $this->actingAs($this->customer)->post('/checkout', [
            'customer_name' => $this->customer->name,
            'customer_phone' => $this->customer->phone,
            'customer_email' => $this->customer->email,
            'shipping_address' => $this->customer->address,
            'shipping_city' => $this->customer->city,
            'shipping_province' => $this->customer->province,
            'postal_code' => $this->customer->postal_code,
            'shipping_courier' => 'J&T Express',
            'payment_method' => 'cod',
        ]);
        $order = Order::latest('id')->first();
        $this->variant->refresh();
        $this->assertSame(12, $this->variant->stock);

        $this->actingAs($this->admin)->get('/admin/pesanan/' . $order->id)->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/pesanan/' . $order->id . '/cetak')->assertStatus(200);
        $this->actingAs($this->admin)->put('/admin/pesanan/' . $order->id . '/status', [
            'order_status' => 'cancelled',
            'payment_status' => 'unpaid',
            'cancellation_reason' => 'Pembeli batal pesan',
        ])->assertRedirect();

        $this->variant->refresh();
        $this->assertSame(15, $this->variant->stock);

        // Create product with uploaded fake image
        Storage::fake('public');
        $this->actingAs($this->admin)->post('/admin/produk', [
            'name' => 'Blazer Uji Baru',
            'category_id' => $this->category->id,
            'price' => 85000,
            'cost_price' => 50000,
            'min_stock_alert' => 5,
            'description' => 'Blazer uji coba.',
            'image' => UploadedFile::fake()->image('blazer.jpg'),
            'is_brand_sendiri' => 1,
            'variants' => [
                [
                    'size' => 'Fit S (LD 80 / PB 55)',
                    'color' => 'Ivory',
                    'color_hex' => '#ffffff',
                    'price_adjustment' => 0,
                    'stock' => 7,
                ],
            ],
        ])->assertRedirect('/admin/produk');

        $newProduct = Product::where('name', 'Blazer Uji Baru')->first();
        $this->assertNotNull($newProduct);
        $this->assertStringContainsString('/storage/products/', $newProduct->getRawOriginal('image'));
    }

    public function test_sus_evaluation_submission_calculates_score(): void
    {
        $payload = [
            'respondent_name' => 'Responden Uji',
            'respondent_role' => 'Pelanggan',
            'feedback' => 'Sangat mudah digunakan.',
        ];
        for ($i = 1; $i <= 10; $i++) {
            // Odd questions = 5, Even questions = 1 -> SUS score = 100
            $payload["q{$i}"] = ($i % 2 === 1) ? 5 : 1;
        }

        $this->post('/pengujian-sistem/sus', $payload)->assertRedirect();

        $eval = SusEvaluation::where('respondent_name', 'Responden Uji')->first();
        $this->assertNotNull($eval);
        $this->assertEquals(100.0, (float) $eval->score);
    }
}
