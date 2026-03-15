@extends('layouts.admin')

@section('title', 'Daftar Supplier')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Suppliers Network</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola hubungan dengan mitra penyedia bahan baku dan kemasan.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary" style="background: var(--primary); color: white; border: none;"><i class="fas fa-plus-circle"></i> Tambah Supplier</a>
        </div>
    </div>

    <!-- Partner Insights -->
    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #E0F2FE; color: #0284C7;"><i class="fas fa-handshake"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Total Supplier</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $suppliers->total() }} Mitra</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #DCFCE7; color: #15803D;"><i class="fas fa-truck-loading"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">PO Dikirim</div>
                    <div style="font-size: 24px; font-weight: 900;">12 PO-Active</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FDF2F8; color: #DB2777;"><i class="fas fa-star"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Top Performer</div>
                    <div style="font-size: 20px; font-weight: 900;">Uji Matcha Corp.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="search-bar" style="max-width: 400px; background: white; border: 1px solid var(--border);">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Cari supplier atau kontak person...">
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Kontak & Email</th>
                        <th>Lokasi</th>
                        <th>Kategori Supply</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            <div class="flex items-center gap-12">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: #F8FAF9; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary);">
                                    {{ strtoupper(substr($supplier->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight: 800; font-size: 15px;">{{ $supplier->name }}</div>
                                    <div class="text-xs text-muted font-bold">{{ $supplier->code ?? 'SUP-REF' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $supplier->contact_name }}</div>
                            <div class="text-xs text-muted">{{ $supplier->email }}</div>
                        </td>
                        <td>
                            <div class="text-sm fw-600"><i class="fas fa-map-marker-alt text-muted mr-4"></i> {{ $supplier->city ?? 'Jakarta' }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:#F1F5F9; color:#475569;">{{ $supplier->supply_type ?? 'Matcha Powder' }}</span>
                        </td>
                        <td>
                            <span class="badge badge-success">ACTIVE</span>
                        </td>
                        <td style="text-align: right;">
                            <div class="flex gap-4 justify-end">
                                <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;" title="Edit"><i class="fas fa-pencil"></i></a>
                                <button class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;" title="WhatsApp"><i class="fab fa-whatsapp"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-60">
                            <i class="fas fa-truck text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                            <div class="text-muted font-bold">Tidak ada mitra supplier terdaftar.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($suppliers->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $suppliers->firstItem() }} - {{ $suppliers->lastItem() }} Dari {{ $suppliers->total() }} Mitra
            </div>
            <div class="flex gap-8">
                {{ $suppliers->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection