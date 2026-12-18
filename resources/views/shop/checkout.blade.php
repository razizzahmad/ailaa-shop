@extends('layouts.app')

@section('title', 'Checkout Pembayaran - Ailaa Shop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="font-serif-luxury text-3xl font-bold text-gray-900">Formulir Checkout</h1>
        <p class="text-xs text-gray-500 mt-1">Lengkapi alamat pengiriman untuk proses pengiriman cepat ke lokasi Anda.</p>
    </div>

    <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Guest Details Form -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- 1. Data Penerima -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2 pb-3 border-b border-gray-100">
                        <span class="w-6 h-6 rounded-full bg-sage-700 text-white flex items-center justify-center text-xs">1</span>
                        <span>Informasi Pembeli / Penerima</span>
                    </h2>

                    @php $authUser = auth()->user(); @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap <span class="text-rose-600">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $authUser?->name) }}" placeholder="Contoh: Siti Fathimah" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">No. WhatsApp / HP Aktif <span class="text-rose-600">*</span></label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone', $authUser?->phone) }}" placeholder="Contoh: 082279156932" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600">
                            <span class="text-[10px] text-gray-400">Digunakan untuk konfirmasi pesanan dan update resi.</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $authUser?->email) }}" placeholder="email@contoh.com" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Bank / E-Wallet Pembeli <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <select name="customer_bank_name" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-sage-600">
                                <option value="">-- Pilih Bank / E-Wallet --</option>
                                @foreach(['BCA', 'BRI', 'Mandiri', 'BNI', 'BSI', 'DANA', 'OVO', 'GoPay', 'ShopeePay'] as $bank)
                                    <option value="{{ $bank }}" {{ old('customer_bank_name', $authUser?->bank_name) === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor Rekening Pembeli <span class="text-gray-400 font-normal">(Untuk verifikasi & refund)</span></label>
                            <input type="text" name="customer_bank_account" value="{{ old('customer_bank_account', $authUser?->bank_account_number) }}" placeholder="Contoh: 1234567890" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                    </div>
                </div>

                <!-- 2. Alamat Pengiriman -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2 pb-3 border-b border-gray-100">
                        <span class="w-6 h-6 rounded-full bg-sage-700 text-white flex items-center justify-center text-xs">2</span>
                        <span>Alamat Lengkap Pengiriman</span>
                    </h2>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Patokan) <span class="text-rose-600">*</span></label>
                        <textarea name="shipping_address" rows="3" placeholder="Contoh: Jl. Mawar No. 15, RT 02/RW 04, Kel. Sukamaju, Kec. Cilandak" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">{{ old('shipping_address', $authUser?->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kota / Kabupaten <span class="text-rose-600">*</span></label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', $authUser?->city ?: 'Bandar Lampung') }}" placeholder="Bandar Lampung / Jakarta / dll" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Provinsi</label>
                            <input type="text" name="shipping_province" value="{{ old('shipping_province', $authUser?->province ?: 'Lampung') }}" placeholder="Lampung / DKI Jakarta" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $authUser?->postal_code) }}" placeholder="35111" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-sage-800 bg-sage-50 border border-sage-100 px-3.5 py-2.5 rounded-xl cursor-pointer">
                        <input type="checkbox" name="save_profile" value="1" checked class="rounded border-sage-300 text-sage-700 focus:ring-sage-600">
                        <span>Simpan alamat pengiriman & nomor rekening ini secara aman ke profil akun saya</span>
                    </label>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Khusus untuk Penjual / Kurir</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Misal: Warna brand lokal sesuai foto, tolong jangan dibanting" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-sage-600">
                    </div>
                </div>

                <!-- 3. Kurir Pengiriman & Metode Pembayaran -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2 pb-3 border-b border-gray-100">
                        <span class="w-6 h-6 rounded-full bg-sage-700 text-white flex items-center justify-center text-xs">3</span>
                        <span>Opsi Kurir & Metode Pembayaran</span>
                    </h2>

                    <!-- Pilihan Kurir -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">Pilih Jasa Pengiriman:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="courierOptions">
                            <label class="courier-card p-3 rounded-xl border-2 border-sage-600 bg-sage-50/50 cursor-pointer flex items-center justify-between transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="shipping_courier" value="J&T Express" data-cost="15000" checked class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">J&T Express</div>
                                        <div class="text-[10px] text-gray-500">Estimasi 2-3 Hari Kerja</div>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-sage-800">Rp 15.000</span>
                            </label>

                            <label class="courier-card p-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 bg-white cursor-pointer flex items-center justify-between transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="shipping_courier" value="SiCepat REG" data-cost="16000" class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">SiCepat REG</div>
                                        <div class="text-[10px] text-gray-500">Estimasi 1-3 Hari Kerja</div>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-sage-800">Rp 16.000</span>
                            </label>

                            <label class="courier-card p-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 bg-white cursor-pointer flex items-center justify-between transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="shipping_courier" value="JNE Regular" data-cost="18000" class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">JNE Regular</div>
                                        <div class="text-[10px] text-gray-500">Estimasi 2-4 Hari Kerja</div>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-sage-800">Rp 18.000</span>
                            </label>

                            <label class="courier-card p-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 bg-white cursor-pointer flex items-center justify-between transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="shipping_courier" value="Ambil di Toko Ailaa" data-cost="0" class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">Ambil di Butik Ailaa</div>
                                        <div class="text-[10px] text-gray-500">Langsung di Toko Fisik</div>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-emerald-600">GRATIS</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pilihan Pembayaran -->
                    <div class="pt-3 border-t border-gray-100">
                        <label class="block text-xs font-bold text-gray-700 mb-2">Pilih Cara Pembayaran:</label>
                        <div class="space-y-2.5">
                            <label class="p-3.5 rounded-xl border-2 border-sage-600 bg-sage-50/50 cursor-pointer flex items-center justify-between transition payment-card">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="bank_transfer" checked class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">Transfer Bank Otomatis</div>
                                        <div class="text-[11px] text-gray-500">BCA, Mandiri, BRI, Bank Syariah Indonesia (BSI)</div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-building-columns text-sage-700 text-lg"></i>
                            </label>

                            <label class="p-3.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 bg-white cursor-pointer flex items-center justify-between transition payment-card">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="qris" class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">QRIS (Scan & Pay)</div>
                                        <div class="text-[11px] text-gray-500">Gopay, OVO, Dana, ShopeePay, LinkAja & Seluruh Mobile Banking</div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-qrcode text-gray-700 text-lg"></i>
                            </label>

                            <label class="p-3.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 bg-white cursor-pointer flex items-center justify-between transition payment-card">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="cod" class="text-sage-700 focus:ring-sage-600">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900">COD (Cash on Delivery)</div>
                                        <div class="text-[11px] text-gray-500">Bayar langsung tunai kepada kurir saat pesanan sampai di rumah Anda</div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-hand-holding-dollar text-gray-700 text-lg"></i>
                            </label>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right: Order Summary & Confirmation CTA -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-28 space-y-6">
                    <h2 class="text-sm font-bold text-gray-900 pb-3 border-b border-gray-100 uppercase tracking-wider">
                        Rincian Pesanan Anda
                    </h2>

                    <!-- Items List -->
                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($items as $item)
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item['image'] }}" class="w-10 h-12 rounded-lg object-cover bg-gray-50 border border-gray-200 flex-shrink-0">
                                    <div>
                                        <div class="font-bold text-gray-900 line-clamp-1">{{ $item['name'] }}</div>
                                        <div class="text-[10px] text-gray-500">{{ $item['color'] }} - {{ $item['size'] }} &times; {{ $item['quantity'] }}</div>
                                    </div>
                                </div>
                                <span class="font-bold text-gray-800 flex-shrink-0">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="space-y-2.5 pt-4 border-t border-gray-100 text-xs text-gray-600">
                        <div class="flex justify-between items-center">
                            <span>Subtotal Belanja</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Ongkos Kirim Kurir</span>
                            <span id="shippingCostDisplay" class="font-bold text-gray-900">Rp 15.000</span>
                        </div>
                    </div>

                    <!-- Total Amount Display -->
                    <div class="pt-4 border-t border-gray-100">
                        <div class="flex justify-between items-baseline mb-2">
                            <span class="text-xs font-bold text-gray-700">Total Pembayaran</span>
                            <span id="grandTotalDisplay" class="text-2xl font-black text-sage-800">
                                Rp {{ number_format($subtotal + 15000, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="p-3 rounded-xl bg-sage-50 text-[11px] text-sage-900 flex items-center gap-2">
                            <i class="fa-solid fa-lock text-sage-700"></i>
                            <span>Stok varian akan otomatis terpotong saat tombol di bawah ditekan.</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="btnPlaceOrder" class="w-full py-4 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>Konfirmasi & Buat Pesanan Sekarang</span>
                    </button>

                    <div class="text-center">
                        <a href="{{ route('cart.index') }}" class="text-xs text-gray-500 hover:text-gray-800">
                            &larr; Kembali ke Keranjang
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const subtotal = {{ $subtotal }};
        const courierRadios = document.querySelectorAll('input[name="shipping_courier"]');
        const shippingCostDisplay = document.getElementById('shippingCostDisplay');
        const grandTotalDisplay = document.getElementById('grandTotalDisplay');
        const courierCards = document.querySelectorAll('.courier-card');
        const paymentCards = document.querySelectorAll('.payment-card');
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');

        function formatRupiah(num) {
            return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Courier selection change
        courierRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                const cost = parseInt(this.getAttribute('data-cost'), 10) || 0;
                
                // Update courier card styling
                courierCards.forEach(c => {
                    c.classList.remove('border-sage-600', 'bg-sage-50/50');
                    c.classList.add('border-gray-200', 'bg-white');
                });
                this.closest('.courier-card').classList.add('border-sage-600', 'bg-sage-50/50');
                this.closest('.courier-card').classList.remove('border-gray-200', 'bg-white');

                // Update summary
                if (cost === 0) {
                    shippingCostDisplay.textContent = 'GRATIS';
                } else {
                    shippingCostDisplay.textContent = formatRupiah(cost);
                }

                grandTotalDisplay.textContent = formatRupiah(subtotal + cost);
            });
        });

        // Payment method selection change
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                paymentCards.forEach(c => {
                    c.classList.remove('border-sage-600', 'bg-sage-50/50');
                    c.classList.add('border-gray-200', 'bg-white');
                });
                this.closest('.payment-card').classList.add('border-sage-600', 'bg-sage-50/50');
                this.closest('.payment-card').classList.remove('border-gray-200', 'bg-white');
            });
        });
    });
</script>
@endpush

