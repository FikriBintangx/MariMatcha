@extends('layouts.admin')
@section('title', 'Inventory Analysis')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 class="fw-800" style="font-size: 28px; letter-spacing: -0.5px;">Inventory Analysis</h1>
            <p class="text-sm text-muted">Real-time stock valuation and asset monitoring.</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.stocks.export') }}" class="btn btn-outline">
                <i class="fas fa-file-csv mr-8"></i> Export Ledger
            </a>
            <a href="{{ route('admin.purchase-orders.create') }}" class="btn btn-primary" style="background: var(--primary); color: white; border: none;">
                <i class="fas fa-plus-circle mr-8"></i> Create Purchase Order
            </a>
        </div>
    </div>

    <!-- Inventory Stats -->
    <div class="stats-grid mb-32" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
        <div class="card p-24 border-0 shadow-sm">
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-8">Asset Valuation</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900; color: var(--primary);">
                @currency($products->sum(fn($p) => $p->price * $p->stock))
            </div>
            <div class="text-xs text-muted mt-8 fw-600">Total potential revenue</div>
        </div>
        <div class="card p-24 border-0 shadow-sm">
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-8">Low Stock Items</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900; color: #F59E0B;">
                {{ $products->filter(fn($p) => $p->stock <= $p->min_stock && $p->stock > 0)->count() }}
            </div>
            <div class="text-xs text-muted mt-8 fw-600">Need attention soon</div>
        </div>
        <div class="card p-24 border-0 shadow-sm">
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-8">Out of Stock</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900; color: #EF4444;">
                {{ $products->where('stock', 0)->count() }}
            </div>
            <div class="text-xs text-muted mt-8 fw-600">Critical replenishment</div>
        </div>
        <div class="card p-24 border-0 shadow-sm">
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-8">Stock Turnover</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900;">2.4x</div>
            <div class="text-xs text-muted mt-8 fw-600">Avg. 30 days period</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="p-16 border-bottom flex justify-between items-center" style="background: rgba(248, 250, 249, 0.5);">
            <div class="search-container" style="width: 350px; background: white; border: 1px solid var(--border-color); display: flex; align-items: center; padding: 0 12px; border-radius: 10px;">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Search product name or SKU..." style="border: none; padding: 8px 12px; outline: none; width: 100%; font-size: 14px;">
            </div>
            <div class="flex gap-8">
                <button class="btn btn-sm btn-outline">All Categories</button>
                <button class="btn btn-sm btn-outline">Low Stock Only</button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="padding: 16px 24px;">SKU</th>
                        <th style="padding: 16px 24px;">Product</th>
                        <th style="padding: 16px 24px;">Category</th>
                        <th style="padding: 16px 24px;">Stock Level</th>
                        <th style="padding: 16px 24px;">Status</th>
                        <th style="padding: 16px 24px; text-align: right;">Valuation</th>
                    </tr>
                </thead>
                <tbody style="background: white;">
                    @foreach($products as $p)
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 20px 24px;">
                                <code class="text-xs fw-700 text-muted" style="background: #F1F5F9; padding: 4px 8px; border-radius: 4px;">{{ $p->sku }}</code>
                            </td>
                            <td style="padding: 20px 24px;">
                                <div class="flex items-center gap-12">
                                    <div style="width: 36px; height: 36px; background: #F8FAF9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🍵</div>
                                    <div class="fw-800" style="font-size: 14px;">{{ $p->name }}</div>
                                </div>
                            </td>
                            <td style="padding: 20px 24px;">
                                <span class="badge badge-outline" style="font-size: 10px;">{{ $p->category->name ?? 'None' }}</span>
                            </td>
                            <td style="padding: 20px 24px;">
                                <div class="flex flex-col gap-6" style="width: 140px;">
                                    <div class="flex justify-between items-center text-xs fw-700">
                                        <span>{{ $p->stock }} items</span>
                                        <span class="text-muted">{{ min(100, $p->stock_percentage) }}%</span>
                                    </div>
                                    <div style="height: 6px; background: #F1F5F9; border-radius: 10px; overflow: hidden;">
                                        @php
                                            $barColor = $p->stock === 0 ? '#ef4444' : ($p->stock <= $p->min_stock ? '#f59e0b' : 'var(--primary)');
                                        @endphp
                                        <div style="height: 100%; width: {{ min(100, $p->stock_percentage) }}%; background: {{ $barColor }}; border-radius: 10px; transition: width 0.5s ease;"></div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 20px 24px;">
                                @if($p->stock === 0)
                                    <span class="badge badge-danger">OUT OF STOCK</span>
                                @elseif($p->stock <= $p->min_stock)
                                    <span class="badge badge-warning">LOW STOCK</span>
                                @else
                                    <span class="badge badge-success">STABLE</span>
                                @endif
                            </td>
                            <td style="padding: 20px 24px; text-align: right;">
                                <div class="fw-800" style="font-size: 14px; color: var(--primary);">@currency($p->price * $p->stock)</div>
                                <div class="text-xs text-muted fw-600">@ @currency($p->price)</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-24 border-top" style="background: rgba(248, 250, 249, 0.5);">
            <div class="flex justify-between items-center">
                <div class="text-xs fw-800 text-muted uppercase tracking-wider">Inventory Health Monitor</div>
                <div class="flex items-center gap-12">
                    <span class="text-xs text-muted fw-700">TOTAL VALUATION:</span>
                    <span class="fw-900" style="font-size: 24px; color: var(--primary);">@currency($products->sum(fn($p) => $p->price * $p->stock))</span>
                </div>
            </div>
        </div>
    </div>
@endsection