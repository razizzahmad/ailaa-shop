@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')
@section('page_title', 'Tambah Produk Baru')
@section('page_subtitle', 'Daftarkan pakaian atau brand lokal baru beserta varian ukuran & stok awalnya')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Produk</span>
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. Informasi Utama Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                1. Informasi Dasar Produk
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk Pakaian / Brand Lokal <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Brand Lokal Silk Bordir Tasikmalaya" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600 font-semibold text-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk <span class="text-rose-600">*</span></label>
                    <select name="category_id" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-sage-600">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode SKU Produk <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="sku" value="{{ old('sku') }}" placeholder="AIL-MKN-04" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 uppercase font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Jual Konsumen (Rp) <span class="text-rose-600">*</span></label>
                    <input type="number" name="price" value="{{ old('price', 250000) }}" min="0" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Modal / HPP Produksi (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', 150000) }}" min="0" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Ambang Peringatan Stok Menipis <span class="text-rose-600">*</span></label>
                    <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert', 5) }}" min="1" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold">
                    <span class="text-[10px] text-slate-400">Sistem akan memberi notifikasi jika total stok varian &le; batas ini.</span>
                </div>

                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 cursor-pointer p-3 rounded-xl bg-amber-50 border border-amber-200 w-full">
                        <input type="checkbox" name="is_brand_sendiri" value="1" {{ old('is_brand_sendiri', true) ? 'checked' : '' }} class="rounded text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-xs font-bold text-amber-900 block">Produk Brand Sendiri Ailaa</span>
                            <span class="text-[10px] text-amber-700 block">Aktifkan peringatan prioritas produksi ulang brand lokal di dashboard.</span>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk (Upload File atau URL Gambar)</label>
                <div id="previewContainer" class="hidden flex items-center gap-4 mb-3">
                    <img id="imagePreview" src="" alt="Preview Foto Produk" class="w-16 h-20 object-cover rounded-xl border border-slate-200 bg-slate-50">
                    <div class="text-xs text-slate-500">
                        Pratinjau foto produk yang dipilih.
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="file" id="imageInput" name="image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sage-50 file:text-sage-700 hover:file:bg-sage-100 cursor-pointer">
                    <input type="url" id="imageUrlInput" name="image_url" value="{{ old('image_url') }}" placeholder="Atau tempel URL gambar Unsplash/CDN..." class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Lengkap & Bahan Pakaian</label>
                <textarea name="description" rows="4" placeholder="Jelaskan detail bahan kain, ukuran panjang/lebar, kelebihan brand lokal, dan kelengkapan paket..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- 2. Pengaturan Varian (Warna, Ukuran & Stok Awal) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        2. Varian Ukuran, Warna & Stok Awal
                    </h3>
                    <p class="text-[11px] text-slate-500">Tambahkan varian yang tersedia. Setiap varian memiliki stok terpisah yang otomatis berkurang saat dipesan.</p>
                </div>
                <button type="button" id="btnAddVariant" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Tambah Varian</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs" id="variantsTable">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">Ukuran (Size)</th>
                            <th class="py-2.5 px-3">Warna (Color)</th>
                            <th class="py-2.5 px-3">Warna Hex</th>
                            <th class="py-2.5 px-3">Selisih Harga (+Rp)</th>
                            <th class="py-2.5 px-3">Stok Awal (Unit)</th>
                            <th class="py-2.5 px-3 text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="variantsBody">
                        <!-- Default Row 1 -->
                        <tr class="variant-row">
                            <td class="py-2.5 px-3">
                                <input type="text" name="variants[0][size]" value="All Size" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="text" name="variants[0][color]" value="Sage Green" required class="w-32 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="color" name="variants[0][color_hex]" value="#9caf88" class="w-8 h-8 rounded-lg cursor-pointer border border-slate-200 p-0.5">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="number" name="variants[0][price_adjustment]" value="0" min="0" class="w-28 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="number" name="variants[0][stock]" value="10" min="0" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-bold text-slate-900">
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <button type="button" class="text-slate-300 hover:text-rose-600 btn-remove-row" disabled>
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Default Row 2 -->
                        <tr class="variant-row">
                            <td class="py-2.5 px-3">
                                <input type="text" name="variants[1][size]" value="All Size" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="text" name="variants[1][color]" value="Dusty Pink" required class="w-32 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="color" name="variants[1][color_hex]" value="#dca1a1" class="w-8 h-8 rounded-lg cursor-pointer border border-slate-200 p-0.5">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="number" name="variants[1][price_adjustment]" value="0" min="0" class="w-28 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </td>
                            <td class="py-2.5 px-3">
                                <input type="number" name="variants[1][stock]" value="15" min="0" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-bold text-slate-900">
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <button type="button" class="text-slate-400 hover:text-rose-600 btn-remove-row">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition">
                Simpan Produk & Catat Stok Awal
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let variantIndex = 2;
        const btnAdd = document.getElementById('btnAddVariant');
        const tbody = document.getElementById('variantsBody');

        btnAdd.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.className = 'variant-row';
            tr.innerHTML = `
                <td class="py-2.5 px-3">
                    <input type="text" name="variants[${variantIndex}][size]" value="All Size" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold">
                </td>
                <td class="py-2.5 px-3">
                    <input type="text" name="variants[${variantIndex}][color]" placeholder="Misal: Navy Blue" required class="w-32 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                </td>
                <td class="py-2.5 px-3">
                    <input type="color" name="variants[${variantIndex}][color_hex]" value="#333333" class="w-8 h-8 rounded-lg cursor-pointer border border-slate-200 p-0.5">
                </td>
                <td class="py-2.5 px-3">
                    <input type="number" name="variants[${variantIndex}][price_adjustment]" value="0" min="0" class="w-28 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                </td>
                <td class="py-2.5 px-3">
                    <input type="number" name="variants[${variantIndex}][stock]" value="10" min="0" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-bold text-slate-900">
                </td>
                <td class="py-2.5 px-3 text-center">
                    <button type="button" class="text-slate-400 hover:text-rose-600 btn-remove-row">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            variantIndex++;
            attachRemoveEvents();
        });

        function attachRemoveEvents() {
            document.querySelectorAll('.btn-remove-row').forEach(btn => {
                btn.onclick = function () {
                    const rows = document.querySelectorAll('.variant-row');
                    if (rows.length > 1) {
                        btn.closest('tr').remove();
                    } else {
                        alert('Minimal harus memiliki minimal 1 varian produk.');
                    }
                };
            });
        }

        attachRemoveEvents();

        const imageInput = document.getElementById('imageInput');
        const imageUrlInput = document.getElementById('imageUrlInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewContainer = document.getElementById('previewContainer');

        if (imageInput && imagePreview && previewContainer) {
            imageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    imagePreview.src = URL.createObjectURL(file);
                    previewContainer.classList.remove('hidden');
                }
            });
        }

        if (imageUrlInput && imagePreview && previewContainer) {
            imageUrlInput.addEventListener('input', function (e) {
                const url = e.target.value.trim();
                if (url.startsWith('http://') || url.startsWith('https://')) {
                    imagePreview.src = url;
                    previewContainer.classList.remove('hidden');
                }
            });
        }
    });
</script>
@endpush
@endsection

