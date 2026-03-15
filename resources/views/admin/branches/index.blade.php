@extends('layouts.admin')

@section('title', 'Manajemen Cabang')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
    <i class="fas fa-chevron-right"></i>
    <span>Manajemen Cabang</span>
</div>

<div class="flex items-center justify-between mb-32">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Manajemen Cabang 🏪</h1>
        <p class="text-muted" style="font-size: 14px; font-weight: 500; margin-top: 4px;">Atur gudang, stan, atau cabang baru untuk ekspansi usahamu.</p>
    </div>
    <div class="flex gap-12">
        <button class="btn btn-primary" onclick="document.getElementById('addBranchModal').classList.add('active')">
            <i class="fas fa-plus"></i> Tambah Cabang
        </button>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Cabang</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branches as $branch)
                <tr>
                    <td>
                        <div style="font-weight: 700; color: var(--text-main);">
                            {{ $branch->name }}
                            @if($branch->is_main)
                                <span class="badge badge-success" style="margin-left: 8px;">UTAMA</span>
                            @endif
                        </div>
                    </td>
                    <td class="text-muted text-sm">{{ $branch->address ?: '-' }}</td>
                    <td class="text-muted text-sm">{{ $branch->phone ?: '-' }}</td>
                    <td>
                        @if($branch->is_active)
                            <span class="badge badge-success">AKTIF</span>
                        @else
                            <span class="badge badge-danger">NONAKTIF</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="flex gap-8 justify-end" style="justify-content: flex-end;">
                            <button class="btn-outline btn-sm" title="Edit" 
                                onclick="openEditModal({{ $branch->id }}, '{{ addslashes($branch->name) }}', '{{ addslashes($branch->address) }}', '{{ addslashes($branch->phone) }}', {{ $branch->is_main ? 'true' : 'false' }}, {{ $branch->is_active ? 'true' : 'false' }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            @if(!$branch->is_main)
                            <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus cabang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline btn-sm" style="color: var(--danger); border-color: rgba(239, 68, 68, 0.2);" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-40 text-muted">Belum ada cabang lain.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Cabang -->
<div class="cmd-palette-overlay" id="addBranchModal" style="align-items: center; padding-top: 0;">
    <div class="cmd-palette-box" style="padding: 24px; max-width: 500px;">
        <div class="flex items-center justify-between mb-24 border-bottom" style="padding-bottom: 16px;">
            <h3 style="font-size: 18px; font-weight: 800;">Tambah Cabang Baru</h3>
            <button onclick="document.getElementById('addBranchModal').classList.remove('active')" style="background:none; border:none; cursor:pointer; font-size:18px; color:var(--text-muted);">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('admin.branches.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Nama Cabang / Stan</label>
                <input type="text" name="name" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px;" placeholder="Mis. Cabang Bali" required>
            </div>
            <div style="margin-bottom: 16px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Alamat Cabang</label>
                <textarea name="address" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px; min-height: 80px;" placeholder="Alamat lengkap"></textarea>
            </div>
            <div style="margin-bottom: 24px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Nomor Telepon</label>
                <input type="text" name="phone" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px;" placeholder="08...">
            </div>
            
            <div class="flex items-center gap-16 mb-24">
                <label class="flex items-center gap-8 cursor-pointer" style="font-size: 13px; font-weight: 600;">
                    <input type="checkbox" name="is_main" value="1"> Jadikan Cabang Utama
                </label>
                <label class="flex items-center gap-8 cursor-pointer" style="font-size: 13px; font-weight: 600;">
                    <input type="checkbox" name="is_active" value="1" checked> Cabang Aktif Beroperasi
                </label>
            </div>

            <div class="flex justify-end gap-12">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('addBranchModal').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Cabang</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Cabang -->
<div class="cmd-palette-overlay" id="editBranchModal" style="align-items: center; padding-top: 0;">
    <div class="cmd-palette-box" style="padding: 24px; max-width: 500px;">
        <div class="flex items-center justify-between mb-24 border-bottom" style="padding-bottom: 16px;">
            <h3 style="font-size: 18px; font-weight: 800;">Edit Cabang</h3>
            <button onclick="document.getElementById('editBranchModal').classList.remove('active')" style="background:none; border:none; cursor:pointer; font-size:18px; color:var(--text-muted);">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="editForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 16px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Nama Cabang / Stan</label>
                <input type="text" name="name" id="edit_name" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px;" required>
            </div>
            <div style="margin-bottom: 16px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Alamat Cabang</label>
                <textarea name="address" id="edit_address" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px; min-height: 80px;"></textarea>
            </div>
            <div style="margin-bottom: 24px;">
                <label style="display:block; margin-bottom: 8px; font-size: 13px; font-weight: 700;">Nomor Telepon</label>
                <input type="text" name="phone" id="edit_phone" class="search-bar" style="width: 100%; max-width: 100%; background: var(--surface); border: 1px solid var(--border); padding: 12px 18px; border-radius: 12px; outline: none; font-size: 14px;">
            </div>
            
            <div class="flex items-center gap-16 mb-24">
                <label class="flex items-center gap-8 cursor-pointer" style="font-size: 13px; font-weight: 600;">
                    <input type="checkbox" name="is_main" id="edit_is_main" value="1"> Jadikan Cabang Utama
                </label>
                <label class="flex items-center gap-8 cursor-pointer" style="font-size: 13px; font-weight: 600;">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"> Cabang Aktif Beroperasi
                </label>
            </div>

            <div class="flex justify-end gap-12">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('editBranchModal').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, address, phone, isMain, isActive) {
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_address').value = address;
        document.getElementById('edit_phone').value = phone;
        document.getElementById('edit_is_main').checked = isMain;
        document.getElementById('edit_is_active').checked = isActive;
        
        document.getElementById('editForm').action = "/admin/branches/" + id;
        document.getElementById('editBranchModal').classList.add('active');
    }
</script>
@endsection
