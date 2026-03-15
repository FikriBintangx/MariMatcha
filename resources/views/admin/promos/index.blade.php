@extends('layouts.admin')

@section('title', 'Promosi & Diskon')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Promotions & Coupons</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola kupon diskon dan penawaran khusus untuk meningkatkan loyalitas pelanggan.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.promos.create') }}" class="btn btn-primary" style="background: var(--primary); color: white; border: none;">
                <i class="fas fa-plus-circle"></i> Buat Promo Baru
            </a>
        </div>
    </div>

    <!-- Active Count Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="fas fa-ticket"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Total Promo</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $promos->count() }}</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #F0F9FF; color: #0284C7;"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Sedang Berjalan</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $promos->where('is_active', true)->filter(fn($p) => !$p->isExpired())->count() }}</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FFF7ED; color: #D97706;"><i class="fas fa-shopping-cart"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Total Penggunaan</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $promos->sum('used_count') }}</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FDF2F8; color: #DB2777;"><i class="fas fa-gift"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Top Performer</div>
                    <div style="font-size: 18px; font-weight: 800;">{{ $promos->sortByDesc('used_count')->first()->code ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="search-bar" style="max-width: 400px; background: white; border: 1px solid var(--border);">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Cari kode promo atau nama kampanye...">
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Kampanye Promo</th>
                        <th>Kode Kupon</th>
                        <th>Tipe Diskon</th>
                        <th>Nilai</th>
                        <th>Periode</th>
                        <th>Penggunaan</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $promo)
                        <tr>
                            <td>
                                <div style="font-weight: 800; font-size: 14.5px;">{{ $promo->name }}</div>
                                <div class="text-xs text-muted font-medium truncate" style="max-width: 200px;">
                                    {{ $promo->description }}</div>
                            </td>
                            <td>
                                <div style="background: #F8FAF9; border: 1px dashed var(--primary); padding: 4px 10px; border-radius: 6px; display: inline-block;">
                                    <code style="font-family: 'JetBrains Mono', monospace; font-weight: 900; color: var(--primary); font-size: 13px;">{{ $promo->code }}</code>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background:#F1F5F9; color:#475569; font-weight: 800; font-size: 10px;">{{ strtoupper($promo->type) }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 800; font-size: 15px; color: var(--text-main);">
                                    @if($promo->type === 'percentage')
                                        {{ $promo->value }}%
                                    @else
                                        @currency($promo->value)
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-bold" style="color: var(--text-main);">
                                    {{ $promo->valid_from->format('d M') }} — {{ $promo->valid_until->format('d M Y') }}
                                </div>
                                <div class="text-xs text-muted font-medium">{{ $promo->valid_until->diffForHumans() }}</div>
                            </td>
                            <td>
                                <div class="flex items-center gap-6">
                                    <div class="font-bold" style="font-size: 13.5px;">{{ $promo->used_count }}</div>
                                    <div class="text-xs text-muted font-bold">/ {{ $promo->usage_limit ?: '∞' }}</div>
                                </div>
                            </td>
                            <td>
                                @if(!$promo->is_active)
                                    <span class="badge badge-danger">NON-AKTIF</span>
                                @elseif($promo->isExpired())
                                    <span class="badge badge-warning">KADALUARSA</span>
                                @else
                                    <span class="badge badge-success">AKTIF</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="flex gap-4 justify-end">
                                    <a href="{{ route('admin.promos.edit', $promo) }}" class="btn btn-outline" style="width: 32px; height: 32px; padding: 0;" title="Edit"><i class="fas fa-pencil"></i></a>
                                    <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST"
                                        onsubmit="return confirm('Hapus kampanye promosi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline text-danger" style="width: 32px; height: 32px; padding: 0;" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-60">
                                <i class="fas fa-ticket-alt text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                                <div class="text-muted font-bold">Tidak ada penawaran aktif saat ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection