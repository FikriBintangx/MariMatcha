@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Add New Product</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Daftarkan produk matcha baru ke dalam katalog MariMatcha.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</a>
        </div>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            <!-- Left Info Column -->
            <div class="flex flex-col gap-24">
                <!-- Informas Dasar -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Informasi Dasar</h3>
                    <div class="flex flex-col gap-20">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Nama Produk *</label>
                            <input name="name" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" required placeholder="Contoh: Ceremonial Matcha Powder" value="{{ old('name') }}">
                            @error('name') <span class="text-xs text-danger font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="flex flex-col gap-8">
                                <label class="text-xs font-bold text-muted uppercase tracking-wider">SKU (Stock Keeping Unit) *</label>
                                <input name="sku" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" required placeholder="MM-TEA-001" value="{{ old('sku') }}">
                                @error('sku') <span class="text-xs text-danger font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-8">
                                <label class="text-xs font-bold text-muted uppercase tracking-wider">Kategori *</label>
                                <select name="category_id" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; height: 48px;" required>
                                    <option value="">Pilih Kategori...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Deskripsi Produk</label>
                            <textarea name="description" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; min-height: 150px;" placeholder="Tuliskan detail, rasa, dan cara penyajian...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Media & Image -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Media Produk</h3>
                    <div id="dropzone" style="border: 2px dashed var(--border); border-radius: 16px; padding: 48px; text-align: center; cursor: pointer; transition: var(--transition); background: #F8FAF9;" onclick="document.getElementById('imageInput').click()">
                        <i class="fas fa-image" style="font-size: 40px; color: var(--accent); margin-bottom: 16px;"></i>
                        <div style="font-weight: 800; font-size: 16px;">Klik atau Tarik Foto ke Sini</div>
                        <div class="text-sm text-muted font-medium mt-4">Rekomendasi ukuran: 800x800px (Max 2MB)</div>
                        <img id="preview" style="max-width: 100%; max-height: 250px; margin: 24px auto 0; border-radius: 12px; display: none; box-shadow: var(--shadow-sm);">
                    </div>
                    <input id="imageInput" name="image" type="file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                </div>
            </div>

            <!-- Right Inventory Column -->
            <div class="flex flex-col gap-24">
                <!-- Pricing & Stock -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Harga & Stok</h3>
                    <div class="flex flex-col gap-20">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Harga Jual (Rp) *</label>
                            <input name="price" type="number" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; font-weight: 800; font-size: 18px; color: var(--primary);" required placeholder="0" value="{{ old('price') }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Stok Awal *</label>
                            <input name="stock" type="number" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" required placeholder="0" value="{{ old('stock', 0) }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Threshold Stok Rendah</label>
                            <input name="min_stock" type="number" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" placeholder="10" value="{{ old('min_stock', 10) }}">
                        </div>
                    </div>
                </div>

                <!-- Status & Attributes -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Status & Atribut</h3>
                    <div class="flex flex-col gap-16">
                        <label class="flex items-center gap-12 p-12 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                            <input type="checkbox" name="is_active" {{ old('is_active', true) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                            <div>
                                <div style="font-weight: 800; font-size: 14px;">Aktifkan Produk</div>
                                <div class="text-xs text-muted font-medium">Tampilkan produk di toko</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-12 p-12 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                            <input type="checkbox" name="is_featured" {{ old('is_featured') ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                            <div>
                                <div style="font-weight: 800; font-size: 14px;">Produk Unggulan</div>
                                <div class="text-xs text-muted font-medium">Tampilkan di halaman utama</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-12 p-12 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                            <input type="checkbox" name="is_best_seller" {{ old('is_best_seller') ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                            <div>
                                <div style="font-weight: 800; font-size: 14px;">Best Seller</div>
                                <div class="text-xs text-muted font-medium">Beri label Best Seller</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Action -->
                <div class="flex flex-col gap-8">
                    <button type="submit" class="btn btn-primary" style="padding: 18px; font-size: 16px; border-radius: 12px; width: 100%;">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline" style="padding: 14px; border-radius: 12px; width: 100%; border: none;">Batal & Kembali</a>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('preview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        const dropzone = document.getElementById('dropzone');
        dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.style.borderColor = 'var(--primary)'; dropzone.style.background = 'var(--primary-light)'; });
        dropzone.addEventListener('dragleave', e => { e.preventDefault(); dropzone.style.borderColor = 'var(--border)'; dropzone.style.background = '#F8FAF9'; });
        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            dropzone.style.borderColor = 'var(--border)';
            dropzone.style.background = '#F8FAF9';
            const file = e.dataTransfer.files[0];
            document.getElementById('imageInput').files = e.dataTransfer.files;
            previewImage({ files: [file] });
        });
    </script>
@endsection