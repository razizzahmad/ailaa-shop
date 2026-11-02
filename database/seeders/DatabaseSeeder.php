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
                'name' => 'Mukena Brand Sendiri',
                'slug' => 'mukena-brand-sendiri',
                'description' => 'Koleksi mukena eksklusif produksi brand Ailaa Shop dengan bahan premium dan jahitan rapi.',
                'icon' => 'sparkles',
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Gamis & Abaya',
                'slug' => 'gamis-dan-abaya',
                'description' => 'Busana muslimah anggun, flowy, adem dan wudhu friendly untuk acara formal maupun santai.',
                'icon' => 'sparkles',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Tunik & Blouse',
                'slug' => 'tunik-dan-blouse',
                'description' => 'Atasan modern dan modest yang nyaman dipadukan untuk aktivitas sehari-hari dan kerja.',
                'icon' => 'shirt',
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Hijab & Pashmina',
                'slug' => 'hijab-dan-pashmina',
                'description' => 'Hijab segi empat dan pashmina ceruty premium, mudah dibentuk, tidak panas, dan warna earth tone.',
                'icon' => 'sun',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Busana Pria / Koko',
                'slug' => 'busana-pria-koko',
                'description' => 'Baju koko modern, kurta katun madinah berkualitas untuk ibadah dan hari raya.',
                'icon' => 'user',
                'image' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::create($c);
        }

        // 3. Products & Variants
        $productsData = [
            // PRODUCT 1: Mukena Silk Premium 2-in-1 (Brand Sendiri)
            [
                'category_id' => $categories['mukena-brand-sendiri']->id,
                'name' => 'Mukena Silk Premium Ailaa 2-in-1',
                'slug' => 'mukena-silk-premium-ailaa-2-in-1',
                'sku' => 'AIL-MKN-01',
                'description' => 'Mukena 2-in-1 eksklusif signature Ailaa Shop berbahan Armani Silk premium yang jatuh, berkilau mewah lembut, dan sangat adem. Dilengkapi resleting di bagian leher untuk dipakai dengan atau tanpa tudung. Termasuk pouch mewah dan sajadah mini.',
                'price' => 285000,
                'cost_price' => 165000,
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 6,
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Sage Green', 'color_hex' => '#9caf88', 'price_adjustment' => 0, 'stock' => 3], // LOW STOCK ALERT!
                    ['size' => 'All Size', 'color' => 'Dusty Pink', 'color_hex' => '#dca1a1', 'price_adjustment' => 0, 'stock' => 14],
                    ['size' => 'All Size', 'color' => 'Broken White', 'color_hex' => '#f3eee3', 'price_adjustment' => 0, 'stock' => 2], // CRITICAL STOCK ALERT!
                    ['size' => 'All Size', 'color' => 'Mocca Nude', 'color_hex' => '#bca28b', 'price_adjustment' => 0, 'stock' => 8],
                ],
            ],

            // PRODUCT 2: Mukena Rayon Renda Malika (Brand Sendiri)
            [
                'category_id' => $categories['mukena-brand-sendiri']->id,
                'name' => 'Mukena Rayon Renda Malika Ailaa',
                'slug' => 'mukena-rayon-renda-malika-ailaa',
                'sku' => 'AIL-MKN-02',
                'description' => 'Mukena harian favorit brand Ailaa Shop berbahan Rayon Viscose Grade A yang ekstra adem dan lembut di kulit. Dikelilingi aksen renda rajut katun import yang manis. Ukuran jumbo nyaman tidak mudah tersingkap saat sujud.',
                'price' => 195000,
                'cost_price' => 110000,
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 8,
                'variants' => [
                    ['size' => 'Jumbo', 'color' => 'Hitam Jetblack', 'color_hex' => '#1a1a1a', 'price_adjustment' => 10000, 'stock' => 4], // LOW STOCK ALERT!
                    ['size' => 'Jumbo', 'color' => 'Navy Blue', 'color_hex' => '#1f2937', 'price_adjustment' => 10000, 'stock' => 12],
                    ['size' => 'Standard', 'color' => 'Lilac Pastel', 'color_hex' => '#c4b5fd', 'price_adjustment' => 0, 'stock' => 16],
                    ['size' => 'Standard', 'color' => 'Emerald Green', 'color_hex' => '#065f46', 'price_adjustment' => 0, 'stock' => 1], // CRITICAL!
                ],
            ],

            // PRODUCT 3: Mukena Katun Bordir Tasikmalaya (Brand Sendiri)
            [
                'category_id' => $categories['mukena-brand-sendiri']->id,
                'name' => 'Mukena Katun Bordir Tasik Signature Ailaa',
                'slug' => 'mukena-katun-bordir-tasik-signature-ailaa',
                'sku' => 'AIL-MKN-03',
                'description' => 'Mukena mewah klasik dengan bordir manual khas Tasikmalaya yang padat dan rapi. Menggunakan bahan katun mikro premium yang awet, tidak menerawang, dan adem dipakai ibadah khusyuk.',
                'price' => 240000,
                'cost_price' => 140000,
                'image' => 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Pure White', 'color_hex' => '#ffffff', 'price_adjustment' => 0, 'stock' => 5], // REACHED MIN!
                    ['size' => 'All Size', 'color' => 'Soft Taupe', 'color_hex' => '#9e8979', 'price_adjustment' => 0, 'stock' => 11],
                    ['size' => 'Jumbo', 'color' => 'Pure White', 'color_hex' => '#ffffff', 'price_adjustment' => 15000, 'stock' => 3], // LOW!
                ],
            ],

            // PRODUCT 4: Gamis Twill Shimmer Luxury
            [
                'category_id' => $categories['gamis-dan-abaya']->id,
                'name' => 'Gamis Twill Shimmer Luxury Ailaa',
                'slug' => 'gamis-twill-shimmer-luxury-ailaa',
                'sku' => 'AIL-GMS-01',
                'description' => 'Dress gamis anggun dengan kilau mewah bahan shimmer twill. Tali pinggang serut yang bisa disesuaikan, resleting depan (busui friendly) dan manset kancing wudhu friendly.',
                'price' => 260000,
                'cost_price' => 155000,
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => true,
                'min_stock_alert' => 6,
                'variants' => [
                    ['size' => 'M', 'color' => 'Terracotta', 'color_hex' => '#c2410c', 'price_adjustment' => 0, 'stock' => 7],
                    ['size' => 'L', 'color' => 'Terracotta', 'color_hex' => '#c2410c', 'price_adjustment' => 0, 'stock' => 9],
                    ['size' => 'XL', 'color' => 'Terracotta', 'color_hex' => '#c2410c', 'price_adjustment' => 10000, 'stock' => 2], // LOW!
                    ['size' => 'M', 'color' => 'Olive Forest', 'color_hex' => '#3f6212', 'price_adjustment' => 0, 'stock' => 8],
                    ['size' => 'L', 'color' => 'Olive Forest', 'color_hex' => '#3f6212', 'price_adjustment' => 0, 'stock' => 6],
                ],
            ],

            // PRODUCT 5: Abaya Crinkle Basic Jetblack
            [
                'category_id' => $categories['gamis-dan-abaya']->id,
                'name' => 'Abaya Crinkle Basic Saudi',
                'slug' => 'abaya-crinkle-basic-saudi',
                'sku' => 'AIL-GMS-02',
                'description' => 'Abaya polos cutting batwing yang longgar dan anggun khas Saudi. Bahan crinkle airflow ironless, tidak perlu disetrika, langsung rapi dan adem.',
                'price' => 180000,
                'cost_price' => 105000,
                'image' => 'https://images.unsplash.com/photo-1585487000160-6ebcfceb0d03?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => false,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Hitam Pekat', 'color_hex' => '#111827', 'price_adjustment' => 0, 'stock' => 20],
                    ['size' => 'All Size', 'color' => 'Charcoal Grey', 'color_hex' => '#374151', 'price_adjustment' => 0, 'stock' => 15],
                ],
            ],

            // PRODUCT 6: Tunik Toyobo A-Line
            [
                'category_id' => $categories['tunik-dan-blouse']->id,
                'name' => 'Tunik Katun Toyobo Fodu A-Line',
                'slug' => 'tunik-katun-toyobo-fodu-a-line',
                'sku' => 'AIL-TNK-01',
                'description' => 'Tunik kerja & kuliah casual dengan potongan A-line yang menyamarkan lekuk tubuh. Bahan Toyobo Fodu import yang halus, tebal namun dingin dan menyerap keringat.',
                'price' => 145000,
                'cost_price' => 85000,
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => false,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'M', 'color' => 'Denim Blue', 'color_hex' => '#2563eb', 'price_adjustment' => 0, 'stock' => 10],
                    ['size' => 'L', 'color' => 'Denim Blue', 'color_hex' => '#2563eb', 'price_adjustment' => 0, 'stock' => 8],
                    ['size' => 'M', 'color' => 'Warm Choco', 'color_hex' => '#78350f', 'price_adjustment' => 0, 'stock' => 12],
                    ['size' => 'L', 'color' => 'Warm Choco', 'color_hex' => '#78350f', 'price_adjustment' => 0, 'stock' => 5],
                ],
            ],

            // PRODUCT 7: Pashmina Ceruty Baby Doll
            [
                'category_id' => $categories['hijab-dan-pashmina']->id,
                'name' => 'Pashmina Ceruty Baby Doll Premium',
                'slug' => 'pashmina-ceruty-baby-doll-premium',
                'sku' => 'AIL-HJB-01',
                'description' => 'Pashmina bertekstur pasir lembut, jahitan tepi kelim rapi (bukan neci). Mudah diatur dan tegak di dahi, cocok untuk gaya hijab kasual hingga kondangan.',
                'price' => 45000,
                'cost_price' => 22000,
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => false,
                'min_stock_alert' => 10,
                'variants' => [
                    ['size' => '175x75 cm', 'color' => 'Sage Green', 'color_hex' => '#9caf88', 'price_adjustment' => 0, 'stock' => 25],
                    ['size' => '175x75 cm', 'color' => 'Mocca Nude', 'color_hex' => '#bca28b', 'price_adjustment' => 0, 'stock' => 30],
                    ['size' => '175x75 cm', 'color' => 'Hitam', 'color_hex' => '#18181b', 'price_adjustment' => 0, 'stock' => 40],
                    ['size' => '175x75 cm', 'color' => 'Dusty Rose', 'color_hex' => '#f43f5e', 'price_adjustment' => 0, 'stock' => 18],
                ],
            ],

            // PRODUCT 8: Koko Kurta Katun Madinah
            [
                'category_id' => $categories['busana-pria-koko']->id,
                'name' => 'Koko Kurta Pria Katun Madinah',
                'slug' => 'koko-kurta-pria-katun-madinah',
                'sku' => 'AIL-KKO-01',
                'description' => 'Baju koko kurta pria berkerah shanghai dengan serat kain two-tone khas katun Madinah. Adem, tidak mudah kusut, dan potongan slim-regular yang gagah.',
                'price' => 165000,
                'cost_price' => 95000,
                'image' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=800&q=80',
                'is_brand_sendiri' => false,
                'min_stock_alert' => 5,
                'variants' => [
                    ['size' => 'M', 'color' => 'Putih Bersih', 'color_hex' => '#ffffff', 'price_adjustment' => 0, 'stock' => 12],
                    ['size' => 'L', 'color' => 'Putih Bersih', 'color_hex' => '#ffffff', 'price_adjustment' => 0, 'stock' => 15],
                    ['size' => 'XL', 'color' => 'Putih Bersih', 'color_hex' => '#ffffff', 'price_adjustment' => 5000, 'stock' => 6],
                    ['size' => 'M', 'color' => 'Sage Grey', 'color_hex' => '#6b7280', 'price_adjustment' => 0, 'stock' => 9],
                    ['size' => 'L', 'color' => 'Sage Grey', 'color_hex' => '#6b7280', 'price_adjustment' => 0, 'stock' => 7],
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

        // 5. Sample System Usability Scale (SUS) Responses
        $sampleSus = [
            [
                'respondent_name' => 'Fathia Azzahra (Calon Pembeli)',
                'respondent_role' => 'Pembeli',
                'q1' => 5, 'q2' => 1, 'q3' => 5, 'q4' => 1, 'q5' => 5,
                'q6' => 1, 'q7' => 5, 'q8' => 1, 'q9' => 5, 'q10' => 1,
                'comments' => 'Alur belanja tanpa harus login sangat praktis dan cepat! Pilihan ukuran dan warna mukena jelas beserta ketersediaan stoknya.',
            ],
            [
                'respondent_name' => 'Bambang Irawan (Admin Inventori)',
                'respondent_role' => 'Admin',
                'q1' => 4, 'q2' => 2, 'q3' => 5, 'q4' => 1, 'q5' => 4,
                'q6' => 1, 'q7' => 4, 'q8' => 2, 'q9' => 4, 'q10' => 1,
                'comments' => 'Fitur notifikasi stok menipis pada mukena brand sendiri sangat membantu merencanakan produksi ulang bahan kain tepat waktu.',
            ],
            [
                'respondent_name' => 'Anisa Maharani (Penguji Sistem)',
                'respondent_role' => 'Penguji',
                'q1' => 5, 'q2' => 1, 'q3' => 4, 'q4' => 2, 'q5' => 5,
                'q6' => 1, 'q7' => 5, 'q8' => 1, 'q9' => 4, 'q10' => 1,
                'comments' => 'Tampilan antarmuka estetik, responsif di HP, dan pengurangan stok otomatis berfungsi akurat.',
            ],
        ];

        foreach ($sampleSus as $sus) {
            $sus['score'] = SusEvaluation::calculateSus($sus);
            SusEvaluation::create($sus);
        }
    }
}
