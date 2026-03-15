@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
    <style>
        .setting-tab {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: var(--radius-lg);
            font-weight: 700;
            font-size: 14px;
            transition: var(--transition);
        }
        .setting-tab:hover {
            background: var(--surface-hover);
            color: var(--primary);
        }
        .setting-tab.active {
            background: var(--primary-light);
            color: var(--primary);
        }
        :root[data-theme="dark"] .setting-tab.active {
            background: var(--primary-light);
        }
    </style>

    <div class="mb-32">
        <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; color: var(--text-main);">Pengaturan Sistem</h1>
        <p style="color: var(--text-muted); font-size: 14px; font-weight: 500;">Konfigurasi identitas toko, metode pembayaran, dan preferensi operasional.</p>
    </div>

    <div style="display: grid; grid-template-columns: 260px 1fr; gap: 40px; align-items: start;">
        <div class="flex flex-col gap-2 sticky top-[100px]">
            <a href="{{ route('admin.settings.index') }}" class="setting-tab active"><i class="fas fa-sliders-h w-4"></i> General Configuration</a>
            <a href="javascript:void(0)" onclick="alert('Module in development')" class="setting-tab"><i class="fas fa-credit-card w-4"></i> Payment Gateways</a>
            <a href="javascript:void(0)" onclick="alert('Module in development')" class="setting-tab"><i class="fas fa-truck w-4"></i> Shipping & Logistics</a>
            <a href="javascript:void(0)" onclick="alert('Module in development')" class="setting-tab"><i class="fas fa-users-cog w-4"></i> User Access Control</a>
            <a href="javascript:void(0)" onclick="alert('Module in development')" class="setting-tab"><i class="fas fa-bell w-4"></i> Notification Settings</a>
        </div>

        <div class="flex flex-col gap-24">
            <!-- General Settings -->
            <div class="card">
                <div class="p-24 border-bottom">
                    <h3 style="font-size: 18px; font-weight: 800;">Identitas Toko</h3>
                </div>
                <div class="p-24">
                    <form action="{{ route('admin.settings.update') }}" method="POST" class="flex flex-col gap-20">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="flex flex-col gap-8">
                                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Nama Platform</label>
                                <input type="text" name="site_name" value="MariMatcha" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                            </div>
                            <div class="flex flex-col gap-8">
                                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Tagline</label>
                                <input type="text" name="site_tagline" value="Authentic Japanese Matcha Experience" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                            </div>
                        </div>

                        <div class="flex flex-col gap-8">
                            <label class="text-xs fw-800 text-muted uppercase tracking-wider">Alamat Operasional</label>
                            <textarea name="address" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; min-height: 100px;">Jl. Matcha Raya No. 42, Kebayoran Baru, Jakarta Selatan</textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="flex flex-col gap-8">
                                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Email Support</label>
                                <input type="email" name="contact_email" value="hello@marimatcha.com" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                            </div>
                            <div class="flex flex-col gap-8">
                                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Telepon Komersial</label>
                                <input type="text" name="contact_phone" value="+62 21 5555 4444" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                            </div>
                        </div>

                        <div class="border-top pt-20 flex justify-end">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Currency & Format -->
            <div class="card">
                <div class="p-24 border-bottom">
                    <h3 style="font-size: 18px; font-weight: 800;">Lokalisasi & Format</h3>
                </div>
                <div class="p-24">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="flex flex-col gap-8">
                            <label class="text-xs fw-800 text-muted uppercase tracking-wider">Mata Uang Utama</label>
                            <select class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                                <option>Indonesian Rupiah (IDR)</option>
                                <option>United States Dollar (USD)</option>
                                <option>Japanese Yen (JPY)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-8">
                            <label class="text-xs fw-800 text-muted uppercase tracking-wider">Zona Waktu</label>
                            <select class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px;">
                                <option>(GMT+07:00) Jakarta</option>
                                <option>(GMT+09:00) Tokyo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection