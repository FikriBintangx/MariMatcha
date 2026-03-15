@extends('layouts.admin')

@section('title', 'Kategori Produk')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Categories & Taxonomy</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola struktur departemen dan pengelompokan produk MariMatcha.</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 360px; gap: 32px; align-items: start;">
        <!-- Categories List -->
        <div class="card overflow-hidden">
            <div class="p-20 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
                <h3 style="font-size: 16px; font-weight: 800;">Daftar Kategori Aktif</h3>
                <span class="text-xs font-bold text-muted">{{ $categories->count() }} Kategori Terdaftar</span>
            </div>
            <div class="table-container">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="padding: 16px 24px;">Nama Kategori</th>
                            <th style="padding: 16px 24px;">Slug</th>
                            <th style="padding: 16px 24px;">Jumlah Produk</th>
                            <th style="padding: 16px 24px;">Status</th>
                            <th style="padding: 16px 24px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td style="padding: 16px 24px;">
                                    <div style="font-weight: 800; font-size: 15px; color: var(--text-main);">{{ $cat->name }}</div>
                                    <div class="text-xs text-muted font-bold mt-2" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $cat->description ?: 'No description provided.' }}
                                    </div>
                                </td>
                                <td style="padding: 16px 24px;">
                                    <span style="font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 800; color: var(--text-muted); background: #F1F5F9; padding: 4px 10px; border-radius: 6px;">
                                        /{{ $cat->slug }}
                                    </span>
                                </td>
                                <td style="padding: 16px 24px;">
                                    <div class="flex items-center gap-8">
                                        <div style="font-weight: 900; font-size: 16px;">{{ $cat->products_count }}</div>
                                        <div class="text-xs text-muted font-black" style="opacity: 0.5;">ITEM</div>
                                    </div>
                                </td>
                                <td style="padding: 16px 24px;">
                                    <span class="badge {{ $cat->is_active ? 'badge-success' : 'badge-danger' }}" style="font-size: 9px;">
                                        {{ $cat->is_active ? 'ENABLED' : 'DISABLED' }}
                                    </span>
                                </td>
                                <td style="padding: 16px 24px; text-align: right;">
                                    <div class="flex gap-4 justify-end">
                                        <button onclick="openEditModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description) }}', {{ $cat->is_active ? 'true' : 'false' }})" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0; border: none; background: var(--bg);" title="Edit Taxonomy"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? SKU produk di dalamnya akan menjadi uncategorized.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0; border: none; background: var(--bg); color: #EF4444;" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-80">
                                    <i class="fas fa-shapes text-muted opacity-20 mb-16" style="font-size: 64px;"></i>
                                    <div class="text-muted font-black" style="font-size: 18px;">Struktur Kategori Kosong</div>
                                    <p class="text-sm text-muted font-bold mt-8">Tambahkan kategori pertama Anda menggunakan panel di sebelah kanan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Category Form -->
        <div class="card p-32" style="position: sticky; top: 112px; background: #F8FAF9; border: 1px dashed var(--primary);">
            <div class="flex items-center gap-12 mb-24">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center;"><i class="fas fa-plus" style="font-size: 14px;"></i></div>
                <h3 style="font-size: 18px; font-weight: 900;">Tambah Baru</h3>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-col gap-20">
                @csrf
                <div class="flex flex-col gap-8">
                    <label class="text-xs font-black text-muted uppercase tracking-widest">Identifier Kategori</label>
                    <input name="name" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; font-weight: 700; border: 1px solid var(--border);" required placeholder="Contoh: Powder & Tea Leaf">
                </div>
                <div class="flex flex-col gap-8">
                    <label class="text-xs font-black text-muted uppercase tracking-widest">Deskripsi Publik</label>
                    <textarea name="description" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; min-height: 120px; font-size: 13px; font-weight: 600; line-height: 1.6; border: 1px solid var(--border);" placeholder="Jelaskan karakteristik atau koleksi produk dalam kategori ini..."></textarea>
                </div>
                <div class="flex items-center gap-12 p-12 rounded-xl" style="background: white; border: 1px solid var(--border);">
                    <input type="checkbox" name="is_active" id="is_active" checked style="width: 20px; height: 20px; accent-color: var(--primary);">
                    <label for="is_active" class="text-sm font-black text-primary">AKTIFKAN SEKARANG</label>
                </div>
                <button type="submit" class="btn btn-primary w-full mt-8" style="padding: 18px; font-size: 15px; border-radius: 14px; box-shadow: 0 8px 20px rgba(46, 125, 50, 0.2);">
                    Daftarkan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Modal Overlay -->
    <div id="editModal" class="hidden flex items-center justify-center" style="position: fixed; inset: 0; background: rgba(26, 28, 30, 0.6); backdrop-filter: blur(4px); z-index: 2000; padding: 24px;">
        <div class="card p-32" style="width: 100%; max-width: 520px; background: white; box-shadow: 0 32px 64px rgba(0,0,0,0.2);">
            <div class="flex justify-between items-center mb-24">
                <div class="flex items-center gap-12">
                    <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center;"><i class="fas fa-edit" style="font-size: 18px;"></i></div>
                    <h3 style="font-size: 20px; font-weight: 900;">Edit Taxon</h3>
                </div>
                <button onclick="closeEditModal()" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0; border: none; background: #F1F5F9;"><i class="fas fa-times"></i></button>
            </div>
            <form id="editForm" method="POST" class="flex flex-col gap-20">
                @csrf @method('PUT')
                <div class="flex flex-col gap-8">
                    <label class="text-xs font-black text-muted uppercase tracking-widest">Identifier Kategori</label>
                    <input name="name" id="editName" type="text" class="btn btn-outline" style="text-align: left; background: white; padding: 14px 18px; width: 100%; font-weight: 700; border: 1px solid var(--border);" required>
                </div>
                <div class="flex flex-col gap-8">
                    <label class="text-xs font-black text-muted uppercase tracking-widest">Deskripsi Publik</label>
                    <textarea name="description" id="editDesc" class="btn btn-outline" style="text-align: left; background: white; padding: 14px 18px; width: 100%; min-height: 120px; font-size: 14px; font-weight: 600; line-height: 1.6; border: 1px solid var(--border);"></textarea>
                </div>
                <div class="flex items-center gap-12 p-12 rounded-xl" style="background: #F8FAF9; border: 1px solid var(--border);">
                    <input type="checkbox" name="is_active" id="editActive" style="width: 20px; height: 20px; accent-color: var(--primary);">
                    <label for="editActive" class="text-sm font-black text-primary">KATEGORI AKTIF</label>
                </div>
                <div class="flex gap-16 mt-8">
                    <button type="button" onclick="closeEditModal()" class="btn btn-outline flex-1" style="padding: 16px; border-radius: 14px;">Batalkan</button>
                    <button type="submit" class="btn btn-primary flex-1" style="padding: 16px; border-radius: 14px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, desc, active) {
            document.getElementById('editName').value = name;
            document.getElementById('editDesc').value = desc;
            document.getElementById('editActive').checked = active;
            document.getElementById('editForm').action = '/admin/categories/' + id;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() { document.getElementById('editModal').classList.add('hidden'); }
        
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) { closeEditModal(); }
        }
    </script>
@endsection