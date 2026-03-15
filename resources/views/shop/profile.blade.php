@php
    $lang = app()->getLocale() == 'id' ? [
        'title' => 'Saya — MariMatcha',
        'sage_master' => 'Master Sage',
        'plat_rit' => 'Ritualis Platinum',
        'zen_init' => 'Inisiat Zen',
        'points' => 'Poin Loyalitas',
        'view_orders' => 'Lihat Pesanan',
        'edit_journey' => 'Ubah Profil',
        'account' => 'Akun',
        'shopping' => 'Belanja',
        'settings' => 'Pengaturan',
        'reward_tip' => 'Tips Hadiah',
        'reward_desc' => 'Tinggalkan ulasan foto di pesanan terakhir Anda untuk mendapatkan 50 poin tambahan.',
        'identity_title' => 'Identitas Karakter',
        'personal_info' => 'Informasi Pribadi',
        'manage_id' => 'Kelola identitas Anda di tempat perlindungan kami.',
        'cer_name' => 'Nama Lengkap',
        'dig_cour' => 'Alamat Email',
        'com_line' => 'Nomor Telepon',
        'update_rit' => 'Simpan Perubahan',
        'chg_pass' => 'Ubah Kata Sandi',
        'maintain_sec' => 'Jaga Keamanan akun Anda dengan sandi baru.',
        'res_pass' => 'Reset Kata Sandi',
        'conn_hub' => 'Hub Terhubung',
        'g_acc' => 'Akun Google',
        'apple_id' => 'Apple ID',
        'link' => 'Tautkan',
        'syncd' => 'Tersinkron',
        'rit_fulfill' => 'Pemenuhan Pemesanan',
        'addr_book' => 'Buku Alamat',
        'prim_sanc' => 'Alamat Pengiriman Utama',
        'no_addr' => 'Belum ada alamat',
        'man_dest' => 'Kelola Alamat',
        'pay_rits' => 'Metode Pembayaran',
        'mm_plat_card' => 'Kartu Kredit',
        'add_pay_meth' => '+ Tambah Kartu Baru',
        'order_hist' => 'Riwayat Pesanan',
        'full_hist' => 'Semua Riwayat',
        'cer_grad_set' => 'Set Grade Seremonial',
        'act_ord' => 'Aktif',
        'in_transit' => 'Dalam Perjalanan',
        'track_rit' => 'Lacak Pengiriman',
        'sys_gov' => 'Sistem',
        'priv_data' => 'Privasi',
        'man_sensor' => 'Kelola data Anda.',
        'region' => 'Bahasa & Wilayah',
        'alerts' => 'Notifikasi',
        'stock_alert' => 'Peringatan Stok NYALA',
        'end_sess' => 'Keluar Sesi',
        'ret_phys' => 'Logout dengan aman.',
        'dis_rit' => 'Hapus Akun',
        'perm_rem' => 'Hapus akun secara permanen.',
        'ident_update' => 'Foto Berhasil Diperbarui',
        'align_rit' => 'Menyimpan...',
        'ident_align' => 'Berhasil Disimpan',
        'rit_pres_update' => 'Profil Anda telah terupdate.',
        'manage_profile' => 'Kelola profil Anda di bagian ini.'
    ] : [
        'title' => 'Me — MariMatcha',
        'sage_master' => 'Sage Master',
        'plat_rit' => 'Platinum Member',
        'zen_init' => 'Zen Initiate',
        'points' => 'Loyalty Points',
        'view_orders' => 'View Orders',
        'edit_journey' => 'Edit Profile',
        'account' => 'Account',
        'shopping' => 'Shopping',
        'settings' => 'Settings',
        'reward_tip' => 'Rewards Tip',
        'reward_desc' => 'Leave a photo review on your last order to earn 50 bonus loyalty points.',
        'identity_title' => 'Personal Identity',
        'personal_info' => 'Personal Information',
        'manage_id' => 'Manage your identity in our sanctuary.',
        'cer_name' => 'Full Name',
        'dig_cour' => 'Email Address',
        'com_line' => 'Phone Number',
        'update_rit' => 'Save Changes',
        'chg_pass' => 'Change Password',
        'maintain_sec' => 'Maintain the sanctity of your account with a fresh cipher.',
        'res_pass' => 'Reset Password',
        'conn_hub' => 'Connected Hubs',
        'g_acc' => 'Google Account',
        'apple_id' => 'Apple ID',
        'link' => 'Link',
        'syncd' => 'Synced',
        'rit_fulfill' => 'Order Fulfillment',
        'addr_book' => 'Address Book',
        'prim_sanc' => 'Primary Address',
        'no_addr' => 'No address added yet',
        'man_dest' => 'Manage Address',
        'pay_rits' => 'Payment Methods',
        'mm_plat_card' => 'Credit Card',
        'add_pay_meth' => '+ Add New Card',
        'order_hist' => 'Order History',
        'full_hist' => 'Full History',
        'cer_grad_set' => 'Ceremonial Grade Set',
        'act_ord' => 'Active',
        'in_transit' => 'In Transit',
        'track_rit' => 'Track Shipping',
        'sys_gov' => 'System',
        'priv_data' => 'Privacy',
        'man_sensor' => 'Manage your data.',
        'region' => 'Language & Region',
        'alerts' => 'Notifications',
        'stock_alert' => 'Stock Alerts ON',
        'end_sess' => 'Log Out',
        'ret_phys' => 'Sign out safely.',
        'dis_rit' => 'Delete Account',
        'perm_rem' => 'Permanently delete your account.',
        'ident_update' => 'Avatar Updated Successfully',
        'align_rit' => 'Saving...',
        'ident_align' => 'Saved successfully',
        'rit_pres_update' => 'Your profile has been updated.',
        'manage_profile' => 'Manage your profile in this section.'
    ];
@endphp
@extends('layouts.shop')
@section('title', $lang['title'])

@section('content')



    <div class="max-w-6xl mx-auto px-4 py-12">
        <!-- 🌿 Premium Hero Header -->
        <div
            class="relative mb-16 rounded-[48px] overflow-hidden bg-white shadow-[0_20px_80px_rgba(0,0,0,0.05)] border border-slate-100 p-12 transition-all duration-500 hover:shadow-2xl">
            <div class="absolute inset-x-0 top-0 h-48 bg-gradient-to-r from-[#2E7D32] to-[#66BB6A] opacity-10"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center md:items-end gap-8">
                <!-- Avatar Hub -->
                <div class="relative group">
                    <div
                        class="w-40 h-40 rounded-[40px] border-4 border-white shadow-2xl overflow-hidden bg-slate-50 relative">
                        <img id="profile-avatar"
                            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2E7D32&color=fff&size=400"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <label for="avatar-upload"
                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-all duration-300">
                            <i class="fas fa-camera text-white text-2xl"></i>
                            <input type="file" id="avatar-upload" hidden onchange="previewAvatar(this)">
                        </label>
                    </div>
                </div>

                <div class="flex-1 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                        <h1 class="text-4xl font-black text-slate-800 tracking-tight">{{ $user->name }}</h1>
                        <span
                            class="inline-block px-4 py-1.5 rounded-full bg-[#E8F5E9] text-[#2E7D32] text-[10px] font-black uppercase tracking-widest w-fit mx-auto md:mx-0">
                            @if($user->loyalty_points >= 2000) Sage Master @elseif($user->loyalty_points >= 1000) Platinum
                            Ritualist @else Zen Initiate @endif
                        </span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start gap-6 text-slate-500 font-bold text-sm">
                        <div class="flex items-center gap-2"><i
                                class="fas fa-fingerprint border border-slate-200 p-2 rounded-lg text-[#2E7D32]"></i> ID:
                            #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="flex items-center gap-2"><i
                                class="fas fa-calendar-alt border border-slate-200 p-2 rounded-lg"></i>
                            {{ $user->created_at->format('M Y') }}</div>
                    </div>
                </div>

                <!-- Stats & Quick Actions -->
                <div class="flex flex-col gap-4 min-w-[300px]">
                    <div class="bg-matcha-50 rounded-3xl p-6 border border-matcha-100 relative overflow-hidden">
                        <div class="flex justify-between items-end mb-3">
                            <div>
                                <div class="text-[10px] font-black uppercase text-matcha-600 tracking-widest mb-1">
                                    {{ $lang['points'] }}</div>
                                <div class="text-2xl font-black text-slate-800">{{ number_format($user->loyalty_points) }}
                                    <span class="text-slate-300">/ 5,000</span></div>
                            </div>
                            <i class="fas fa-crown text-3xl text-[#2E7D32]/20"></i>
                        </div>
                        <div class="w-full h-2 bg-white rounded-full overflow-hidden shadow-inner">
                            <div class="h-full bg-gradient-to-r from-[#2E7D32] to-[#66BB6A] rounded-full transition-all duration-1000 ease-out"
                                style="width: {{ min(($user->loyalty_points / 5000) * 100, 100) }}%"></div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('shop.orders') }}"
                            class="flex-1 py-4 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest text-center hover:bg-black transition-all">{{ $lang['view_orders'] }}</a>
                        <button onclick="scrollToSection('account-section')"
                            class="flex-1 py-4 bg-white border border-slate-200 rounded-2xl text-[10px] font-black uppercase tracking-widest text-center hover:bg-slate-50 transition-all">{{ $lang['edit_journey'] }}</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🏗️ Modular Section Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Sidebar Navigation -->
            <div class="lg:col-span-3">
                <nav class="sticky top-32 space-y-2">
                    <a href="#account-section"
                        class="nav-jump group flex items-center gap-4 p-4 rounded-2xl bg-[#E8F5E9] text-[#2E7D32] transition-colors font-black text-sm uppercase tracking-widest">
                        <span
                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-white shadow-sm transition-transform group-hover:rotate-6"><i
                                class="fas fa-user-circle"></i></span>
                        {{ $lang['account'] }}
                    </a>
                    <a href="#shopping-section"
                        class="nav-jump group flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 transition-colors font-black text-sm uppercase tracking-widest text-slate-400">
                        <span
                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-white shadow-sm transition-transform group-hover:rotate-6"><i
                                class="fas fa-shopping-bag"></i></span>
                        {{ $lang['shopping'] }}
                    </a>
                    <a href="#settings-section"
                        class="nav-jump group flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 transition-colors font-black text-sm uppercase tracking-widest text-slate-400">
                        <span
                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-white shadow-sm transition-transform group-hover:rotate-6"><i
                                class="fas fa-sliders-h"></i></span>
                        {{ $lang['settings'] }}
                    </a>
                    <div class="mt-8 pt-8 border-t border-slate-100">
                        <div class="p-6 bg-[#2E7D32] rounded-[32px] text-white relative overflow-hidden">
                            <i class="fas fa-leaf absolute -right-4 -bottom-4 text-white/10 text-6xl rotate-12"></i>
                            <h4 class="font-black text-xs uppercase tracking-widest mb-2">{{ $lang['reward_tip'] }}</h4>
                            <p class="text-[11px] font-bold opacity-80 leading-relaxed">{{ $lang['reward_desc'] }}</p>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-9 space-y-12">

                <!-- 👤 1. Account Section -->
                <section id="account-section" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="h-px bg-slate-100 flex-1"></div>
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-slate-400">
                            {{ $lang['identity_title'] }}</h2>
                        <div class="h-px bg-slate-100 flex-1"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Personal Info Card -->
                        <div
                            class="md:col-span-2 bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl">
                            <div class="flex justify-between items-center mb-10">
                                <div>
                                    <h3 class="text-xl font-black text-slate-800">{{ $lang['personal_info'] }}</h3>
                                    <p class="text-xs font-bold text-slate-400 mt-1">{{ $lang['manage_profile'] }}</p>
                                </div>
                                <button
                                    class="bg-slate-50 text-slate-400 w-10 h-10 rounded-full hover:bg-matcha-50 hover:text-matcha-600 transition-colors"><i
                                        class="fas fa-pen text-xs"></i></button>
                            </div>
                            <form onsubmit="handleSave(event)" class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div class="space-y-3">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-[#2E7D32]">{{ $lang['cer_name'] }}</label>
                                    <input type="text" value="{{ $user->name }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-[#2E7D32]/20 focus:bg-white transition-all font-bold text-slate-700">
                                </div>
                                <div class="space-y-3">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-[#2E7D32]">{{ $lang['dig_cour'] }}</label>
                                    <input type="email" value="{{ $user->email }}" readonly
                                        class="w-full px-6 py-4 bg-slate-100/50 border border-slate-100 rounded-2xl font-bold text-slate-400 cursor-not-allowed">
                                </div>
                                <div class="space-y-3">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-[#2E7D32]">{{ $lang['com_line'] }}</label>
                                    <input type="text" value="{{ $user->phone ?? '+62 821-xxxx-xxxx' }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-[#2E7D32]/20 focus:bg-white transition-all font-bold text-slate-700">
                                </div>
                                <div class="flex items-end">
                                    <button type="submit"
                                        class="w-full py-5 bg-[#2E7D32] text-white rounded-[20px] font-black text-xs uppercase tracking-widest shadow-lg shadow-[#2E7D32]/20 hover:-translate-y-1 transition-all haptic-pop">{{ $lang['update_rit'] }}</button>
                                </div>
                            </form>
                        </div>

                        <!-- Change Password -->
                        <div
                            class="bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl">
                            <div class="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mb-8">
                                <i class="fas fa-lock text-xl"></i></div>
                            <h3 class="text-lg font-black text-slate-800 mb-2">{{ $lang['chg_pass'] }}</h3>
                            <p class="text-[11px] font-bold text-slate-400 leading-relaxed mb-8">{{ $lang['maintain_sec'] }}
                            </p>
                            <button
                                class="w-full py-4 bg-white border border-red-100 text-red-500 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">{{ $lang['res_pass'] }}</button>
                        </div>

                        <!-- Connected Accounts -->
                        <div
                            class="bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl">
                            <h3 class="text-lg font-black text-slate-800 mb-6">{{ $lang['conn_hub'] }}</h3>
                            <div class="space-y-4">
                                <div
                                    class="flex items-center justify-between p-5 bg-slate-50 rounded-2xl border border-slate-100 group cursor-pointer hover:bg-white transition-all">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-red-500">
                                            <i class="fab fa-google"></i></div>
                                        <span
                                            class="text-[11px] font-black uppercase tracking-widest text-slate-400 group-hover:text-slate-700 transition-colors">{{ $lang['g_acc'] }}</span>
                                    </div>
                                    <span
                                        class="text-[9px] font-black bg-slate-200 text-slate-500 px-3 py-1 rounded-full uppercase">{{ $lang['link'] }}</span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-5 bg-matcha-50 rounded-2xl border border-matcha-100 group cursor-pointer hover:bg-white transition-all">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-800">
                                            <i class="fab fa-apple"></i></div>
                                        <span
                                            class="text-[11px] font-black uppercase tracking-widest text-slate-800">{{ $lang['apple_id'] }}</span>
                                    </div>
                                    <span
                                        class="text-[9px] font-black bg-[#2E7D32] text-white px-3 py-1 rounded-full uppercase">{{ $lang['syncd'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 🛒 2. Shopping Section -->
                <section id="shopping-section" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="h-px bg-slate-100 flex-1"></div>
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-slate-400">{{ $lang['rit_fulfill'] }}
                        </h2>
                        <div class="h-px bg-slate-100 flex-1"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Address Book -->
                        <div
                            class="bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl relative overflow-hidden group">
                            <i
                                class="fas fa-map-marked-alt absolute -right-4 -bottom-4 text-slate-50 text-8xl group-hover:rotate-12 transition-transform"></i>
                            <div class="relative z-10">
                                <h3 class="text-lg font-black text-slate-800 mb-2">{{ $lang['addr_book'] }}</h3>
                                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 mt-6 mb-8">
                                    <div class="text-[9px] font-black text-[#2E7D32] uppercase mb-2 tracking-widest">
                                        {{ $lang['prim_sanc'] }}</div>
                                    <p class="text-xs font-bold text-slate-600 line-clamp-2 italic leading-relaxed">
                                        "{{ $user->address ?? 'No address added yet' }}"</p>
                                </div>
                                <button
                                    class="text-[11px] font-black uppercase tracking-widest text-[#2E7D32] flex items-center gap-2 hover:gap-4 transition-all">{{ $lang['man_dest'] }}
                                    <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div
                            class="bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl">
                            <h3 class="text-lg font-black text-slate-800 mb-6">{{ $lang['pay_rits'] }}</h3>
                            <div
                                class="p-6 bg-gradient-to-br from-[#2E7D32] to-[#66BB6A] rounded-[32px] text-white shadow-xl shadow-[#2E7D32]/20 mb-8 relative overflow-hidden group">
                                <i
                                    class="fab fa-cc-visa absolute -right-6 -bottom-6 text-white/10 text-9xl group-hover:rotate-12 transition-transform"></i>
                                <div class="relative z-10">
                                    <div class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-8">
                                        {{ $lang['mm_plat_card'] }}</div>
                                    <div
                                        class="text-xl font-black tracking-[0.3em] mb-8 group-hover:tracking-[0.4em] transition-all">
                                        •••• •••• •••• 4421</div>
                                    <div class="flex justify-between items-end">
                                        <span
                                            class="text-[10px] font-black uppercase tracking-widest opacity-80">{{ strtoupper($user->name) }}</span>
                                        <i class="fas fa-certificate animate-pulse"></i>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="w-full py-4 border border-dashed border-slate-200 rounded-3xl text-[10px] font-black uppercase tracking-widest text-slate-400 hover:border-[#2E7D32] hover:text-[#2E7D32] transition-colors">{{ $lang['add_pay_meth'] }}</button>
                        </div>

                        <!-- Order History & Active Orders -->
                        <div
                            class="md:col-span-2 bg-white rounded-[40px] border border-slate-100 p-10 shadow-[0_10px_40px_rgba(0,0,0,0.02)] transition-all hover:shadow-xl">
                            <div class="flex justify-between items-center mb-10">
                                <h3 class="text-xl font-black text-slate-800">{{ $lang['order_hist'] }}</h3>
                                <a href="{{ route('shop.orders') }}"
                                    class="text-[10px] font-black text-slate-400 hover:text-[#2E7D32] uppercase tracking-widest">{{ $lang['full_hist'] }}
                                    <i class="fas fa-external-link-alt ml-2"></i></a>
                            </div>
                            <div class="space-y-6">
                                <!-- Shipped Order Highlight -->
                                <div
                                    class="p-8 bg-slate-50 rounded-[32px] border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:bg-[#E8F5E9] transition-all group">
                                    <div class="flex items-center gap-6">
                                        <div
                                            class="w-20 h-20 bg-white rounded-[24px] shadow-sm flex items-center justify-center text-3xl group-hover:rotate-6 transition-transform">
                                            🍵</div>
                                        <div>
                                            <div
                                                class="text-[10px] font-black uppercase text-slate-300 tracking-[0.2em] mb-2">
                                                Order #RI-92931 / {{ $lang['act_ord'] }}</div>
                                            <h4 class="font-black text-lg text-slate-800">{{ $lang['cer_grad_set'] }}</h4>
                                            <div class="flex items-center gap-3 mt-2">
                                                <span
                                                    class="inline-block w-2 h-2 rounded-full bg-[#2E7D32] animate-pulse"></span>
                                                <span
                                                    class="text-[11px] font-bold text-[#2E7D32] uppercase">{{ $lang['in_transit'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        class="px-8 py-4 bg-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-sm hover:shadow-md transition-all">{{ $lang['track_rit'] }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ⚙️ 3. Settings Section -->
                <section id="settings-section" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="h-px bg-slate-100 flex-1"></div>
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-slate-400">{{ $lang['sys_gov'] }}</h2>
                        <div class="h-px bg-slate-100 flex-1"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Privacy & Data -->
                        <div
                            class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group cursor-pointer">
                            <div
                                class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-[#E8F5E9] group-hover:text-[#2E7D32] transition-colors">
                                <i class="fas fa-database"></i></div>
                            <h4 class="font-black text-sm uppercase tracking-widest mb-2 text-slate-800">
                                {{ $lang['priv_data'] }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 leading-relaxed">{{ $lang['man_sensor'] }}</p>
                        </div>

                        <!-- Region / Language -->
                        <div
                            class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                            <div
                                class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mb-6 text-xl">
                                🌐</div>
                            <h4 class="font-black text-sm uppercase tracking-widest mb-4 text-slate-800">
                                {{ $lang['region'] }}</h4>
                            <div class="flex flex-col gap-3">
                                <a href="{{ route('shop.set-locale', 'en') }}"
                                    class="py-3 px-4 rounded-2xl font-bold text-xs uppercase tracking-widest text-center transition-all {{ app()->getLocale() == 'en' ? 'bg-[#2E7D32] text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">English
                                    (USD)</a>
                                <a href="{{ route('shop.set-locale', 'id') }}"
                                    class="py-3 px-4 rounded-2xl font-bold text-xs uppercase tracking-widest text-center transition-all {{ app()->getLocale() == 'id' ? 'bg-[#2E7D32] text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">Bahasa
                                    Indonesia (IDR)</a>
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div
                            class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group cursor-pointer transition-all">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center group-hover:bg-[#E8F5E9] group-hover:text-[#2E7D32] transition-colors">
                                    <i class="fas fa-bell"></i></div>
                                <div class="w-12 h-6 bg-[#2E7D32] rounded-full relative shadow-inner">
                                    <div class="absolute top-1 right-1 w-4 h-4 bg-white rounded-full"></div>
                                </div>
                            </div>
                            <h4 class="font-black text-sm uppercase tracking-widest mb-2 text-slate-800">
                                {{ $lang['alerts'] }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 leading-relaxed">{{ $lang['stock_alert'] }}</p>
                        </div>

                        <!-- Logout -->
                        <div class="bg-slate-900 rounded-[40px] p-8 text-white hover:bg-black transition-all group cursor-pointer"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <div class="w-12 h-12 bg-white/10 text-white rounded-2xl flex items-center justify-center mb-6">
                                <i class="fas fa-sign-out-alt"></i></div>
                            <h4 class="font-black text-sm uppercase tracking-widest mb-2">{{ $lang['end_sess'] }}</h4>
                            <p class="text-[10px] font-black opacity-40 leading-relaxed">{{ $lang['ret_phys'] }}</p>
                            <form id="logout-form" action="{{ route('shop.logout') }}" method="POST" class="hidden">@csrf
                            </form>
                        </div>

                        <!-- Delete Account -->
                        <div
                            class="md:col-span-1 lg:col-span-2 bg-red-50/20 border border-dashed border-red-100 rounded-[40px] p-8 group hover:bg-red-50 transition-all cursor-pointer">
                            <div class="flex items-center gap-6">
                                <div
                                    class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-all">
                                    <i class="fas fa-user-slash"></i></div>
                                <div>
                                    <h4 class="font-black text-sm uppercase tracking-widest text-slate-800">
                                        {{ $lang['dis_rit'] }}</h4>
                                    <p class="text-[10px] font-bold text-red-400 mt-1">{{ $lang['perm_rem'] }}</p>
                                </div>
                                <i
                                    class="fas fa-arrow-right ml-auto text-red-200 group-hover:text-red-500 group-hover:translate-x-2 transition-all"></i>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>

    <style>
        /* Premium Smooth Scrolling Section Jumps */
        .nav-jump {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .nav-jump:hover {
            transform: translateX(10px);
        }

        html {
            scroll-behavior: smooth;
        }

        /* Floating Clock Simulation */
        .ritual-clock-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: white;
            padding: 1rem 2rem;
            border-radius: 2rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            font-weight: 950;
            font-size: 1.2rem;
            color: #2E7D32;
            z-index: 100;
            border: 1px solid #E8F5E9;
        }
    </style>

    <div class="ritual-clock-float hidden lg:block" id="ritual-time">--:--:--</div>


    <script>
        const transLang = @json($lang);
    </script>
    <script>
        // Update Clock 
        setInterval(() => {
            const time = new Date().toLocaleTimeString('en-US', { hour12: false });
            document.getElementById('ritual-time').innerText = time;
        }, 1000);

        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
        }

        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profile-avatar').src = e.target.result;
                    showToast(transLang['ident_update'], "🌿");
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleSave(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> ' + transLang['align_rit'];

            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check"></i> ' + transLang['ident_align'];
                btn.style.background = '#10b981';
                showToast(transLang['rit_pres_update'], "✨");
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.style.background = '#2E7D32';
                    btn.disabled = false;
                }, 2000);
            }, 1500);
        }

        // Nav active state on scroll
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section');
            const navItems = document.querySelectorAll('.nav-jump');

            let current = "";
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navItems.forEach(item => {
                item.classList.remove('bg-[#E8F5E9]', 'text-[#2E7D32]');
                item.classList.add('text-slate-400', 'hover:bg-slate-50');
                if (item.getAttribute('href').includes(current)) {
                    item.classList.add('bg-[#E8F5E9]', 'text-[#2E7D32]');
                    item.classList.remove('text-slate-400', 'hover:bg-slate-50');
                }
            });
        });
    </script>
@endsection