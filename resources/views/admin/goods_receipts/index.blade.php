@extends('layouts.admin')

@section('title', 'Penerimaan Barang')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Goods Receipts</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Riwayat logistik barang masuk dan verifikasi stok dari supplier.</p>
        </div>
        <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Terima Barang Baru
        </a>
    </div>

    <!-- Logistik Summary -->
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="fas fa-file-invoice"></i></div>
            <div class="stat-info">
                <div class="label">Total Receipt (MTD)</div>
                <div class="value">{{ $totalReceiptsMTD }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #EEF2FF; color: #4F46E5;"><i class="fas fa-truck-loading"></i></div>
            <div class="stat-info">
                <div class="label">Item Masuk</div>
                <div class="value">1,240 Unit</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #FEF2F2; color: #EF4444;"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="label">Discrepancy Rate</div>
                <div class="value">{{ number_format($discrepancyRate, 1) }}%</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="search-bar" style="max-width: 400px; background: white; border: 1px solid var(--border);">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Cari Receipt ID atau Referensi PO...">
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Receipt ID</th>
                        <th>Ref. PO</th>
                        <th>Supplier</th>
                        <th>Tgl. Kedatangan</th>
                        <th>Total Item</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipts as $r)
                        <tr>
                            <td><span style="font-weight: 800; color: var(--primary);">#{{ $r->receipt_number }}</span></td>
                            <td><span class="text-muted font-bold" style="font-size: 13px;">#{{ $r->purchaseOrder->order_number }}</span></td>
                            <td>
                                <div class="flex items-center gap-10">
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px;">{{ substr($r->purchaseOrder->supplier->name, 0, 1) }}</div>
                                    <div style="font-weight: 700;">{{ $r->purchaseOrder->supplier->name }}</div>
                                </div>
                            </td>
                            <td><div style="font-weight: 600;">{{ $r->created_at->format('d M Y') }}</div></td>
                            <td><div style="font-weight: 800;">{{ number_format($r->total_items_received, 0) }} Unit</div></td>
                            <td>
                                @php
                                    $class = [
                                        'completed' => 'badge-success',
                                        'discrepancy' => 'badge-warning',
                                        'returned' => 'badge-danger'
                                    ][strtolower($r->status)] ?? 'badge-info';
                                @endphp
                                <span class="badge {{ $class }}">{{ strtoupper($r->status) }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div class="flex gap-4 justify-end">
                                    <a href="{{ route('admin.goods-receipts.show', $receipt) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;"><i class="fas fa-eye"></i></a>
                                    <button class="btn btn-outline" onclick="window.print()" style="width: 36px; height: 36px; padding: 0;"><i class="fas fa-print"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-60">
                                <i class="fas fa-box-archive text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                                <div class="text-muted font-bold">Belum ada riwayat penerimaan barang.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($receipts->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $receipts->firstItem() }} - {{ $receipts->lastItem() }} Dari {{ $receipts->total() }} Data
            </div>
            <div class="flex gap-8">
                {{ $receipts->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection