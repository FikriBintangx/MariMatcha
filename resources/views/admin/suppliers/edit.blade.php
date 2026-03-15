@extends('layouts.admin')

@section('title', 'Edit Supplier - ' . $supplier->name)

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Edit Supplier</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Perbarui informasi kemitraan untuk <strong>{{ $supplier->name }}</strong>.</p>
        </div>
        <div>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
        </div>
    </div>

    <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            <!-- Main Supplier Form -->
            <div class="card p-32">
                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Informasi Profil Supplier</h3>
                <div class="flex flex-col gap-24">
                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Nama Perusahaan / Brand *</label>
                        <input name="name" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" required value="{{ old('name', $supplier->name) }}">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Contact Person</label>
                            <input name="contact_person" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" value="{{ old('contact_person', $supplier->contact_person) }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Kategori Supply</label>
                            <input name="category" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" value="{{ old('category', $supplier->category) }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Email Korespondensi</label>
                            <input name="email" type="email" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" value="{{ old('email', $supplier->email) }}">
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs font-bold text-muted uppercase tracking-wider">Telepon / WhatsApp</label>
                            <input name="phone" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%;" value="{{ old('phone', $supplier->phone) }}">
                        </div>
                    </div>

                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Alamat Kantor / Gudang</label>
                        <textarea name="address" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; min-height: 120px;">{{ old('address', $supplier->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Side Image Form -->
            <div class="flex flex-col gap-24">
                <div class="card p-32">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 20px;">Logo Supplier</h3>
                    <div id="dropzone" style="border: 2px dashed var(--border); border-radius: 16px; padding: 32px; text-align: center; cursor: pointer; transition: var(--transition); background: #F8FAF9;" onclick="document.getElementById('imageInput').click()">
                        <i class="fas fa-building" style="font-size: 32px; color: var(--accent); margin-bottom: 12px;"></i>
                        <div style="font-weight: 800; font-size: 14px;">Ganti Logo</div>
                        <img id="preview" 
                             src="{{ $supplier->image ? asset('storage/' . $supplier->image) : '' }}" 
                             style="max-width: 100%; max-height: 150px; margin: 16px auto 0; border-radius: 10px; display: {{ $supplier->image ? 'block' : 'none' }};">
                    </div>
                    <input id="imageInput" name="image" type="file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                </div>

                <div class="card p-24">
                    <label class="text-xs font-bold text-muted uppercase tracking-wider mb-12 block">Status Kemitraan</label>
                    <select name="status" class="btn btn-outline w-full" style="text-align: left; height: 44px; background: white;">
                        <option value="active" {{ $supplier->status == 'active' ? 'selected' : '' }}>AKTIF</option>
                        <option value="inactive" {{ $supplier->status == 'inactive' ? 'selected' : '' }}>NON-AKTIF</option>
                    </select>
                </div>

                <div class="flex flex-col gap-8">
                    <button type="submit" class="btn btn-primary" style="padding: 16px; font-size: 15px; width: 100%; border-radius: 12px;">
                        <i class="fas fa-save mr-8"></i> Perbarui Supplier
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
