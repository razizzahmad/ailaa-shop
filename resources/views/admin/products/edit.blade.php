@extends('layouts.admin')

@section('title', 'Edit Produk: ' . $product->name)
@section('page_title', 'Perbarui Data Produk & Varian')
@section('page_subtitle', 'Edit informasi produk, harga jual, dan kelola stok varian yang sudah ada')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Produk</span>
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Informasi Utama Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                1. Informasi Dasar Produk
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk Pakaian / Brand Lokal <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-sage-600 font-semibold text-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk <span class="text-rose-600">*</span></label>
                    <select name="category_id" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-sage-600">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode SKU Produk</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 uppercase font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Jual Konsumen (Rp) <span class="text-rose-600">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Modal / HPP Produksi (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" min="0" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Ambang Peringatan Stok Menipis <span class="text-rose-600">*</span></label>
                    <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert', $product->min_stock_alert) }}" min="1" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 font-bold">
                </div>

                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 cursor-pointer p-3 rounded-xl bg-amber-50 border border-amber-200 w-full">
                        <input type="checkbox" name="is_brand_sendiri" value="1" {{ old('is_brand_sendiri', $product->is_brand_sendiri) ? 'checked' : '' }} class="rounded text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-xs font-bold text-amber-900 block">Produk Brand Sendiri Ailaa</span>
                            <span class="text-[10px] text-amber-700 block">Aktifkan peringatan prioritas produksi ulang brand lokal di dashboard.</span>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk Saat Ini</label>
                <div class="flex items-center gap-4 mb-3">
                    <img id="imagePreview" src="{{ $product->image }}" alt="{{ $product->name }}" class="w-16 h-20 object-cover rounded-xl border border-slate-200 bg-slate-50">
                    <div class="text-xs text-slate-500">
                        Unggah file baru atau masukkan URL baru untuk mengganti gambar produk di atas.
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="file" id="imageInput" name="image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sage-50 file:text-sage-700 hover:file:bg-sage-100 cursor-pointer">
                    <input type="url" id="imageUrlInput" name="image_url" value="{{ old('image_url') }}" placeholder="Atau tempel URL gambar baru..." class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Lengkap</label>
                <textarea name="description" rows="4" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <!-- 2. Varian & Stok Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                2. Daftar Varian & Penyesuaian Stok
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">SKU Varian</th>
                            <th class="py-2.5 px-3">Ukuran (Size)</th>
                            <th class="py-2.5 px-3">Warna (Color)</th>
                            <th class="py-2.5 px-3">Kode Hex</th>
                            <th class="py-2.5 px-3">Selisih (+Rp)</th>
                            <th class="py-2.5 px-3">Stok Saat Ini (Unit)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($product->variants as $variant)
                            <tr>
                                <td class="py-2.5 px-3 font-mono text-[11px] text-slate-400">
                                    {{ $variant->sku }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" name="variants[{{ $variant->id }}][size]" value="{{ $variant->size }}" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" name="variants[{{ $variant->id }}][color]" value="{{ $variant->color }}" required class="w-32 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="color" name="variants[{{ $variant->id }}][color_hex]" value="{{ $variant->color_hex ?? '#333333' }}" class="w-8 h-8 rounded-lg cursor-pointer border border-slate-200 p-0.5">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="number" name="variants[{{ $variant->id }}][price_adjustment]" value="{{ (int) $variant->price_adjustment }}" min="0" class="w-28 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="number" name="variants[{{ $variant->id }}][stock]" value="{{ $variant->stock }}" min="0" required class="w-24 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-bold text-slate-900">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-[10px] text-slate-400 italic">Perubahan angka stok di sini akan otomatis dicatat sebagai koreksi pada Riwayat Log Stok.</p>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-bold text-xs shadow-md transition">
                Simpan Perubahan Produk
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('imageInput');
        const imageUrlInput = document.getElementById('imageUrlInput');
        const imagePreview = document.getElementById('imagePreview');

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    imagePreview.src = URL.createObjectURL(file);
                }
            });
        }

        if (imageUrlInput && imagePreview) {
            imageUrlInput.addEventListener('input', function (e) {
                const url = e.target.value.trim();
                if (url.startsWith('http://') || url.startsWith('https://')) {
                    imagePreview.src = url;
                }
            });
        }
    });
</script>
@endpush
@endsection

