@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Orders Management</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Pantau dan kelola semua pesanan pelanggan MariMatcha.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.orders.export') }}" class="btn btn-outline"><i class="fas fa-file-csv"></i> Export CSV</a>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="card mb-24" style="background: transparent; border: none; box-shadow: none;">
        <div class="flex gap-12 overflow-x-auto pb-4">
            <a href="{{ route('admin.orders.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline' }}">Semua Pesanan</a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn {{ request('status') === 'pending' ? 'btn-primary' : 'btn-outline' }}">Pending</a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="btn {{ request('status') === 'processing' ? 'btn-primary' : 'btn-outline' }}">Diproses</a>
            <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="btn {{ request('status') === 'completed' ? 'btn-primary' : 'btn-outline' }}">Selesai</a>
            <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="btn {{ request('status') === 'cancelled' ? 'btn-primary' : 'btn-outline' }}">Dibatalkan</a>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex flex-wrap gap-12 items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-12 items-center flex-1">
                <div class="search-bar" style="max-width: 320px; background: white; border: 1px solid var(--border);">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" name="search" placeholder="Cari Order ID atau Nama..." value="{{ request('search') }}">
                </div>
                <input type="date" name="date" class="btn btn-outline" style="padding: 8px 12px;" value="{{ request('date') }}">
                <button type="submit" class="btn btn-primary" style="padding: 10px 16px;">Filter</button>
            </form>
            
            <div class="flex gap-8">
                <div class="text-sm font-bold text-muted uppercase tracking-wider">{{ $orders->total() }} Pesanan Ditemukan</div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><span style="font-weight: 800; color: var(--primary);">#{{ $order->order_number }}</span></td>
                        <td>
                            <div class="flex items-center gap-10">
                                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px;">{{ strtoupper(substr($order->customer_name, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight: 700;">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-muted">{{ $order->customer_email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match($order->status) {
                                    'completed' => 'badge-success',
                                    'processing' => 'badge-warning',
                                    'shipped' => 'badge-info',
                                    'cancelled' => 'badge-danger',
                                    default => 'badge-info'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ strtoupper($order->status) }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}" style="background:transparent; border: 1px solid currentColor;">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </td>
                        <td><span style="font-weight: 800;">@currency($order->total)</span></td>
                        <td>
                            <div style="font-weight: 600;">{{ $order->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-muted">{{ $order->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td style="text-align: right;">
                            <div class="flex gap-4 justify-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;" title="Invoice"><i class="fas fa-file-invoice"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-60">
                            <i class="fas fa-shopping-bag text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                            <div class="text-muted font-bold">Tidak ada data pesanan yang cocok.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} Dari {{ $orders->total() }} Data
            </div>
            <div class="flex gap-8">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection