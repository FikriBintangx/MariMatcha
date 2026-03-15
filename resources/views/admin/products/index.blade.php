@extends('layouts.admin')

@section('title', 'Katalog Produk')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Products Management</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola koleksi matcha dan perlengkapan ritual teh kamu.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline"><i class="fas fa-tags"></i> Kategori</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Produk</a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-icon"><i class="fas fa-box"></i></div>
            <div class="stat-info">
                <div class="label">Total Produk</div>
                <div class="value">{{ $products->total() }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #DCFCE7; color: #15803D;"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="label">Produk Aktif</div>
                <div class="value">{{ $products->where('is_active', true)->count() }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #FEF3C7; color: #B45309;"><i class="fas fa-layer-group"></i></div>
            <div class="stat-info">
                <div class="label">Kategori</div>
                <div class="value">{{ \App\Models\Category::count() }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #E0F2FE; color: #0284C7;"><i class="fas fa-star"></i></div>
            <div class="stat-info">
                <div class="label">Avg Rating</div>
                <div class="value">4.8</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex flex-wrap gap-12 items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-12 items-center flex-1">
                <div class="search-bar" style="max-width: 320px; background: white; border: 1px solid var(--border);">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" name="search" placeholder="Cari nama atau SKU..." value="{{ request('search') }}">
                </div>
                <select name="category" class="btn btn-outline btn-sm" style="height: 40px;">
                    <option value="">Semua Kategori</option>
                    @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm" style="height: 40px;">Filter</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Produk</th>
                        <th>Detail Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="width: 48px; height: 48px; border-radius: 10px; overflow: hidden; background: #F8FAF9; border: 1px solid var(--border);">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color: var(--accent); font-size: 20px;"><i class="fas fa-image"></i></div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 800; color: var(--text-main); font-size: 14.5px;">{{ $product->name }}</div>
                            <div class="text-xs text-muted font-bold tracking-wider uppercase">SKU: {{ $product->sku ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background: var(--bg); color: var(--text-muted); border: 1px solid var(--border);">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </td>
                        <td>
                            <div style="font-weight: 800; color: var(--primary);">@currency($product->price)</div>
                        </td>
                        <td>
                            <div class="flex flex-col gap-4" style="width: 100px;">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span>{{ $product->stock }} Unit</span>
                                    <span class="text-muted">{{ min(100, floor(($product->stock / 100) * 100)) }}%</span>
                                </div>
                                <div style="height: 4px; background: #F1F5F9; border-radius: 10px; overflow: hidden;">
                                    @php
                                        $barColor = $product->stock === 0 ? '#ef4444' : ($product->stock <= $product->min_stock ? '#f59e0b' : 'var(--primary)');
                                    @endphp
                                    <div style="height: 100%; width: {{ min(100, floor(($product->stock / 100) * 100)) }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}" style="font-size: 9px; padding: 4px 10px;">
                                {{ $product->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="flex gap-4 justify-end">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;" title="Edit"><i class="fas fa-pencil"></i></a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline text-danger" style="width: 36px; height: 36px; padding: 0;" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-60">
                            <i class="fas fa-box-open text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                            <div class="text-muted font-bold">Belum ada produk dalam katalog.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} Dari {{ $products->total() }} Data
            </div>
            <div class="flex gap-8">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection
