@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Procurement & PO</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola pengadaan barang dan hubungan dengan vendor produksi.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.purchase-orders.create') }}" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Create Purchase Order</a>
        </div>
    </div>

    <!-- PO Lifecycle Stats -->
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-icon" style="background: #FEF3C7; color: #B45309;"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="label">Pending Approval</div>
                <div class="value">4</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #DBEAFE; color: #1D4ED8;"><i class="fas fa-paper-plane"></i></div>
            <div class="stat-info">
                <div class="label">Sent to Supplier</div>
                <div class="value">7</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: #DCFCE7; color: #15803D;"><i class="fas fa-check-double"></i></div>
            <div class="stat-info">
                <div class="label">Received & Closed</div>
                <div class="value">12</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
            <div class="stat-info">
                <div class="label">Procurement Value</div>
                <div class="value" style="font-size: 20px;">@currency(42500000)</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="flex gap-12">
                <div class="search-bar" style="max-width: 320px; background: white; border: 1px solid var(--border);">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" placeholder="Cari PO Number atau Supplier...">
                </div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>PO Number</th>
                        <th>Supplier / Vendor</th>
                        <th>Order Date</th>
                        <th>Expected Delivery</th>
                        <th>Total Cost</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchase_orders as $po)
                    <tr>
                        <td><span style="font-weight: 800; color: var(--primary);">#{{ $po->order_number }}</span></td>
                        <td>
                            <div style="font-weight: 700;">{{ $po->supplier->name ?? 'Unknown Supplier' }}</div>
                            <div class="text-xs text-muted">ID: SUP-{{ $po->supplier_id }}</div>
                        </td>
                        <td><div style="font-weight: 600;">{{ $po->created_at->format('d M Y') }}</div></td>
                        <td><div class="text-muted fw-600">{{ $po->expected_delivery_date ? $po->expected_delivery_date->format('d M Y') : '-' }}</div></td>
                        <td><div style="font-weight: 800;">@currency($po->total_amount)</div></td>
                        <td>
                            @php
                                $statusClass = match($po->status) {
                                    'received' => 'badge-success',
                                    'sent' => 'badge-info',
                                    'draft' => 'badge-outline',
                                    'cancelled' => 'badge-danger',
                                    default => 'badge-warning'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ strtoupper($po->status) }}</span>
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.purchase-orders.show', $po) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-60">
                            <i class="fas fa-file-invoice text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                            <div class="text-muted font-bold">Belum ada riwayat purchase order.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchase_orders->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $purchase_orders->firstItem() }} - {{ $purchase_orders->lastItem() }} Dari {{ $purchase_orders->total() }} PO
            </div>
            <div class="flex gap-8">
                {{ $purchase_orders->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection