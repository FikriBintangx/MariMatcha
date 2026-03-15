@extends('layouts.admin')

@section('title', 'Laporan & Analitik')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Reports & Intelligence</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Pantau performa bisnis dan pertumbuhan MariMatcha secara real-time.</p>
        </div>
        <div class="flex gap-12">
            <button class="btn btn-outline"><i class="fas fa-sync"></i> Refresh Data</button>
            <a href="{{ route('admin.reports.export-sales-csv') }}" class="btn btn-primary" style="background: var(--primary); color: white; border: none;"><i class="fas fa-file-csv"></i> Export Data CSV</a>
        </div>
    </div>

    <!-- Quick Analytic Cards -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <a href="{{ route('admin.reports.sales') }}" class="card p-24" style="text-decoration: none; position: relative; overflow: hidden; background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);">
            <div class="flex items-center gap-20">
                <div class="stat-icon" style="background: var(--primary); color: white;"><i class="fas fa-chart-line-up"></i></div>
                <div>
                    <h3 style="color: var(--text-main); font-size: 18px; font-weight: 800;">Sales Report</h3>
                    <p class="text-xs text-muted font-bold">Ringkasan pendapatan & order</p>
                </div>
            </div>
            <i class="fas fa-chevron-right" style="position: absolute; right: 24px; top: 50%; transform: translateY(-50%); color: var(--primary); opacity: 0.3;"></i>
        </a>
        <a href="{{ route('admin.reports.stock') }}" class="card p-24" style="text-decoration: none; position: relative; overflow: hidden; background: linear-gradient(135deg, #ffffff 0%, #fff7ed 100%);">
            <div class="flex items-center gap-20">
                <div class="stat-icon" style="background: #F59E0B; color: white;"><i class="fas fa-warehouse-full"></i></div>
                <div>
                    <h3 style="color: var(--text-main); font-size: 18px; font-weight: 800;">Stock Report</h3>
                    <p class="text-xs text-muted font-bold">Kesehatan inventori & aset</p>
                </div>
            </div>
            <i class="fas fa-chevron-right" style="position: absolute; right: 24px; top: 50%; transform: translateY(-50%); color: #F59E0B; opacity: 0.3;"></i>
        </a>
        <a href="{{ route('admin.reports.export-sales-csv') }}" class="card p-24" style="text-decoration: none; position: relative; overflow: hidden; background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);">
            <div class="flex items-center gap-20">
                <div class="stat-icon" style="background: #0284C7; color: white;"><i class="fas fa-file-csv"></i></div>
                <div>
                    <h3 style="color: var(--text-main); font-size: 18px; font-weight: 800;">Raw Data Export</h3>
                    <p class="text-xs text-muted font-bold">Unduh dataset lengkap</p>
                </div>
            </div>
            <i class="fas fa-chevron-right" style="position: absolute; right: 24px; top: 50%; transform: translateY(-50%); color: #0284C7; opacity: 0.3;"></i>
        </a>
    </div>

    <!-- Charts Section -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <div class="card p-32">
            <div class="flex items-center justify-between mb-32">
                <div>
                    <h3 style="font-size: 20px; font-weight: 800;">Pendapatan & Pertumbuhan</h3>
                    <p class="text-sm text-muted">Perbandingan pendapatan 30 hari terakhir.</p>
                </div>
                <div class="flex gap-8">
                    <button class="btn btn-outline btn-sm">Daily</button>
                    <button class="btn btn-outline btn-sm active" style="border-color: var(--primary); color: var(--primary);">Monthly</button>
                </div>
            </div>
            <div style="height: 350px;">
                <canvas id="reportsMainChart"></canvas>
            </div>
        </div>

        <div class="card p-32">
            <h3 style="font-size: 20px; font-weight: 800; mb-24;">Top Categories</h3>
            <div style="height: 250px; display: flex; align-items: center; justify-content: center; position: relative;">
                <canvas id="categoryPieChart"></canvas>
            </div>
            <div class="mt-32 space-y-12">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-10">
                        <div style="width: 10px; height: 10px; border-radius: 50%; background: var(--primary);"></div>
                        <span class="text-sm fw-600">Pure Matcha</span>
                    </div>
                    <span class="text-sm fw-800">45%</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-10">
                        <div style="width: 10px; height: 10px; border-radius: 50%; background: #66BB6A;"></div>
                        <span class="text-sm fw-600">Matcha Sets</span>
                    </div>
                    <span class="text-sm fw-800">32%</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-10">
                        <div style="width: 10px; height: 10px; border-radius: 50%; background: #E8F5E9;"></div>
                        <span class="text-sm fw-600">Accessories</span>
                    </div>
                    <span class="text-sm fw-800">23%</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Main Line Chart
        const ctxMain = document.getElementById('reportsMainChart').getContext('2d');
        new Chart(ctxMain, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Revenue',
                    data: [12400000, 15800000, 18900000, 24500000],
                    borderColor: '#2E7D32',
                    backgroundColor: 'rgba(46, 125, 50, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { borderDash: [5, 5] }, ticks: { callback: v => 'Rp ' + v.toLocaleString() } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Pie Chart
        const ctxPie = document.getElementById('categoryPieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Pure Matcha', 'Matcha Sets', 'Accessories'],
                datasets: [{
                    data: [45, 32, 23],
                    backgroundColor: ['#2E7D32', '#66BB6A', '#E8F5E9'],
                    borderWidth: 0,
                    weight: 1
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endpush