<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Models\SusEvaluation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin & Staff Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@ailaashop.com'],
            [
                'name' => 'Owner Ailaa Shop',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@ailaashop.com'],
            [
                'name' => 'Staff Inventori Ailaa',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '081234567891',
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'name' => 'Atasan Wanita',
                'slug' => 'atasan-wanita',
                'description' => 'Koleksi atasan dan blouse wanita berbahan katun lembut dengan desain manis untuk gaya harian.',
                'icon' => 'sparkles',
                'image' => '/storage/products/atasan-wanita-sage-floral.jpg',
            ],
            [
                'name' => 'Blazer & Outer',
                'slug' => 'blazer-dan-outer',
                'description' => 'Blazer wanita berpotongan rapi dan elegan untuk tampilan kantor, formal, maupun semi-formal.',
                'icon' => 'sparkles',
                'image' => '/storage/products/blazer-wanita-navy-tailored.jpg',
            ],
            [
                'name' => 'Kaos Tie Dye & Casual',
                'slug' => 'kaos-tie-dye-casual',
                'description' => 'Kaos tie dye penuh warna dan outfit kasual unisex yang nyaman untuk hangout dan aktivitas santai.',
                'icon' => 'shirt',
                'image' => '/storage/products/kaos-tie-dye-pastel-ocean.jpg',
            ],
            [
                'name' => 'Kemeja Pria',
                'slug' => 'kemeja-pria',
                'description' => 'Kemeja pria berbahan katun ringan dan adem dengan potongan rapi untuk kerja santai hingga akhir pekan.',
                'icon' => 'user',
                'image' => '/storage/products/kemeja-pria-katun-mint.jpg',
            ],
            [
                'name' => 'Koleksi Pilihan Ailaa',
                'slug' => 'koleksi-pilihan-ailaa',
                'description' => 'Kurasi fashion pilihan terbaik dari Ailaa Shop dengan kualitas bahan unggulan dan harga terjangkau.',
                'icon' => 'sun',
                'image' => '/storage/products/atasan-katun-floral-hitam.jpg',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::create($c);
        }

        // 3. Products & Variants
        $productsData = [
            // PRODUCT 1: Atasan Wanita Katun Sage Motif Floral
            [
                'category_id' => $categories['atasan-wanita']->id,
                'name' => 'Atasan Wanita Katun Sage Motif Floral',
                'slug' => 'atasan-wanita-katun-sage-motif-floral',
                'sku' => 'AIL-ATS-02',
                'description' => "Tampil segar, feminin, dan nyaman seharian dengan Atasan Wanita Katun Sage Motif Floral dari Ailaa Shop! Didesain dengan lengan pendek puff yang manis serta motif bunga mini yang elegan di atas warna hijau sage lembut. Bahan katun pilihan yang adem dan ringan membuatnya pas dipadukan dengan celana kain, jeans, maupun rok favorit Anda.\n\nDetail Ukuran (All Size):\n• Lingkar Dada (LD): 100 cm\n• Panjang Badan (PB): 60 cm\n• Bahan: Katun halus & adem",
                'price' => 40000,
                'cost_price' => 24000,
                'image' => '/storage/products/atasan-wanita-sage-floral.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 6,
                'variants' => [
                    ['size' => 'All Size (LD 100 / PB 60)', 'color' => 'Sage Floral', 'color_hex' => '#9caf88', 'price_adjustment' => 0, 'stock' => 4],
                    ['size' => 'All Size (LD 100 / PB 60)', 'color' => 'Cream Floral', 'color_hex' => '#f3eee3', 'price_adjustment' => 0, 'stock' => 12],
                ],
            ],

            // PRODUCT 2: Blazer Wanita Navy Tailored Minimalis
            [
                'category_id' => $categories['blazer-dan-outer']->id,
                'name' => 'Blazer Wanita Navy Tailored Minimalis',
                'slug' => 'blazer-wanita-navy-tailored-minimalis',
                'sku' => 'AIL-BLZ-02',
                'description' => "Lengkapi tampilan profesional dan berkelas Anda dengan Blazer Wanita Navy Tailored Minimalis koleksi Ailaa Shop! Hadir dengan kerah lapel tegas, dua kancing senada, serta potongan ramping yang memberi siluet rapi dan percaya diri. Cocok untuk rapat kantor, wawancara kerja, seminar, maupun gaya smart-casual.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 86 cm\n• Panjang Badan (PB): 58 cm\n• Warna: Deep Navy Blue",
                'price' => 90000,
                'cost_price' => 58000,
                'image' => '/storage/products/blazer-wanita-navy-tailored.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'Fit S-M (LD 86 / PB 58)', 'color' => 'Deep Navy', 'color_hex' => '#1e3a5f', 'price_adjustment' => 0, 'stock' => 3],
                    ['size' => 'Fit S-M (LD 86 / PB 58)', 'color' => 'Jet Black', 'color_hex' => '#18181b', 'price_adjustment' => 0, 'stock' => 10],
                ],
            ],

            // PRODUCT 3: Kaos Tie Dye Pastel Ocean Unisex
            [
                'category_id' => $categories['kaos-tie-dye-casual']->id,
                'name' => 'Kaos Tie Dye Pastel Ocean Unisex',
                'slug' => 'kaos-tie-dye-pastel-ocean-unisex',
                'sku' => 'AIL-KTD-02',
                'description' => "Gaya kasual yang cerah namun tetap lembut dengan Kaos Tie Dye Pastel Ocean Unisex dari Ailaa Shop! Menggabungkan gradasi warna sky blue, lavender lilac, dan mint yang estetik dalam pola spiral modern. Bahan kaos katun yang sejuk dan potongan santai membuatnya nyaman dipakai untuk jalan-jalan, nongkrong, atau bersantai di rumah.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 94 cm\n• Panjang Badan (PB): 74 cm\n• Gaya: Unisex Pastel Tie Dye",
                'price' => 80000,
                'cost_price' => 48000,
                'image' => '/storage/products/kaos-tie-dye-pastel-ocean.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size (LD 94 / PB 74)', 'color' => 'Pastel Ocean Swirl', 'color_hex' => '#93c5fd', 'price_adjustment' => 0, 'stock' => 5],
                    ['size' => 'All Size (LD 94 / PB 74)', 'color' => 'Lilac Mint Swirl', 'color_hex' => '#c4b5fd', 'price_adjustment' => 0, 'stock' => 11],
                ],
            ],

            // PRODUCT 4: Kemeja Pria Katun Sky Blue Lengan Pendek
            [
                'category_id' => $categories['kemeja-pria']->id,
                'name' => 'Kemeja Pria Katun Sky Blue Lengan Pendek',
                'slug' => 'kemeja-pria-katun-sky-blue-lengan-pendek',
                'sku' => 'AIL-KMJ-02',
                'description' => "Tampil bersih, rapi, dan maskulin dengan Kemeja Pria Katun Sky Blue Lengan Pendek dari Ailaa Shop! Terbuat dari katun pilihan yang breathable dan tidak mudah gerah dengan warna biru langit lembut yang cocok untuk berbagai kesempatan. Dilengkapi saku dada depan, ideal untuk kerja kasual, kuliah, hingga acara keluarga.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 102 cm\n• Panjang Badan (PB): 72 cm\n• Bahan: Katun lembut & adem",
                'price' => 55000,
                'cost_price' => 33000,
                'image' => '/storage/products/kemeja-pria-katun-sky.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 6,
                'variants' => [
                    ['size' => 'All Size (LD 102 / PB 72)', 'color' => 'Sky Blue Stripe', 'color_hex' => '#bae6fd', 'price_adjustment' => 0, 'stock' => 9],
                    ['size' => 'All Size (LD 102 / PB 72)', 'color' => 'Ice White', 'color_hex' => '#f8fafc', 'price_adjustment' => 0, 'stock' => 4],
                ],
            ],

            // PRODUCT 5: Blazer Wanita Putih Brokat Elegan
            [
                'category_id' => $categories['blazer-dan-outer']->id,
                'name' => 'Blazer Wanita Putih Brokat Elegan',
                'slug' => 'blazer-wanita-putih-brokat-elegan',
                'sku' => 'AIL-BLZ-01',
                'description' => "Tampil berkelas, rapi, dan memukau dengan Blazer Wanita Putih Brokat Elegan koleksi Ailaa Shop! Didesain dengan potongan tailored slim-fit yang mempertegas siluet tubuh, dilengkapi detail panel lace brokat mewah di kedua sisi depan serta satu kancing eksklusif. Sangat cocok untuk acara formal, kantor, presentasi, hingga semi-formal dinner.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 80 cm\n• Panjang Badan (PB): 55 cm\n• Warna: Broken White / Ivory Lace",
                'price' => 85000,
                'cost_price' => 55000,
                'image' => '/storage/products/blazer-wanita-putih-lace.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'Fit S (LD 80 / PB 55)', 'color' => 'Ivory White Lace', 'color_hex' => '#f8f5ef', 'price_adjustment' => 0, 'stock' => 8],
                ],
            ],

            // PRODUCT 6: Atasan Wanita Katun Motif Floral Hitam Putih
            [
                'category_id' => $categories['atasan-wanita']->id,
                'name' => 'Atasan Wanita Katun Motif Floral Hitam Putih',
                'slug' => 'atasan-wanita-katun-motif-floral-hitam-putih',
                'sku' => 'AIL-ATS-01',
                'description' => "Tampil manis, kasual, dan effortless setiap hari dengan Atasan Wanita Katun Motif Floral Hitam Putih dari Ailaa Shop! Didesain dengan motif bunga kecil klasik yang tak lekang oleh waktu serta potongan lengan puff yang memberi kesan feminin dan rapi. Menggunakan bahan katun pilihan yang ringan, adem, dan menyerap keringat—sangat nyaman dipadukan dengan celana jeans, kulot, maupun rok favorit Anda untuk kuliah, hangout, hingga aktivitas harian.\n\nDetail Ukuran (All Size):\n• Lingkar Dada (LD): 100 cm\n• Panjang Badan (PB): 60 cm\n• Bahan: Katun lembut & nyaman dipakai",
                'price' => 35000,
                'cost_price' => 22000,
                'image' => '/storage/products/atasan-katun-floral-hitam.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size (LD 100 / PB 60)', 'color' => 'Hitam Floral', 'color_hex' => '#18181b', 'price_adjustment' => 0, 'stock' => 12],
                ],
            ],

            // PRODUCT 7: Kaos Tie Dye Rainbow Retro Unisex
            [
                'category_id' => $categories['kaos-tie-dye-casual']->id,
                'name' => 'Kaos Tie Dye Rainbow Retro Unisex',
                'slug' => 'kaos-tie-dye-rainbow-retro-unisex',
                'sku' => 'AIL-KTD-01',
                'description' => "Bawa energi penuh warna ke gaya kasual Anda dengan Kaos Tie Dye Rainbow Retro dari Ailaa Shop! Hadir dengan perpaduan warna pelangi spiral yang vibrant dan sentuhan grafis vintage di bagian dada. Potongan panjang yang santai dan bahan kaos yang lembut membuatnya super nyaman untuk hangout, liburan, maupun outfit harian yang standout.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 90 cm\n• Panjang Badan (PB): 75 cm\n• Gaya: Casual Streetwear / Retro Tie Dye",
                'price' => 85000,
                'cost_price' => 52000,
                'image' => '/storage/products/kaos-tie-dye-rainbow.jpg',
                'is_brand_sendiri' => false,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size (LD 90 / PB 75)', 'color' => 'Rainbow Tie Dye', 'color_hex' => '#f97316', 'price_adjustment' => 0, 'stock' => 10],
                ],
            ],

            // PRODUCT 8: Kemeja Pria Katun Salur Mint Lengan Pendek
            [
                'category_id' => $categories['kemeja-pria']->id,
                'name' => 'Kemeja Pria Katun Salur Mint Lengan Pendek',
                'slug' => 'kemeja-pria-katun-salur-mint-lengan-pendek',
                'sku' => 'AIL-KMJ-01',
                'description' => "Simpel, bersih, dan selalu rapi dengan Kemeja Pria Katun Salur Mint Lengan Pendek dari Ailaa Shop! Terbuat dari bahan katun ringan yang adem dan menyerap keringat dengan motif garis tipis warna hijau mint lembut yang memberi kesan segar. Dilengkapi saku dada fungsional, pas dipakai untuk kerja santai, kuliah, maupun jalan-jalan akhir pekan.\n\nDetail Ukuran:\n• Lingkar Dada (LD): 100 cm\n• Panjang Badan (PB): 70 cm\n• Bahan: Katun ringan & adem",
                'price' => 50000,
                'cost_price' => 30000,
                'image' => '/storage/products/kemeja-pria-katun-mint.jpg',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size (LD 100 / PB 70)', 'color' => 'Soft Mint Stripe', 'color_hex' => '#d1fae5', 'price_adjustment' => 0, 'stock' => 14],
                ],
            ],
        ];

        $createdVariants = [];

        foreach ($productsData as $pData) {
            $variants = $pData['variants'];
            unset($pData['variants']);

            $product = Product::create($pData);

            foreach ($variants as $vData) {
                $sku = $product->sku . '-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $vData['color']), 0, 4)) . '-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $vData['size']), 0, 3));
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $sku,
                    'size' => $vData['size'],
                    'color' => $vData['color'],
                    'color_hex' => $vData['color_hex'] ?? '#333333',
                    'price_adjustment' => $vData['price_adjustment'],
                    'stock' => $vData['stock'],
                ]);

                // Initial stock log
                StockLog::create([
                    'product_variant_id' => $variant->id,
                    'type' => 'restock',
                    'quantity_change' => $vData['stock'],
                    'stock_before' => 0,
                    'stock_after' => $vData['stock'],
                    'reference' => 'INVENTORY-INITIAL-SETUP',
                    'notes' => 'Stok awal setup sistem prototipe',
                    'user_id' => $admin->id,
                ]);

                $createdVariants[] = $variant;
            }
        }

        // 4. Sample Realistic Orders to populate reports and charts
        $ordersSeed = [
            [
                'order_number' => 'ORD-20261026-001',
                'customer_name' => 'Siti Nurhaliza',
                'customer_email' => 'siti.nur@gmail.com',
                'customer_phone' => '081288997711',
                'shipping_address' => 'Jl. Anggrek No. 12, RT 03/RW 05, Kebayoran Baru',
                'shipping_city' => 'Jakarta Selatan',
                'shipping_province' => 'DKI Jakarta',
                'postal_code' => '12160',
                'shipping_courier' => 'J&T Express',
                'shipping_cost' => 15000,
                'payment_method' => 'bank_transfer',
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'notes' => 'Tolong dipacking kardus rapi ya kak, untuk kado.',
                'tracking_number' => 'JT8892102910',
                'created_at' => now()->subDays(6),
                'items' => [
                    ['variant_index' => 1, 'qty' => 1],
                    ['variant_index' => 15, 'qty' => 2],
                ],
            ],
            [
                'order_number' => 'ORD-20261028-002',
                'customer_name' => 'Dewi Rahmawati',
                'customer_email' => 'dewi.rahma@yahoo.com',
                'customer_phone' => '085712345678',
                'shipping_address' => 'Komplek Permata Hijau Blok C3 No. 8',
                'shipping_city' => 'Bandung',
                'shipping_province' => 'Jawa Barat',
                'postal_code' => '40135',
                'shipping_courier' => 'SiCepat REG',
                'shipping_cost' => 18000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'notes' => null,
                'tracking_number' => '002938192841',
                'created_at' => now()->subDays(4),
                'items' => [
                    ['variant_index' => 0, 'qty' => 2],
                    ['variant_index' => 7, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'ORD-20261030-003',
                'customer_name' => 'Ahmad Fauzi',
                'customer_email' => 'afauzi@gmail.com',
                'customer_phone' => '082199887766',
                'shipping_address' => 'Jl. Pahlawan No. 45, Sidokare',
                'shipping_city' => 'Sidoarjo',
                'shipping_province' => 'Jawa Timur',
                'postal_code' => '61214',
                'shipping_courier' => 'JNE Regular',
                'shipping_cost' => 22000,
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'order_status' => 'shipped',
                'notes' => 'Telepon dulu sebelum sampai.',
                'tracking_number' => 'JNE0918237123',
                'created_at' => now()->subDays(2),
                'items' => [
                    ['variant_index' => 18, 'qty' => 1],
                    ['variant_index' => 4, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'ORD-20261101-004',
                'customer_name' => 'Nadia Putri Amanda',
                'customer_email' => 'nadia.putri@gmail.com',
                'customer_phone' => '087811223344',
                'shipping_address' => 'Perum Griya Indah Asri Blok B No. 19',
                'shipping_city' => 'Semarang',
                'shipping_province' => 'Jawa Tengah',
                'postal_code' => '50183',
                'shipping_courier' => 'J&T Express',
                'shipping_cost' => 16000,
                'payment_method' => 'bank_transfer',
                'payment_status' => 'paid',
                'order_status' => 'processing',
                'notes' => 'Warna sage green sesuai foto ya min',
                'tracking_number' => null,
                'created_at' => now()->subDay(),
                'items' => [
                    ['variant_index' => 0, 'qty' => 1],
                    ['variant_index' => 14, 'qty' => 2],
                ],
            ],
            [
                'order_number' => 'ORD-20261102-005',
                'customer_name' => 'Rina Kartika',
                'customer_email' => 'rina.kartika@outlook.com',
                'customer_phone' => '081377889900',
                'shipping_address' => 'Jl. Diponegoro No. 88',
                'shipping_city' => 'Surabaya',
                'shipping_province' => 'Jawa Timur',
                'postal_code' => '60241',
                'shipping_courier' => 'SiCepat REG',
                'shipping_cost' => 14000,
                'payment_method' => 'bank_transfer',
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'notes' => 'Segera transfer ke BCA setelah ini.',
                'tracking_number' => null,
                'created_at' => now(),
                'items' => [
                    ['variant_index' => 2, 'qty' => 1],
                ],
            ],
        ];

        foreach ($ordersSeed as $oData) {
            $itemsData = $oData['items'];
            unset($oData['items']);

            $subtotal = 0;
            $orderItemsToInsert = [];

            foreach ($itemsData as $it) {
                $variant = $createdVariants[$it['variant_index']] ?? $createdVariants[0];
                $product = $variant->product;
                $unitPrice = $variant->effective_price;
                $lineSubtotal = $unitPrice * $it['qty'];
                $subtotal += $lineSubtotal;

                $orderItemsToInsert[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'variant_details' => "Ukuran: {$variant->size}, Warna: {$variant->color}",
                    'unit_price' => $unitPrice,
                    'quantity' => $it['qty'],
                    'subtotal' => $lineSubtotal,
                ];
            }

            $oData['subtotal'] = $subtotal;
            $oData['total_amount'] = $subtotal + $oData['shipping_cost'];

            $order = Order::create($oData);

            foreach ($orderItemsToInsert as $oItem) {
                $oItem['order_id'] = $order->id;
                OrderItem::create($oItem);
            }
        }

        // 5. Sample System Usability Scale (SUS) Responses (10 Varied Respondents)
        $sampleSus = [
            [
                'respondent_name' => 'Fathia Azzahra (Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 5, 'q2' => 2, 'q3' => 5, 'q4' => 1, 'q5' => 5,
                'q6' => 2, 'q7' => 4, 'q8' => 1, 'q9' => 4, 'q10' => 2,
                'comments' => 'Registrasi dan login akun pembeli sangat mudah, alamat pengiriman dan nomor rekening tersimpan aman sehingga checkout berikutnya jadi lebih cepat.',
            ],
            [
                'respondent_name' => 'Bambang Irawan (Admin Inventori)',
                'respondent_role' => 'Admin',
                'q1' => 4, 'q2' => 2, 'q3' => 5, 'q4' => 1, 'q5' => 4,
                'q6' => 1, 'q7' => 4, 'q8' => 2, 'q9' => 4, 'q10' => 1,
                'comments' => 'Login admin langsung diarahkan ke Dashboard Portal Admin tanpa login ulang, notifikasi stok menipis produk brand lokal sangat membantu restock.',
            ],
            [
                'respondent_name' => 'Anisa Maharani (Penguji Sistem)',
                'respondent_role' => 'Penguji',
                'q1' => 5, 'q2' => 1, 'q3' => 4, 'q4' => 2, 'q5' => 5,
                'q6' => 1, 'q7' => 5, 'q8' => 1, 'q9' => 4, 'q10' => 1,
                'comments' => 'Tampilan antarmuka rapi dan responsif. Pengurangan stok otomatis saat checkout dan proteksi halaman admin dari akun customer bekerja akurat.',
            ],
            [
                'respondent_name' => 'Rizky Pratama (Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 4, 'q2' => 2, 'q3' => 4, 'q4' => 2, 'q5' => 4,
                'q6' => 2, 'q7' => 4, 'q8' => 2, 'q9' => 5, 'q10' => 2,
                'comments' => 'Katalog pakaian brand lokal mudah dicari dan detail ukurannya jelas. Perlu daftar akun dulu sebelum checkout, tapi sangat baik untuk keamanan data alamat.',
            ],
            [
                'respondent_name' => 'Nadia Putri Lestari (Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 4, 'q2' => 2, 'q3' => 5, 'q4' => 2, 'q5' => 5,
                'q6' => 2, 'q7' => 4, 'q8' => 1, 'q9' => 4, 'q10' => 2,
                'comments' => 'Fitur simpan profil alamat dan rekening di halaman Akun Saya sangat membantu, riwayat pesanan juga bisa langsung dicek kembali kapan saja.',
            ],
            [
                'respondent_name' => 'Dedi Kurniawan (Admin Toko)',
                'respondent_role' => 'Admin',
                'q1' => 5, 'q2' => 1, 'q3' => 5, 'q4' => 2, 'q5' => 5,
                'q6' => 1, 'q7' => 4, 'q8' => 2, 'q9' => 4, 'q10' => 1,
                'comments' => 'Pengelolaan produk, upload foto baru, verifikasi bukti pembayaran, hingga cetak invoice semuanya terintegrasi rapi dalam satu portal admin.',
            ],
            [
                'respondent_name' => 'Salsa Nabila (Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 4, 'q2' => 3, 'q3' => 4, 'q4' => 2, 'q5' => 4,
                'q6' => 2, 'q7' => 4, 'q8' => 2, 'q9' => 4, 'q10' => 2,
                'comments' => 'Alur belanja dari pilih produk, login, keranjang, sampai upload bukti transfer cukup jelas. Mungkin ke depan bisa ditambah filter rentang harga.',
            ],
            [
                'respondent_name' => 'Hendra Wijaya (Penguji Sistem)',
                'respondent_role' => 'Penguji',
                'q1' => 4, 'q2' => 2, 'q3' => 4, 'q4' => 1, 'q5' => 4,
                'q6' => 2, 'q7' => 5, 'q8' => 2, 'q9' => 4, 'q10' => 2,
                'comments' => 'Pemisahan hak akses berbasis role (admin dan customer) sudah berjalan sesuai standar keamanan web, menu Portal Admin tidak tampil di sisi pembeli.',
            ],
            [
                'respondent_name' => 'Putri Rahmawati (Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 5, 'q2' => 2, 'q3' => 4, 'q4' => 1, 'q5' => 5,
                'q6' => 2, 'q7' => 4, 'q8' => 2, 'q9' => 5, 'q10' => 2,
                'comments' => 'Senang karena stok yang tampil sesuai kondisi asli dan ada tombol WhatsApp CS langsung jika ingin menanyakan detail ukuran baju.',
            ],
            [
                'respondent_name' => 'Arif Setiawan (Penguji Sistem)',
                'respondent_role' => 'Penguji',
                'q1' => 5, 'q2' => 1, 'q3' => 5, 'q4' => 1, 'q5' => 5,
                'q6' => 1, 'q7' => 4, 'q8' => 1, 'q9' => 5, 'q10' => 2,
                'comments' => 'Integrasi antara akun login, checkout, pengurangan stok otomatis, rollback saat pembatalan pesanan, dan laporan penjualan sangat konsisten.',
            ],
        ];

        foreach ($sampleSus as $sus) {
            $sus['score'] = SusEvaluation::calculateSus($sus);
            SusEvaluation::create($sus);
        }
    }
}
