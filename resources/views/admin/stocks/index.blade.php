@extends('layouts.admin')

@section('title', 'Manajemen Stok')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Inventory & Stock</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Pantau ketersediaan stok produk dan riwayat pergerakan aset.</p>
        </div>
        <div class="flex gap-12">
            <button class="btn btn-outline"><i class="fas fa-history"></i> Riwayat Stok</button>
            <button class="btn btn-primary" style="background: var(--primary); color: white; border: none;"><i class="fas fa-plus-circle"></i> Penyesuaian Stok</button>
        </div>
    </div>

    <!-- Inventory Health Summary -->
    <div class="stats-grid">
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="fas fa-check-double"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase tracking-wider mb-2">Stok Aman</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $products->where('stock', '>', DB::raw('min_stock'))->count() }} Produk</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FFF7ED; color: #D97706;"><i class="fas fa-exclamation-circle"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase tracking-wider mb-2">Stok Rendah</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $products->where('stock', '<=', DB::raw('min_stock'))->where('stock', '>', 0)->count() }} Produk</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FEF2F2; color: #EF4444;"><i class="fas fa-times-circle"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase tracking-wider mb-2">Kehabisan Stok</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $products->where('stock', 0)->count() }} Produk</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #EEF2FF; color: #4F46E5;"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase tracking-wider mb-2">Valuasi Stok</div>
                    <div style="font-size: 24px; font-weight: 900;">@currency($products->sum(fn($p) => $p->price * $p->stock))</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex flex-wrap gap-12 items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="flex gap-12 items-center flex-1">
                <div class="search-bar" style="max-width: 320px; background: white; border: 1px solid var(--border);">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" placeholder="Cari nama atau SKU...">
                </div>
                <div class="flex gap-8">
                    <button class="btn btn-outline btn-sm active">Semua</button>
                    <button class="btn btn-outline btn-sm">Bawah Threshold</button>
                    <button class="btn btn-outline btn-sm">Habis</button>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Kondisi Stok</th>
                        <th>Current Stock</th>
                        <th>Min. Stock (Limit)</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>
                            <div class="flex items-center gap-12">
                                <div style="width: 36px; height: 36px; background: #F8FAF9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🍵</div>
                                <div>
                                    <div class="fw-800" style="font-size: 14px;">{{ $p->name }}</div>
                                    <div class="text-xs text-muted font-bold uppercase">{{ $p->sku }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #F1F5F9; color: #475569;">{{ $p->category->name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <div class="flex flex-col gap-6" style="width: 160px;">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span>{{ $p->stock }} Unit</span>
                                    <span class="text-muted">{{ min(100, $p->stock_percentage) }}%</span>
                                </div>
                                <div style="height: 6px; background: #F1F5F9; border-radius: 10px; overflow: hidden;">
                                    @php
                                        $barColor = $p->stock === 0 ? '#ef4444' : ($p->stock <= $p->min_stock ? '#f59e0b' : 'var(--primary)');
                                    @endphp
                                    <div style="height: 100%; width: {{ min(100, $p->stock_percentage) }}%; background: {{ $barColor }}; transition: width 0.5s ease;"></div>
                                </div>
                            </div>
                        </td>
                        <td><span style="font-weight: 800; font-size: 15px;">{{ $p->stock }}</span></td>
                        <td><span class="text-muted font-bold">{{ $p->min_stock }}</span></td>
                        <td>
                            @if($p->stock === 0)
                                <span class="badge badge-danger">OUT OF STOCK</span>
                            @elseif($p->stock <= $p->min_stock)
                                <span class="badge badge-warning">LOW STOCK</span>
                            @else
                                <span class="badge badge-success">IN STOCK</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <button class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Update Stok</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection