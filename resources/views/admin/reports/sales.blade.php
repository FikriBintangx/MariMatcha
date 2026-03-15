@extends('layouts.admin')
@section('title', 'Sales Performance')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 class="fw-800" style="font-size: 28px; letter-spacing: -0.5px;">Sales Performance</h1>
            <p class="text-sm text-muted">A detailed analysis of revenue streams and order dynamics for {{ now()->format('F Y') }}.</p>
        </div>
        <div class="flex gap-12">
            <div class="bg-white flex items-center gap-12 px-16 py-8 shadow-sm border rounded-xl">
                <i class="far fa-calendar-alt text-muted"></i>
                <span class="text-sm fw-700">{{ now()->startOfMonth()->format('M d') }} — {{ now()->format('M d, Y') }}</span>
            </div>
            <button class="btn btn-outline" title="Download PDF"><i class="fas fa-file-pdf mr-8"></i> PDF</button>
            <a href="{{ route('admin.reports.export-sales-csv') }}" class="btn btn-primary" style="background: var(--primary); color: white; border: none;">
                <i class="fas fa-file-csv mr-8"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Sales KPI Grid -->
    <div class="grid-4 mb-32" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
        <div class="card p-24 border-0 shadow-sm">
            <div class="flex justify-between items-start mb-16">
                <div style="width: 40px; height: 40px; background: #ECFDF5; color: #10B981; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="text-right">
                    <div class="text-xs fw-800 text-green"><i class="fas fa-arrow-up"></i> 12.5%</div>
                    <div class="text-muted" style="font-size: 10px; font-weight: 600;">vs last month</div>
                </div>
            </div>
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-4">Total Revenue</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900;">@currency($totalRevenue)</div>
        </div>

        <div class="card p-24 border-0 shadow-sm">
            <div class="flex justify-between items-start mb-16">
                <div style="width: 40px; height: 40px; background: #EFF6FF; color: #3B82F6; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="text-right">
                    <div class="text-xs fw-800 text-green"><i class="fas fa-arrow-up"></i> 8.2%</div>
                    <div class="text-muted" style="font-size: 10px; font-weight: 600;">vs last month</div>
                </div>
            </div>
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-4">Total Orders</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900;">{{ $totalOrders }}</div>
        </div>

        <div class="card p-24 border-0 shadow-sm">
            <div class="flex justify-between items-start mb-16">
                <div style="width: 40px; height: 40px; background: #FFF7ED; color: #F59E0B; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="text-right">
                    <div class="text-xs fw-800 text-red"><i class="fas fa-arrow-down"></i> 2.4%</div>
                    <div class="text-muted" style="font-size: 10px; font-weight: 600;">vs last month</div>
                </div>
            </div>
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-4">Avg Order Value</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900;">
                @currency($totalOrders > 0 ? $totalRevenue / $totalOrders : 0)
            </div>
        </div>

        <div class="card p-24 border-0 shadow-sm">
            <div class="flex justify-between items-start mb-16">
                <div style="width: 40px; height: 40px; background: #F5F3FF; color: #8B5CF6; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-right">
                    <div class="text-xs fw-800 text-green"><i class="fas fa-arrow-up"></i> 5.4%</div>
                    <div class="text-muted" style="font-size: 10px; font-weight: 600;">vs last month</div>
                </div>
            </div>
            <div class="text-xs fw-700 text-muted uppercase tracking-wider mb-4">New Customers</div>
            <div class="stat-number" style="font-size: 24px; font-weight: 900;">24</div>
        </div>
    </div>

    <!-- Revenue Trend Chart -->
    <div class="card p-24 border-0 shadow-sm mb-32">
        <div class="flex justify-between items-center mb-24">
            <div>
                <h3 class="fw-800" style="font-size: 18px;">Revenue Trajectory</h3>
                <p class="text-xs text-muted">Daily performance vs previous period.</p>
            </div>
            <div class="flex bg-gray-50 p-4 border rounded-lg">
                <button class="btn btn-xs btn-ghost px-12 fw-700 active">Daya</button>
                <button class="btn btn-xs btn-ghost px-12 fw-700 text-muted">Week</button>
            </div>
        </div>
        <div style="height: 350px; width: 100%;">
            <canvas id="salesMainChart"></canvas>
        </div>
    </div>

    <div class="flex gap-24">
        <!-- Top Products -->
        <div class="card border-0 shadow-sm flex-1 overflow-hidden" style="flex: 1;">
            <div class="p-20 border-bottom flex justify-between items-center" style="background: rgba(248, 250, 249, 0.5);">
                <h3 class="fw-800" style="font-size: 16px;">Top Revenue Contributor</h3>
                <a href="{{ route('admin.products.index') }}" class="text-xs fw-700 text-primary">Full Catalog <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <table>
                    <tbody style="background: white;">
                        @foreach($reportData->take(5) as $item)
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 16px 24px;">
                                <div class="flex items-center gap-12">
                                    <div style="width: 36px; height: 36px; background: #F1F5F9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px;">🍵</div>
                                    <div>
                                        <div class="fw-800" style="font-size: 14px;">{{ $item['period'] }} Item</div>
                                        <div class="text-xs text-muted">{{ $item['orders'] }} orders</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 16px 24px; text-align: right;">
                                <div class="fw-800" style="font-size: 14px; color: var(--primary);">@currency($item['total'])</div>
                                <div class="text-xs text-green fw-700">+12.4%</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="card border-0 shadow-sm flex-1 overflow-hidden" style="flex: 1;">
            <div class="p-20 border-bottom" style="background: rgba(248, 250, 249, 0.5);">
                <h3 class="fw-800" style="font-size: 16px;">Recent Transactions</h3>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="padding: 12px 24px;">Order</th>
                            <th style="padding: 12px 24px;">Customer</th>
                            <th style="padding: 12px 24px; text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody style="background: white;">
                        @foreach(\App\Models\Order::latest()->take(5)->get() as $order)
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 16px 24px;">
                                <div class="fw-800" style="color: var(--primary);">#{{ $order->order_number }}</div>
                            </td>
                            <td style="padding: 16px 24px;">
                                <div class="fw-600 text-sm">{{ $order->customer_name }}</div>
                                <div class="text-xs text-muted">{{ $order->created_at->diffForHumans() }}</div>
                            </td>
                            <td style="padding: 16px 24px; text-align: right;">
                                <div class="fw-800" style="font-size: 14px;">@currency($order->total)</div>
                                <span class="badge badge-success" style="font-size: 9px; padding: 2px 6px;">PAID</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesMainChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(46, 125, 50, 0.2)');
        gradient.addColorStop(1, 'rgba(46, 125, 50, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Oct 1', 'Oct 7', 'Oct 14', 'Oct 21', 'Oct 31'],
                datasets: [{
                    label: 'Current Month',
                    data: [1200, 2800, 2400, 3900, 4800],
                    borderColor: '#2E7D32',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6
                }, {
                    label: 'Previous Month',
                    data: [1000, 2200, 2100, 3200, 4100],
                    borderColor: '#E2E8F0',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.4,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 12,
                        backgroundColor: '#1E293B',
                        titleFont: { size: 13, weight: '800' },
                        bodyFont: { size: 12 },
                        cornerRadius: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#F1F5F9' },
                        ticks: { color: '#64748B', font: { size: 11, weight: '600' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748B', font: { size: 11, weight: '600' } }
                    }
                }
            }
        });
    });
</script>
@endpush