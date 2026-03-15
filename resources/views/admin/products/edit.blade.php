@extends('layouts.admin')

@section('title', 'Edit Produk - ' . $product->name)

@section('content')
    <style>
        .form-label {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            display: block;
        }
        .form-input {
            width: 100%;
            padding: 14px 18px;
            background: #F8FAF9;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            transition: var(--transition);
        }
        :root[data-theme="dark"] .form-input {
            background: var(--surface-hover);
        }
        .form-input:focus {
            outline: none;
            background: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }
        @media (max-width: 768px) {
            .form-grid, .main-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <div class="flex items-center justify-between mb-32">
        <div>
            <div class="breadcrumb" style="margin-bottom: 12px;">
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('admin.products.index') }}">Katalog Produk</a>
                <i class="fas fa-chevron-right"></i>
                <span>Edit Produk</span>
            </div>
            <h1 style="font-size: 28px; font-weight: 900; letter-spacing: -0.5px;">Edit: {{ $product->name }}</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500; margin-top:4px;">Perbarui informasi, harga, dan ketersediaan stok.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="main-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            
            <!-- Left Info Column -->
            <div class="flex flex-col gap-32">
                <!-- Informasi Dasar -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px;"><i class="fas fa-info-circle text-primary" style="margin-right:8px;"></i> Informasi Dasar</h3>
                    
                    <div class="form-group">
                        <label class="form-label">Nama Produk *</label>
                        <input name="name" type="text" class="form-input" required value="{{ old('name', $product->name) }}" placeholder="Contoh: Ceremonial Matcha">
                        @error('name') <span class="text-xs text-danger font-bold mt-4 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group mb-0">
                            <label class="form-label">SKU (Stock Keeping Unit) *</label>
                            <input name="sku" type="text" class="form-input" required value="{{ old('sku', $product->sku) }}">
                            @error('sku') <span class="text-xs text-danger font-bold mt-4 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Kategori *</label>
                            <select name="category_id" class="form-input" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 24px; margin-bottom: 0;">
                        <label class="form-label">Deskripsi Produk (SEO Friendly)</label>
                        <textarea name="description" class="form-input" style="min-height: 180px; resize: vertical;" placeholder="Tuliskan deskripsi yang menarik untuk pelanggan...">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <!-- Media & Image -->
                <div class="card p-32">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px;"><i class="fas fa-camera text-primary" style="margin-right:8px;"></i> Media Visual</h3>
                    <div id="dropzone" style="border: 2px dashed var(--border); border-radius: 16px; padding: 48px 24px; text-align: center; cursor: pointer; transition: var(--transition); background: #F8FAF9;" onclick="document.getElementById('imageInput').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--accent); margin-bottom: 16px;"></i>
                        <div style="font-weight: 800; font-size: 18px; color: var(--text-main);">Klik atau Tarik Foto ke Sini</div>
                        <div class="text-sm text-muted font-medium mt-8">Format didukung: JPG, PNG, WEBP (Max: 2MB)</div>
                        <div class="text-xs font-bold text-muted mt-4 p-8 rounded" style="background: var(--surface);">Biarkan kosong jika tidak ingin mengubah foto saat ini.</div>
                        <img id="preview" 
                             src="{{ $product->image_url }}" 
                             style="max-width: 100%; max-height: 300px; margin: 32px auto 0; border-radius: 14px; display: {{ $product->image_url ? 'block' : 'none' }}; box-shadow: var(--shadow-md);">
                    </div>
                    <input id="imageInput" name="image" type="file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                </div>
            </div>

            <!-- Right Inventory Column -->
            <div class="flex flex-col gap-32">
                <!-- Pricing & Stock -->
                <div class="card p-32">
                    <div class="stat-icon" style="background: var(--primary-light); color: var(--primary); width:48px; height:48px; font-size: 20px; float: right; margin-top: -8px; border-radius:12px;"><i class="fas fa-tag"></i></div>
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 32px;">Komersial</h3>
                    
                    <div class="form-group">
                        <label class="form-label">Harga Jual (Rp) *</label>
                        <div style="position: relative;">
                            <div style="position: absolute; left: 16px; top: 14px; font-weight: 800; color: var(--text-muted);">Rp</div>
                            <input name="price" type="number" class="form-input" style="padding-left: 48px; font-size: 18px; font-weight: 800; color: var(--primary);" required value="{{ old('price', $product->price) }}">
                        </div>
                    </div>
                    
                    <div class="form-grid" style="gap:16px;">
                        <div class="form-group mb-0">
                            <label class="form-label">Stok Fisik *</label>
                            <input name="stock" type="number" class="form-input" style="font-weight: 700;" required value="{{ old('stock', $product->stock) }}">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Min. Stok (Alert)</label>
                            <input name="min_stock" type="number" class="form-input" value="{{ old('min_stock', $product->min_stock) }}">
                        </div>
                    </div>
                </div>

                <!-- Status & Attributes -->
                <div class="card" style="border: 1px solid var(--primary-light); overflow: visible;">
                    <div style="background: var(--primary-light); padding: 16px 24px; border-bottom: 1px solid rgba(46, 125, 50, 0.1); border-radius: var(--radius-xl) var(--radius-xl) 0 0;">
                        <h3 style="font-size: 14px; font-weight: 800; color: var(--primary); letter-spacing: 0.05em; text-transform:uppercase;"><i class="fas fa-sliders-h mr-2"></i> Pengaturan Tampilan & Flag</h3>
                    </div>
                    <div class="p-24 flex flex-col gap-12">
                        <label class="flex items-center gap-16 p-16 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors" style="border-color: var(--border);">
                            <input type="checkbox" name="is_active" {{ $product->is_active ? 'checked' : '' }} style="width: 22px; height: 22px; accent-color: var(--primary); cursor:pointer;">
                            <div>
                                <div style="font-weight: 800; font-size: 15px;">Aktifkan Produk</div>
                                <div class="text-xs text-muted font-medium mt-4 lg:w-4/5">Produk akan bisa dicari dan dibeli oleh pelanggan di Store.</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-16 p-16 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors" style="border-color: var(--border);">
                            <input type="checkbox" name="is_featured" {{ $product->is_featured ? 'checked' : '' }} style="width: 22px; height: 22px; accent-color: var(--primary); cursor:pointer;">
                            <div>
                                <div style="font-weight: 800; font-size: 15px;">Sorot ke Beranda</div>
                                <div class="text-xs text-muted font-medium mt-4 lg:w-4/5">Munculkan di carousel "Produk Pilihan" halaman utama toko.</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-16 p-16 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors" style="border-color: var(--border);">
                            <input type="checkbox" name="is_best_seller" {{ $product->is_best_seller ? 'checked' : '' }} style="width: 22px; height: 22px; accent-color: var(--primary); cursor:pointer;">
                            <div>
                                <div style="font-weight: 800; font-size: 15px;">Label Best Seller</div>
                                <div class="text-xs text-muted font-medium mt-4 lg:w-4/5">Tambahkan lencana visual <i class="fas fa-fire" style="color:#EF4444;"></i> Best Seller pada thumbnail katalog.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Action -->
                <div class="flex flex-col gap-12 mt-8">
                    <button type="submit" class="btn btn-primary" style="padding: 20px; font-size: 16px; font-weight: 800; border-radius: 16px; width: 100%; box-shadow: 0 8px 20px rgba(46, 125, 50, 0.25);">
                        <i class="fas fa-save" style="font-size: 18px;"></i> Simpan Perubahan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline" style="padding: 16px; border-radius: 16px; width: 100%; border: none; font-weight: 700; background: transparent; transition: background 0.2s;">
                        Batal & Kembali tanpa Menyimpan
                    </a>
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
        
        // Drag and drop mechanics
        const dropzone = document.getElementById('dropzone');
        dropzone.addEventListener('dragover', e => { 
            e.preventDefault(); 
            dropzone.style.borderColor = 'var(--primary)'; 
            dropzone.style.background = 'var(--primary-light)'; 
        });
        dropzone.addEventListener('dragleave', e => { 
            e.preventDefault(); 
            dropzone.style.borderColor = 'var(--border)'; 
            dropzone.style.background = '#F8FAF9'; 
        });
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