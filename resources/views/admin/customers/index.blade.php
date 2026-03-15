@extends('layouts.admin')

@section('title', 'Daftar Pelanggan')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Customer Directory</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Kelola data pelanggan dan pantau loyalitas mereka terhadap MariMatcha.</p>
        </div>
        <div class="flex gap-12">
            <button class="btn btn-outline"><i class="fas fa-file-export"></i> Export Data</button>
        </div>
    </div>

    <!-- Customer Insights -->
    <div class="stats-grid">
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="fas fa-users"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Total Customer</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $customers->total() }}</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #EEF2FF; color: #4F46E5;"><i class="fas fa-user-plus"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Sign-up Bulan Ini</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $thisMonth }}</div>
                </div>
            </div>
        </div>
        <div class="card p-24">
            <div class="flex items-center gap-16">
                <div class="stat-icon" style="background: #FEF2F2; color: #EF4444;"><i class="fas fa-heart"></i></div>
                <div>
                    <div class="text-xs font-bold text-muted uppercase mb-2">Churn Rate</div>
                    <div style="font-size: 24px; font-weight: 900;">{{ $churnRate }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-16 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="search-bar" style="max-width: 400px; background: white; border: 1px solid var(--border);">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Cari nama atau email customer...">
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Email & Telepon</th>
                        <th>Total Order</th>
                        <th>Total Belanja</th>
                        <th>Tgl. Bergabung</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>
                            <div class="flex items-center gap-12">
                                <div class="user-avatar" style="width: 40px; height: 40px; font-size: 14px;">
                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight: 800; font-size: 15px;">{{ $customer->name }}</div>
                                    <div class="text-xs text-muted font-bold">@if($customer->orders_count > 5) <span class="badge badge-success" style="font-size: 8px; padding: 2px 6px;">VIP</span> @endif</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 14px;">{{ $customer->email }}</div>
                            <div class="text-xs text-muted">{{ $customer->phone ?? 'Belum ada nomor' }}</div>
                        </td>
                        <td>
                            <div class="badge badge-outline" style="border: 1px solid var(--border); font-weight: 700;">{{ $customer->orders_count ?? 0 }} Orders</div>
                        </td>
                        <td>
                            <div style="font-weight: 800; color: var(--primary);">@currency($customer->orders->sum('total') ?? 0)</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $customer->created_at->format('d M Y') }}</div>
                        </td>
                        <td style="text-align: right;">
                            <div class="flex gap-4 justify-end">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline" style="width: 36px; height: 36px; padding: 0;"><i class="fas fa-eye"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-60">
                            <i class="fas fa-users-slash text-muted opacity-20 mb-16" style="font-size: 48px;"></i>
                            <div class="text-muted font-bold">Tidak ada data pelanggan.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="p-20 border-top flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
            <div class="text-xs font-bold text-muted uppercase tracking-wider">
                Menampilkan {{ $customers->firstItem() }} - {{ $customers->lastItem() }} Dari {{ $customers->total() }} Customer
            </div>
            <div class="flex gap-8">
                {{ $customers->links() }}
            </div>
        </div>
        @endif
    </div>
@endsection