@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
        <i class="fas fa-chevron-right"></i>
        <span>Dashboard Analytics</span>
    </div>

    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 class="typewriter-title" style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; display: inline-block;">Selamat Datang, {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }}! 🍵</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500; margin-top: 4px;">Berikut adalah rangkuman performa toko kamu hari ini.</p>
        </div>
        <div class="flex gap-12">
            <select class="btn btn-outline" style="appearance: none; padding-right: 32px; background: var(--surface) url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'16\' height=\'16\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 12px center;">
                <option>Hari Ini</option>
                <option>7 Hari Terakhir</option>
                <option selected>30 Hari Terakhir</option>
                <option>Tahun Ini</option>
            </select>
            <button class="btn btn-primary"><i class="fas fa-download"></i> Export Lap.</button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="stats-grid">
        <div class="card stat-card relative overflow-hidden">
            <div class="stat-icon"><i class="fas fa-money-bill-trend-up"></i></div>
            <div class="stat-info z-10 relative">
                <div class="label">Total Revenue</div>
                <div class="value">@currency($totalSales)</div>
                <div class="trend trend-up"><i class="fas fa-caret-up"></i> 14%</div>
            </div>
            <!-- Fake Sparkline -->
            <svg class="absolute bottom-0 left-0 w-full h-1/2 opacity-20" preserveAspectRatio="none" viewBox="0 0 100 100" style="position:absolute; bottom:0; left:0; width:100%; height:40px; pointer-events:none;">
                <path d="M0 100 L 0 80 Q 25 50, 50 70 T 100 40 L 100 100 Z" fill="var(--success)" />
            </svg>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(2, 132, 199, 0.1); color: #0284C7;"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-info">
                <div class="label">Orders Hari Ini</div>
                <div class="value animate-number" data-value="{{ $todayOrders }}">0</div>
                <div class="trend trend-up"><i class="fas fa-caret-up"></i> 8%</div>
            </div>
        </div>
        <div class="card stat-card bento-span-1">
            <div class="stat-icon" style="background: rgba(219, 39, 119, 0.1); color: #DB2777;"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="label">Total Customer</div>
                <div class="value animate-number" data-value="{{ $totalCustomers }}">0</div>
                <div class="trend trend-up"><i class="fas fa-caret-up"></i> 5%</div>
            </div>
        </div>
        <div class="card stat-card {{ $lowStockProducts->count() > 0 ? 'border-danger' : '' }}" style="{{ $lowStockProducts->count() > 0 ? 'border-color: rgba(239, 68, 68, 0.5); background: rgba(239, 68, 68, 0.02);' : '' }}">
            <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);"><i class="fas fa-box-open"></i></div>
            <div class="stat-info">
                <div class="label">Low Stock Alert</div>
                <div class="value" style="color: {{ $lowStockProducts->count() > 0 ? 'var(--danger)' : 'inherit' }}">{{ $lowStockProducts->count() }}</div>
                @if($lowStockProducts->count() > 0)
                    <div class="trend trend-down" style="animation: pulse-green 2s infinite;"><i class="fas fa-exclamation-triangle"></i> Perlu Restock</div>
                @else
                    <div class="trend trend-up" style="color: var(--text-muted);">Aman</div>
                @endif
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 32px;">
        <!-- Sales Chart -->
        <div class="card p-24">
            <div class="flex items-center justify-between mb-24">
                <h3 style="font-size: 18px; font-weight: 800;">Analisis Pendapatan</h3>
                <div class="flex gap-8" id="chart-filters">
                    <button class="btn btn-outline btn-sm filter-btn">7 Hari</button>
                    <button class="btn btn-primary btn-sm filter-btn active">30 Hari</button>
                </div>
            </div>
            <div style="height: 300px; position:relative;" id="chart-container">
                <canvas id="revenueDashboardChart"></canvas>
                <!-- Skeleton Overlay (Hidden by Default) -->
                <div class="chart-skeleton" style="position:absolute; top:0; left:0; width:100%; height:100%; display:none; background:inherit;">
                    <div class="skeleton" style="width: 100%; height: 100%;"></div>
                </div>
            </div>
        </div>

        <!-- Top Selling -->
        <div class="card">
            <div class="p-20 border-bottom">
                <h3 style="font-size: 18px; font-weight: 800;">Produk Terlaris</h3>
            </div>
            <div class="p-0">
                @forelse($bestSellers as $product)
                <div class="flex items-center gap-16 p-16 border-bottom">
                    <div style="width: 44px; height: 44px; background: var(--surface-hover); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        @else
                            🍵
                        @endif
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 14px; font-weight: 700;">{{ $product->name }}</div>
                        <div class="text-xs text-muted">{{ $product->sold_count ?? 0 }} Unit terjual</div>
                    </div>
                    <div class="text-right">
                        <div style="font-size: 14px; font-weight: 800; color: var(--primary);">@currency(($product->sold_count ?? 0) * $product->price)</div>
                    </div>
                    <button class="btn btn-outline" style="padding: 4px 8px; border:none;" title="Quick Actions">
                        <i class="fas fa-ellipsis-v text-muted"></i>
                    </button>
                </div>
                @empty
                <div class="p-40 text-center text-muted flex flex-col items-center justify-center gap-12" style="display: flex; flex-direction: column;">
                    <i class="fas fa-box-open text-muted" style="font-size: 48px; opacity:0.3;"></i>
                    <span>Belum ada data penjualan produk.</span>
                </div>
                @endforelse
            </div>
            <div class="p-16">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline w-full" style="font-size: 13px;">Lihat Semua Laporan</a>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Recent Orders -->
        <div class="card">
            <div class="p-20 border-bottom flex items-center justify-between">
                <h3 style="font-size: 18px; font-weight: 800;">Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}" style="font-size: 13px; font-weight: 700; color: var(--primary); text-decoration: none;">Lihat Semua →</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td><span style="font-weight:700; color:var(--primary);">#{{ $order->order_number }}</span></td>
                            <td>
                                <div style="font-weight:600;">{{ $order->customer_name }}</div>
                                <div class="text-xs text-muted">{{ $order->created_at->diffForHumans() }}</div>
                            </td>
                            <td>@currency($order->total)</td>
                            <td>
                                @php
                                    $statusClass = match($order->status) {
                                        'completed' => 'badge-success',
                                        'processing' => 'badge-warning',
                                        'cancelled' => 'badge-danger',
                                        default => 'badge-info'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ strtoupper($order->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-40 text-muted">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                                    <i class="fas fa-receipt text-muted" style="font-size: 40px; opacity:0.3;"></i>
                                    <span>Belum ada pesanan terbaru hari ini.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stock Alert & Activity -->
        <div class="card">
            <div class="p-20 border-bottom">
                <h3 style="font-size: 18px; font-weight: 800;">Peringatan Stok Rendah</h3>
            </div>
            <div class="p-0">
                @forelse($lowStockProducts as $lp)
                <div class="flex items-center gap-16 p-16 border-bottom hover:bg-gray-50 transition" style="transition: var(--transition);">
                    <div style="width: 40px; height: 40px; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-exclamation-triangle" style="animation: pulse-green 1.5s infinite;"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 14px; font-weight: 700;">{{ $lp->name }}</div>
                        <div class="text-xs text-muted">Sisa stok kritis: <span style="font-weight: 800; color: var(--danger);">{{ $lp->stock }} Unit</span></div>
                    </div>
                    <a href="{{ route('admin.stocks.index') }}" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Restock</a>
                </div>
                @empty
                <div class="p-40 text-center text-muted" style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                    <i class="fas fa-check-circle" style="font-size: 40px; color: var(--success); opacity:0.5;"></i>
                    <span>Seluruh persediaan stok dalam angka yang aman. ✨</span>
                </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueDashboardChart').getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(46, 125, 50, 0.2)');
        gradient.addColorStop(1, 'rgba(46, 125, 50, 0)');

        const salesData = {!! json_encode($salesChart) !!};

        let chart;
        function initChart() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const gridColor = isDark ? '#334155' : '#E2E8F0';
            const textColor = isDark ? '#94A3B8' : '#64748B';
            const tooltipBg = isDark ? '#0F172A' : '#1E293B';
            
            if (chart) chart.destroy();

            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesData.map(d => d.date),
                    datasets: [{
                        label: 'Revenue',
                        data: salesData.map(d => d.total),
                        borderColor: '#4CAF50',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#4CAF50',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: tooltipBg,
                            padding: 12,
                            titleFont: { size: 13, weight: '700' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { borderDash: [5, 5], color: gridColor },
                            ticks: { color: textColor, font: { weight: '600' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor, font: { weight: '600' } }
                        }
                    }
                }
            });
        }
        
        initChart();

        // Exposed globally for admin layout to call when theme toggles
        window.updateChartTheme = function() {
            initChart(); // Re-init with new CSS variables
        };

        // UI Interactions
        // Number Automation
        const counters = document.querySelectorAll('.animate-number');
        const speed = 200; // The lower the slower

        counters.forEach(counter => {
            const animate = () => {
                const value = +counter.getAttribute('data-value');
                const data = +counter.innerText;
                const time = value / speed;

                if(data < value) {
                    counter.innerText = Math.ceil(data + time);
                    setTimeout(animate, 15);
                } else {
                    counter.innerText = value;
                }
            }
            const value = +counter.getAttribute('data-value');
            if(value > 0) animate(); // Start if gt 0
        });

        // Typewriter Effect for Title
        const typeTitle = document.querySelector('.typewriter-title');
        if (typeTitle) {
            const originalText = typeTitle.innerText;
            typeTitle.innerText = '';
            let i = 0;
            const typeWriter = () => {
                if (i < originalText.length) {
                    typeTitle.innerHTML += originalText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50); // Typing speed
                }
            };
            setTimeout(typeWriter, 200); // Initial delay
        }

        // Skeleton Loading Simulation on Chart Filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const chartWrapper = document.getElementById('chart-container');
        const chartCanvas = document.getElementById('revenueDashboardChart');
        const skeletonOverlay = document.querySelector('.chart-skeleton');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state
                filterBtns.forEach(b => {
                    b.classList.remove('btn-primary', 'active');
                    b.classList.add('btn-outline');
                });
                this.classList.remove('btn-outline');
                this.classList.add('btn-primary', 'active');

                // Simulate Skeleton Network Request
                chartCanvas.style.opacity = '0';
                skeletonOverlay.style.display = 'block';
                
                setTimeout(() => {
                    skeletonOverlay.style.display = 'none';
                    chartCanvas.style.opacity = '1';
                    // Re-init or update chart data here in next steps
                    initChart();
                }, 1200);
            });
        });
    });
</script>
@endpush