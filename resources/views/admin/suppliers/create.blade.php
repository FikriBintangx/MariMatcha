@extends('layouts.admin')

@section('title', 'Tambah Supplier Baru')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Register Brand Supplier</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Daftarkan mitra supplier baru untuk rantai pasokan MariMatcha.</p>
        </div>
        <div>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
        </div>
    </div>

    <form action="{{ route('admin.suppliers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            <!-- Main Supplier Form -->
            <div class="card p-32">
                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Informasi Profil Supplier</h3>
                <div class="flex flex-col gap-24">
                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Nama Perusahaan / Brand *</label>
                        <input name="name" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" required placeholder="Contoh: Kyoto Matcha Co., Ltd." value="{{ old('name') }}">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Contact Person</label>
                            <input name="contact_person" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" placeholder="Nama PIC" value="{{ old('contact_person') }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Kategori Supply</label>
                            <input name="category" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" placeholder="Contoh: Green Tea, Matcha, Accessories" value="{{ old('category') }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Email Korespondensi</label>
                            <input name="email" type="email" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" placeholder="supplier@email.com" value="{{ old('email') }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Telepon / WhatsApp</label>
                            <input name="phone" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" placeholder="+62 8..." value="{{ old('phone') }}">
                        </div>
                    </div>

                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Alamat Kantor / Gudang</label>
                        <textarea name="address" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; min-height: 120px;" placeholder="Tuliskan alamat lengkap mitra...">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Side Image Form -->
            <div class="flex flex-col gap-24">
                <div class="card p-32">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 20px;">Logo Supplier</h3>
                    <div id="dropzone" style="border: 2px dashed var(--border); border-radius: 16px; padding: 32px; text-align: center; cursor: pointer; transition: var(--transition); background: #F8FAF9;" onclick="document.getElementById('imageInput').click()">
                        <i class="fas fa-building" style="font-size: 32px; color: var(--accent); margin-bottom: 12px;"></i>
                        <div style="font-weight: 800; font-size: 14px;">Pilih Logo</div>
                        <img id="preview" style="max-width: 100%; max-height: 150px; margin: 16px auto 0; border-radius: 10px; display: none;">
                    </div>
                    <input id="imageInput" name="image" type="file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                </div>

                <div class="flex flex-col gap-8">
                    <button type="submit" class="btn btn-primary" style="padding: 16px; font-size: 15px; width: 100%; border-radius: 12px;">
                        <i class="fas fa-save mr-8"></i> Simpan Supplier
                    </button>
                    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline" style="padding: 12px; width: 100%; border: none;">Batal</a>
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
    </script>
@endsection
