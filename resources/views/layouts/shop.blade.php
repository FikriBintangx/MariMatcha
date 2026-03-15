@php
    $layoutLang = app()->getLocale() == 'id' ? [
        'feed' => 'Beranda',
        'orders' => 'Pesanan',
        'wishlist' => 'Favorit',
        'me' => 'Profil',
        'search_placeholder' => 'Cari matcha premium...',
        'nav_view' => 'Tampilan Navigasi',
        'floating' => 'Bawah (Melayang)',
        'floating_desc' => 'Default, nyaman digunakan',
        'navbar' => 'Atas (Bar Menu)',
        'navbar_desc' => 'Gaya klasik di atas',
        'sidebar' => 'Kiri (Samping)',
        'sidebar_desc' => 'Elegan gaya aplikasi',
        'language' => 'Pilih Bahasa',
        'notifications' => 'Notifikasi',
        'cart' => 'Keranjang Belanja',
        'empty_cart' => 'Keranjang Anda kosong...',
        'subtotal' => 'Total Sementara',
        'checkout' => 'Lanjut ke Pembayaran',
        'chat_title' => 'Bantuan MariMatcha',
        'chat_subtitle' => 'Biasanya membalas cepat',
        'chat_input' => 'Ketik pesan Anda...',
        'chat_welcome' => 'Selamat datang di MariMatcha! Ada yang bisa kami bantu hari ini?'
    ] : [
        'feed' => 'Feed',
        'orders' => 'Orders',
        'wishlist' => 'Wishlist',
        'me' => 'Me',
        'search_placeholder' => 'Search premium matcha...',
        'nav_view' => 'Navigation View',
        'floating' => 'Bottom (Floating)',
        'floating_desc' => 'Default, thumb-friendly',
        'navbar' => 'Top (Navbar)',
        'navbar_desc' => 'Classic, clean on top',
        'sidebar' => 'Left (Sidebar)',
        'sidebar_desc' => 'Elegant app-style',
        'language' => 'Choose Language',
        'notifications' => 'Notifications',
        'cart' => 'Shopping Bag',
        'empty_cart' => 'Your bag is breathing empty...',
        'subtotal' => 'Order Subtotal',
        'checkout' => 'Proceed to Checkout',
        'chat_title' => 'MariMatcha Support',
        'chat_subtitle' => 'Typically replies in seconds',
        'chat_input' => 'Whisper your request...',
        'chat_welcome' => 'Welcome to the Matcha Sanctuary! How can I assist your ritual today?'
    ];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MariMatcha — Premium Japanese Matcha')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- PWA & Mobile Optimization -->
    <meta name="theme-color" content="#8bc34a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #4B7E37;
            --primary-dark: #203517;
            --primary-light: #f1f8e9;
            --bg: #ffffff;
            --card: #ffffff;
            --text: #1e2e2e;
            --muted: #64748b;
            --border: rgba(0, 0, 0, 0.06);
            --transition: cubic-bezier(0.4, 0, 0.2, 1) 0.3s;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --card-radius: 48px;
        }

        body {
            font-family: 'Outfit', 'Inter', sans-serif;
            background-color: #fafbfc;
            color: var(--text);
            cursor: none; 
            overflow-x: hidden;
        }

        /* 1. Custom Cursor */
        #custom-cursor {
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
            mix-blend-mode: multiply;
            opacity: 0.8;
        }

        /* 15. Premium Surface (Universal Card) */
        .page-surface {
            background: white;
            border-radius: 48px;
            padding: 48px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }
        #custom-cursor-follower {
            width: 40px;
            height: 40px;
            border: 2px solid var(--primary);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.2s ease, top 0.15s ease, left 0.15s ease, width 0.3s, height 0.3s, border-radius 0.3s;
            opacity: 0.3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 900;
            color: var(--primary-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
            overflow: hidden;
            white-space: nowrap;
        }

        /* 2. Skeleton Loader */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* 3. Confetti Container */
        #confetti-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10000;
        }

        /* 4. Glassmorphism v2 (Updated for Light Theme) */
        .glass-v2 {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(78, 141, 156, 0.1);
        }
        .ritual-surface {
            background: white;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 48px;
            padding: 48px;
            box-shadow: var(--shadow-sm);
        }

        /* 5. Haptic Pop & Micro-interactions */
        .haptic-pop {
            animation: haptic-pop 0.2s ease-out;
        }

        @keyframes haptic-pop {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .btn-bounce {
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .btn-bounce:active {
            transform: scale(0.9) !important;
        }
        .btn-bounce:hover {
            transform: scale(1.05);
        }

        /* 9. Premium Toast Notifications */
        .premium-toast {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background: rgba(26, 46, 26, 0.95);
            backdrop-filter: blur(12px);
            color: white;
            padding: 20px 32px;
            border-radius: 24px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            z-index: 10000;
            border: 1px solid rgba(139, 195, 74, 0.3);
            animation: slideInUpToast 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        @keyframes slideInUpToast {
            from { transform: translateY(100%) scale(0.8); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }

        /* 7. Loyalty Points Badge */
        .loyalty-badge {
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 10px rgba(255, 140, 0, 0.2);
        }

        }

        .search-item:hover {
            background: var(--primary-light);
        }

        /* Search Results Styles */
        #search-results.visible {
            visibility: visible !important;
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .search-item {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }
        .search-item:last-child {
            border-bottom: none;
        }

        /* Cart Drawer Robust Logic */
        #cart-overlay {
            transition: visibility 0.4s;
        }
        #cart-overlay.active {
            visibility: visible !important;
        }
        #cart-overlay.active #cart-close-bg {
            opacity: 1 !important;
        }
        #cart-overlay.active #cart-drawer {
            transform: translateX(0) !important;
        }
        #cart-drawer {
            transform: translateX(100%);
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }
        /* 8. Notification Drawer Robust Logic */
        #notification-overlay {
            transition: visibility 0.4s;
        }
        #notification-overlay.active {
            visibility: visible !important;
        }
        #notification-overlay.active #notification-close-bg {
            opacity: 1 !important;
        }
        #notification-overlay.active #notification-drawer {
            transform: translateX(0) !important;
        }
        #notification-drawer {
            transform: translateX(100%);
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        /* Premium Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f8e9;
        }
        ::-webkit-scrollbar-thumb {
            background: #8bc34a;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #689f38;
        }

        /* Initial Page Animations */
        @keyframes slideInUp {
            from { transform: translate(-50%, 100px); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }
        .navbar-floating {
            animation: slideInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        /* 11. Search Active Effects */
        .search-active #shop-content-blur-zone {
            filter: blur(12px) brightness(0.85);
            pointer-events: none;
            transform: scale(0.98);
        }
        #shop-content-blur-zone {
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .search-active .shop-topbar {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.1) !important;
            max-width: 1200px !important;
        }

        .search-active .brand-logo,
        .search-active .shop-actions {
            opacity: 0;
            pointer-events: none;
            width: 0;
            margin: 0;
            padding: 0;
            visibility: hidden;
        }

        .search-active .shop-search {
            max-width: 100% !important;
            margin: 0 !important;
            flex: 1;
        }

        .shop-topbar, .navbar-floating {
            left: 50% !important;
            transform: translateX(-50%) !important;
            right: auto !important;
        }

        /* 12. Bento Card Flip */
        .bento-card-flip {
            perspective: 1000px;
        }
        .bento-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
        }
        .bento-card-inner.flipped {
            transform: rotateY(180deg);
        }
        .bento-card-front, .bento-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 40px;
        }
        .bento-card-back {
            transform: rotateY(180deg);
            background: var(--primary);
            color: white;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        /* 13. Page Transition shutter */
        #page-shutter.active .shutter-circle {
            width: 300vmax;
            height: 300vmax;
        }

        /* Nav Link Micro-interactions */
        .nav-link i {
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .nav-link:hover i {
            transform: scale(1.2) rotate(-10deg);
        }

        /* 14. Nav Hover Preview Bubbles */
        .nav-item-container {
            position: relative;
        }
        .nav-preview {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translate(-50%, 20px);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 16px 24px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            width: 220px;
            pointer-events: none;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 100;
            border: 1px solid rgba(139, 195, 74, 0.2);
            margin-bottom: 20px;
        }
        .nav-item-container:hover .nav-preview {
            opacity: 1;
            transform: translate(-50%, 0);
        }
        .nav-preview::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 10px;
            border-style: solid;
            border-color: white transparent transparent transparent;
        }
        .nav-preview-title {
            font-size: 10px;
            font-weight: 950;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--primary);
            margin-bottom: 4px;
        }
        .nav-preview-desc {
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
            line-height: 1.4;
        }

        /* --- SHOP LAYOUT SWITCHING LOGIC --- */
        html[data-layout="sidebar"] .navbar-floating {
            bottom: auto !important; top: 50% !important; left: 32px !important; 
            transform: translateY(-50%) !important;
            flex-direction: column !important; padding: 24px 16px !important; 
            border-radius: 40px !important; width: auto !important;
        }
        html[data-layout="sidebar"] .nav-item-container { width: 100%; display: flex; justify-content: center; margin-bottom: 8px; }
        html[data-layout="sidebar"] .nav-link span { display: none !important; }
        html[data-layout="sidebar"] .nav-link { padding: 16px !important; border-radius: 24px !important; }
        html[data-layout="sidebar"] .nav-link i { font-size: 20px !important; margin: 0 !important; display: block; text-align: center; width: 24px; }
        html[data-layout="sidebar"] .nav-preview {
            left: calc(100% + 15px) !important; top: 50% !important; bottom: auto !important; 
            transform: translate(20px, -50%) !important; margin: 0 !important;
        }
        html[data-layout="sidebar"] .nav-preview::after {
            top: 50%; left: -10px; transform: translateY(-50%); border-style: solid;
            border-color: transparent white transparent transparent; border-width: 10px 10px 10px 0;
        }
        html[data-layout="sidebar"] .nav-item-container:hover .nav-preview { transform: translate(0, -50%) !important; opacity: 1 !important;}
        @media (max-width: 1024px) {
            html[data-layout="sidebar"] .navbar-floating { left: 16px !important; }
        }

        html[data-layout="navbar"] .navbar-floating {
            bottom: auto !important; top: 110px !important;
        }
    </style>
    @stack('styles')
    
    <!-- Load Layout Preference early to prevent flash -->
    <script>
        const savedShopLayout = localStorage.getItem('marimatcha-shop-layout') || 'floating';
        if (savedShopLayout !== 'floating') {
            document.documentElement.setAttribute('data-layout', savedShopLayout);
        }
    </script>
</head>

<body class="custom-cursor-active">
    <!-- 13. Page Transition Shutter -->
    <div id="page-shutter" class="fixed inset-0 z-[9999] pointer-events-none flex items-center justify-center">
        <div class="shutter-circle w-0 h-0 bg-matcha-500 rounded-full transition-all duration-700 ease-[cubic-bezier(0.85,0,0.15,1)]"></div>
    </div>

    <!-- Custom Cursor Elements -->
    <div id="custom-cursor"></div>
    <div id="custom-cursor-follower"></div>

    <div id="confetti-container"></div>

    <header class="shop-topbar glass-v2 rounded-[40px] px-8 py-3 flex items-center justify-between fixed top-6 z-[101] w-[94%] max-w-6xl shadow-2xl transition-all duration-500">
        <a href="{{ route('shop.index') }}" class="brand-logo group flex items-center gap-3 transition-all duration-500 overflow-hidden">
            <div class="logo-icon w-10 h-10 bg-matcha-500 rounded-xl flex items-center justify-center text-white group-hover:rotate-12 transition-transform duration-500 shrink-0">
                <i class="fas fa-leaf"></i>
            </div>
            <span class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-matcha-700 to-green-900 hidden sm:block whitespace-nowrap">
                MariMatcha
            </span>
        </a>

        <div class="shop-search w-full max-w-md relative mx-8 hidden md:block transition-all duration-500">
            <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-muted/60"></i>
            <input type="text" id="shop-search-input" 
                class="w-full bg-white/40 border-none rounded-2xl py-3 pl-14 pr-6 focus:ring-0 focus:outline-none transition-all font-medium backdrop-blur-sm shadow-inner"
                placeholder="{{ $layoutLang['search_placeholder'] }}" value="{{ request('search') }}" autocomplete="off">
            <div id="search-results" class="absolute top-full left-0 w-full bg-white/95 backdrop-blur-md rounded-2xl mt-2 border border-slate-100 shadow-2xl invisible opacity-0 transition-all duration-300 z-[60] overflow-hidden translate-y-2">
                <!-- Results will appear here -->
            </div>
        </div>

        <div class="shop-actions flex items-center gap-4 transition-all duration-500 overflow-hidden">
            @auth
                <div class="loyalty-badge hidden lg:flex">
                    <i class="fas fa-star"></i>
                    <span>{{ number_format(auth()->user()->loyalty_points) }}</span>
                </div>
            @endauth
            
            <div class="action-icon w-11 h-11 glass hover:bg-matcha-100 rounded-2xl flex items-center justify-center cursor-pointer transition-colors relative group" id="shop-layout-btn">
                <i class="fas fa-layer-group text-xl text-matcha-700"></i>
                <!-- Layout Options Menu -->
                <div class="absolute top-[52px] right-0 bg-white/95 backdrop-blur-xl shadow-2xl rounded-3xl p-3 w-64 invisible opacity-0 translate-y-4 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 text-sm transition-all duration-300 z-50 border border-white/50" id="layout-settings-menu">
                    <div class="px-3 pb-2 pt-1 font-black text-[10px] tracking-widest text-slate-400 uppercase border-b border-slate-100 mb-2">{{ $layoutLang['nav_view'] }}</div>
                    <div class="p-3 hover:bg-matcha-50 rounded-2xl cursor-pointer text-slate-800 font-bold flex items-center gap-4 transition-colors layout-option-btn" data-val="floating">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-matcha-500"><i class="fas fa-arrows-alt-v"></i></div>
                        <div>
                            <div class="text-[13px]">{{ $layoutLang['floating'] }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $layoutLang['floating_desc'] }}</div>
                        </div>
                    </div>
                    <div class="p-3 hover:bg-matcha-50 rounded-2xl cursor-pointer text-slate-800 font-bold flex items-center gap-4 transition-colors layout-option-btn" data-val="navbar">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-matcha-500"><i class="fas fa-window-maximize"></i></div>
                        <div>
                            <div class="text-[13px]">{{ $layoutLang['navbar'] }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $layoutLang['navbar_desc'] }}</div>
                        </div>
                    </div>
                    <div class="p-3 hover:bg-matcha-50 rounded-2xl cursor-pointer text-slate-800 font-bold flex items-center gap-4 transition-colors layout-option-btn" data-val="sidebar">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-matcha-500"><i class="fas fa-columns"></i></div>
                        <div>
                            <div class="text-[13px]">{{ $layoutLang['sidebar'] }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $layoutLang['sidebar_desc'] }}</div>
                        </div>
                    </div>

                    <div class="px-3 pb-2 pt-1 font-black text-[10px] tracking-widest text-slate-400 uppercase border-b border-slate-100 my-2">{{ $layoutLang['language'] }}</div>
                    <div class="flex gap-2 p-1">
                        <a href="{{ route('shop.set-locale', 'en') }}" class="flex-1 py-3 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-[#2E7D32] text-white shadow-lg' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">English</a>
                        <a href="{{ route('shop.set-locale', 'id') }}" class="flex-1 py-3 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-[#2E7D32] text-white shadow-lg' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">Indonesia</a>
                    </div>
                </div>
            </div>

            <div class="action-icon w-11 h-11 glass hover:bg-matcha-100 rounded-2xl flex items-center justify-center cursor-pointer transition-colors" id="notification-btn">
                <i class="far fa-bell text-xl"></i>
            </div>
            
            <div class="action-icon w-11 h-11 glass hover:bg-matcha-100 rounded-2xl flex items-center justify-center cursor-pointer transition-colors relative" id="open-cart">
                <i class="fas fa-shopping-cart text-xl"></i>
                @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
                <span class="cart-badge absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white {{ $cartCount > 0 ? '' : 'hidden' }}">
                    {{ $cartCount }}
                </span>
            </div>
        </div>
    </header>

    <main id="main-content" class="main-shop min-h-screen pt-32 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="shop-content-blur-zone">
                @if(session('success'))
                    <div class="mb-12 p-6 bg-green-50 border border-green-100 rounded-[32px] flex items-center gap-4 text-green-700">
                        <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-xl shrink-0">✅</div>
                        <div class="font-black text-sm uppercase tracking-widest">{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-12 p-6 bg-red-50 border border-red-100 rounded-[32px] flex items-center gap-4 text-red-700">
                        <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-xl shrink-0">⚠️</div>
                        <div class="font-black text-sm uppercase tracking-widest">{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    <nav class="navbar-floating glass-v2 rounded-full px-4 py-2 flex items-center gap-2 fixed bottom-8 z-50 border-white/50 shadow-2xl transition-all duration-500 w-max">
        <div class="nav-item-container">
            <div class="nav-preview">
                <div class="nav-preview-title">Shop Catalog</div>
                <div class="flex items-center gap-3 mt-2">
                    <div class="w-10 h-10 bg-matcha-100 rounded-lg flex items-center justify-center text-lg">🌿</div>
                    <div class="nav-preview-desc">Explore our latest premium selections.</div>
                </div>
            </div>
            <a href="{{ route('shop.index') }}" class="nav-link px-6 py-3 rounded-full font-bold flex items-center gap-3 transition-all {{ request()->routeIs('shop.index') ? 'bg-matcha-500 text-white shadow-lg' : 'text-muted hover:bg-matcha-50' }}">
                <i class="fas fa-th-large"></i> <span>{{ $layoutLang['feed'] }}</span>
            </a>
        </div>

        <div class="nav-item-container">
            <div class="nav-preview">
                <div class="nav-preview-title">My Orders</div>
                <div class="flex flex-col gap-2 mt-2">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-slate-700">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Order Shipped
                    </div>
                </div>
            </div>
            <a href="{{ route('shop.orders') }}" class="nav-link px-6 py-3 rounded-full font-bold flex items-center gap-3 transition-all {{ request()->routeIs('shop.orders') ? 'bg-matcha-500 text-white shadow-lg' : 'text-muted hover:bg-matcha-50' }}">
                <i class="fas fa-shopping-bag"></i> <span>{{ $layoutLang['orders'] }}</span>
            </a>
        </div>

        <div class="nav-item-container">
            <div class="nav-preview">
                <div class="nav-preview-title">Wishlist</div>
                <div class="flex items-center gap-3 mt-2">
                    <div class="bg-red-50 text-red-500 p-2 rounded-lg"><i class="fas fa-heart"></i></div>
                    <div class="nav-preview-desc">Items saved for later.</div>
                </div>
            </div>
            <a href="{{ route('shop.wishlist') }}" class="nav-link px-6 py-3 rounded-full font-bold flex items-center gap-3 transition-all {{ request()->routeIs('shop.wishlist') ? 'bg-matcha-500 text-white shadow-lg' : 'text-muted hover:bg-matcha-50' }}">
                <i class="fas fa-heart"></i> <span>{{ $layoutLang['wishlist'] }}</span>
            </a>
        </div>

        <div class="nav-item-container">
            <div class="nav-preview">
                <div class="nav-preview-title">My Account</div>
                <div class="flex items-center gap-3 mt-2">
                    @auth
                        @php
                            $pts = auth()->user()->loyalty_points ?? 0;
                            $tier = $pts >= 2000 ? 'Sage' : ($pts >= 1000 ? 'Platinum' : 'Member');
                            $color = $pts >= 2000 ? 'bg-matcha-100 text-matcha-700' : ($pts >= 1000 ? 'bg-yellow-50 text-yellow-600' : 'bg-slate-100 text-slate-600');
                        @endphp
                        <div class="{{ $color }} p-2 rounded-lg font-black text-[10px] uppercase">{{ $tier }}</div>
                        <div class="nav-preview-desc">Ritual Master <br>{{ number_format($pts) }} Pts</div>
                    @else
                        <div class="bg-slate-100 text-slate-400 p-2 rounded-lg font-black text-[10px] uppercase">Guest</div>
                        <div class="nav-preview-desc">Sign in to start <br>your ritual.</div>
                    @endauth
                </div>
            </div>
            <a href="{{ route('shop.profile') }}" class="nav-link px-6 py-3 rounded-full font-bold flex items-center gap-3 transition-all {{ request()->routeIs('shop.profile') ? 'bg-matcha-500 text-white shadow-lg' : 'text-muted hover:bg-matcha-50' }}">
                <i class="fas fa-user-circle"></i> <span>{{ $layoutLang['me'] }}</span>
            </a>
        </div>
    </nav>

    <!-- Notification Drawer Overlay -->
    <div id="notification-overlay" class="fixed inset-0 z-[100] invisible flex justify-end">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity duration-500 opacity-0" id="notification-close-bg"></div>
        <div class="relative w-full max-w-md h-full bg-white shadow-2xl flex flex-col z-[101]" id="notification-drawer">
            <div class="p-8 border-bottom flex items-center justify-between">
                <h2 class="text-2xl font-black text-slate-800">{{ $layoutLang['notifications'] }}</h2>
                <button class="w-10 h-10 rounded-full hover:bg-slate-100 flex items-center justify-center transition-colors" id="close-notification">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-8">
                <div class="flex flex-col gap-6">
                    <!-- Sample Notifications -->
                    <div class="p-5 bg-matcha-50 rounded-2xl border border-matcha-100">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] font-black text-matcha-600 uppercase tracking-widest">Seasonal Bloom</span>
                            <span class="text-[10px] text-slate-400 font-bold">Just Now</span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Spring Harvest is Live!</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">The rare Ceremonial Grade A1 is now available for a limited time.</p>
                    </div>

                    <div class="p-5 bg-white rounded-2xl border border-slate-100">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] font-black text-yellow-500 uppercase tracking-widest">Points Earned</span>
                            <span class="text-[10px] text-slate-400 font-bold">2 hours ago</span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">+500 Loyalty Points</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Thank you for sharing our store with your inner circle.</p>
                    </div>

                    <!-- Quick Reorder Feature -->
                    <div class="mt-8 border-t pt-8">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Recent Purchases</h4>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl group hover:bg-white hover:shadow-lg transition-all border border-transparent hover:border-matcha-100 cursor-pointer">
                                <div class="w-12 h-12 bg-matcha-50 rounded-xl flex items-center justify-center text-xl">🍵</div>
                                <div class="flex-1">
                                    <div class="text-xs font-black text-slate-800">Ceremonial Grade Matcha</div>
                                    <div class="text-[10px] text-slate-400 font-bold">Buy it again</div>
                                </div>
                                <button class="w-8 h-8 rounded-lg bg-matcha-500 text-white flex items-center justify-center text-xs hover:scale-110 active:scale-95 transition-all">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-12 text-center opacity-40">
                    <i class="fas fa-wind text-4xl mb-4 text-matcha-200"></i>
                    <p class="text-xs font-bold italic">Silence is the highest form of awareness.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Drawer Overlay -->
    <div id="cart-overlay" class="fixed inset-0 z-[100] invisible flex justify-end">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity duration-500 opacity-0" id="cart-close-bg"></div>
        <div class="relative w-full max-w-md h-full bg-white shadow-2xl flex flex-col z-[101]" id="cart-drawer">
            <div class="p-8 border-bottom flex items-center justify-between">
                <h2 class="text-2xl font-black text-slate-800">{{ $layoutLang['cart'] }}</h2>
                <button class="w-10 h-10 rounded-full hover:bg-slate-100 flex items-center justify-center transition-colors" id="close-cart">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
                <div class="flex-1 overflow-y-auto p-8" id="cart-items-container">
                    <!-- Cart items will be loaded here via AJAX -->
                    <div class="flex flex-col items-center justify-center h-full text-center opacity-40">
                        <i class="fas fa-shopping-basket text-6xl mb-4"></i>
                        <p class="font-bold">{{ $layoutLang['empty_cart'] }}</p>
                    </div>
                </div>

                <!-- Add-ons Upsell in Drawer -->
                <div class="px-8 py-6 border-t bg-matcha-50/30">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Complete the Experience</h4>
                        <span class="text-[10px] font-bold text-matcha-600">Perfect Match</span>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-1 bg-white border border-slate-100 p-3 rounded-2xl flex items-center gap-3 shadow-sm hover:border-matcha-200 transition-all">
                            <div class="text-xl">🎋</div>
                            <div class="flex-1">
                                <div class="text-[10px] font-black">Bamboo Whisk</div>
                                <div class="text-[10px] font-bold text-matcha-600">@currency(12)</div>
                            </div>
                            <button onclick="handleAddToCart(this, '{{ route('shop.cart.add', 1) }}', 'Bamboo Whisk')" class="w-6 h-6 rounded-lg bg-matcha-500 text-white flex items-center justify-center text-[10px] hover:scale-110 active:scale-95 transition-all shadow-md shadow-matcha-100">+</button>
                        </div>
                        <div class="flex-1 bg-white border border-slate-100 p-3 rounded-2xl flex items-center gap-3 shadow-sm hover:border-matcha-200 transition-all">
                            <div class="text-xl">🥣</div>
                            <div class="flex-1">
                                <div class="text-[10px] font-black">Chawan Bowl</div>
                                <div class="text-[10px] font-bold text-matcha-600">@currency(24)</div>
                            </div>
                            <button onclick="handleAddToCart(this, '{{ route('shop.cart.add', 2) }}', 'Ceramic Bowl')" class="w-6 h-6 rounded-lg bg-matcha-500 text-white flex items-center justify-center text-[10px] hover:scale-110 active:scale-95 transition-all shadow-md shadow-matcha-100">+</button>
                        </div>
                    </div>
                </div>
            
                <div class="p-8 bg-slate-50 border-t">
                    <div class="flex justify-between mb-6">
                        <span class="font-bold text-slate-500">{{ $layoutLang['subtotal'] }}</span>
                        <span class="font-black text-2xl text-matcha-700" id="cart-total-display">@currency(0)</span>
                    </div>
                    <a href="{{ route('shop.cart') }}" class="block w-full py-5 bg-matcha-600 text-white text-center rounded-2xl font-black hover:bg-matcha-700 transition-all shadow-xl shadow-matcha-200">
                        {{ $layoutLang['checkout'] }}
                    </a>
                </div>
        </div>
    </div>

    <!-- Additional UI Components -->
    <div id="haptic-feedback" class="pointer-events-none fixed z-[9999]"></div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        // Shop Layout Switcher Logic
        document.querySelectorAll('.layout-option-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const val = btn.getAttribute('data-val');
                document.documentElement.setAttribute('data-layout', val);
                localStorage.setItem('marimatcha-shop-layout', val);
                
                // Add tiny jump animation for immediate feedback
                const nav = document.querySelector('.navbar-floating');
                if(nav) {
                    nav.style.transform = 'scale(0.95)';
                    setTimeout(() => nav.style.transform = '', 150);
                }
            });
        });

        // Toggle layout menu on click (for mobile/touch)
        const layoutBtn = document.getElementById('shop-layout-btn');
        const layoutMenu = document.getElementById('layout-settings-menu');
        if(layoutBtn && layoutMenu) {
            layoutBtn.addEventListener('click', (e) => {
                // Only toggle if we are not clicking inside the menu items or links
                if (e.target.closest('#layout-settings-menu')) return;
                
                const isVisible = layoutMenu.classList.contains('active-menu');
                if(isVisible) {
                    layoutMenu.classList.remove('active-menu', 'visible', 'opacity-100', 'translate-y-0');
                    layoutMenu.classList.add('invisible', 'opacity-0', 'translate-y-4');
                } else {
                    layoutMenu.classList.remove('invisible', 'opacity-0', 'translate-y-4');
                    layoutMenu.classList.add('active-menu', 'visible', 'opacity-100', 'translate-y-0');
                    triggerHaptic();
                }
            });

            // Close when clicking outside
            document.addEventListener('click', (e) => {
                if (!layoutBtn.contains(e.target)) {
                    layoutMenu.classList.remove('active-menu', 'visible', 'opacity-100', 'translate-y-0');
                    layoutMenu.classList.add('invisible', 'opacity-0', 'translate-y-4');
                }
            });
        }

        // Drawer Logic
        const cartOverlay = document.getElementById('cart-overlay');
        const cartDrawer = document.getElementById('cart-drawer');
        const cartCloseBg = document.getElementById('cart-close-bg');
        const openCartBtn = document.getElementById('open-cart');
        const closeCartBtn = document.getElementById('close-cart');
        const searchInput = document.getElementById('shop-search-input');
        const searchResults = document.getElementById('search-results');

        if(searchInput) {
            let timeout = null;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(timeout);
                const q = e.target.value.trim();
                
                if (q.length < 2) {
                    searchResults.classList.remove('visible');
                    return;
                }

                timeout = setTimeout(async () => {
                    try {
                        const res = await fetch(`{{ route('shop.search.suggestions') }}?q=${q}`);
                        const data = await res.json();
                        
                        if (data.length > 0) {
                            let html = '';
                            data.forEach(item => {
                                html += `
                                    <div class="search-item" onclick="window.location.href='${item.url}'">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-slate-100">
                                            <img src="${item.image}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-sm text-slate-800">${item.name}</div>
                                            <div class="text-[10px] text-matcha-600 font-bold uppercase tracking-widest flex items-center gap-1">
                                                <i class="fas fa-leaf"></i> Product Insight
                                            </div>
                                        </div>
                                        <i class="fas fa-arrow-right text-[10px] text-slate-300"></i>
                                    </div>
                                `;
                            });
                            searchResults.innerHTML = html;
                            searchResults.classList.add('visible');
                        } else {
                            searchResults.innerHTML = '<div class="p-4 text-xs font-bold text-slate-400 text-center">No ritual found for your search.</div>';
                            searchResults.classList.add('visible');
                        }
                    } catch (err) {
                        console.error('Search failed');
                    }
                }, 300);
            });

            // Hide suggestions on click outside
            document.addEventListener('click', (e) => {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.remove('visible');
                }
            });

            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    window.location.href = `{{ route('shop.index') }}?search=${e.target.value}`;
                }
            });

            // Focus behavior
            searchInput.addEventListener('focus', () => {
                document.body.classList.add('search-active');
                if (searchInput.value.trim().length >= 2 && searchResults.innerHTML !== '') {
                    searchResults.classList.add('visible');
                }
            });

            searchInput.addEventListener('blur', () => {
                setTimeout(() => {
                    document.body.classList.remove('search-active');
                }, 200);
            });
        }

        function openCart() {
            const overlay = document.getElementById('cart-overlay');
            if (overlay) {
                overlay.classList.add('active');
                overlay.classList.remove('invisible');
                document.body.style.overflow = 'hidden';
                updateCartDrawer();
            }
        }

        function closeCart() {
            const overlay = document.getElementById('cart-overlay');
            if (overlay) {
                overlay.classList.remove('active');
                setTimeout(() => {
                    overlay.classList.add('invisible');
                }, 400);
                document.body.style.overflow = '';
            }
        }

        const notificationOverlay = document.getElementById('notification-overlay');
        const notificationBtn = document.getElementById('notification-btn');
        const closeNotificationBtn = document.getElementById('close-notification');
        const notificationCloseBg = document.getElementById('notification-close-bg');

        function openNotification() {
            if (notificationOverlay) {
                notificationOverlay.classList.add('active');
                notificationOverlay.classList.remove('invisible');
                document.body.style.overflow = 'hidden';
                triggerHaptic();
            }
        }

        function closeNotification() {
            if (notificationOverlay) {
                notificationOverlay.classList.remove('active');
                setTimeout(() => {
                    notificationOverlay.classList.add('invisible');
                }, 400);
                document.body.style.overflow = '';
            }
        }

        if(notificationBtn) notificationBtn.addEventListener('click', openNotification);
        if(closeNotificationBtn) closeNotificationBtn.addEventListener('click', closeNotification);
        if(notificationCloseBg) notificationCloseBg.addEventListener('click', closeNotification);

        if(openCartBtn) openCartBtn.addEventListener('click', openCart);
        if(closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
        if(cartCloseBg) cartCloseBg.addEventListener('click', closeCart);

        async function updateCartDrawer() {
            const container = document.getElementById('cart-items-container');
            const totalDisplay = document.getElementById('cart-total-display');
            
            // For now, let's mockup the content or redirect to full cart if complex
            // But better to fetch JSON
            try {
                const res = await fetch('{{ route("shop.cart") }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                
                if (Object.keys(data.cart).length === 0) {
                    container.innerHTML = `<div class="flex flex-col items-center justify-center h-full text-center opacity-40">
                        <i class="fas fa-shopping-basket text-6xl mb-4"></i>
                        <p class="font-bold">Your bag is breathing empty...</p>
                    </div>`;
                } else {
                    let html = '<div class="flex flex-col gap-6">';
                    for (const id in data.cart) {
                        const item = data.cart[id];
                        html += `
                            <div class="flex gap-4 items-center">
                                <div class="w-16 h-16 bg-matcha-50 rounded-xl overflow-hidden flex-shrink-0">
                                    <img src="${item.image ? '/storage/' + item.image : '/placeholder.jpg'}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-sm line-clamp-1">${item.name}</h4>
                                    <p class="text-xs text-slate-500">${item.quantity} x ${item.formatted_price}</p>
                                </div>
                            </div>
                        `;
                    }
                    html += '</div>';
                    container.innerHTML = html;
                    totalDisplay.innerText = data.total;
                }
            } catch (e) {
                console.error('Failed to load cart drawer content');
            }
        }

        // Add to Cart AJAX
        document.addEventListener('submit', async (e) => {
            if (e.target.classList.contains('add-to-cart-form')) {
                e.preventDefault();
                const form = e.target;
                const btn = form.querySelector('button');
                const originalHtml = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';
                
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    
                    if (data.success) {
                        const badge = document.querySelector('.cart-badge');
                        badge.innerText = data.cartCount;
                        badge.classList.remove('hidden');
                        showToast(`Successfully added to bag.`, '🍵');
                        triggerHaptic();
                        openCart();
                    }
                } catch (err) {
                    console.error('Add failed');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        });

        // Custom Cursor Logic
        const cursor = document.getElementById('custom-cursor');
        const follower = document.getElementById('custom-cursor-follower');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            follower.style.left = (e.clientX - 10) + 'px';
            follower.style.top = (e.clientY - 10) + 'px';
        });

        document.addEventListener('mousedown', () => {
            cursor.style.transform = 'scale(0.8)';
            follower.style.transform = 'scale(1.2)';
            triggerHaptic();
        });

        document.addEventListener('mouseup', () => {
            cursor.style.transform = 'scale(1)';
            follower.style.transform = 'scale(1)';
        });

        window.updateCursor = function(text) {
            const follower = document.getElementById('custom-cursor-follower');
            if (text) {
                follower.innerText = text;
                follower.style.width = '100px';
                follower.style.height = '100px';
                follower.style.borderRadius = '24px';
                follower.style.opacity = '1';
                follower.style.background = 'rgba(255,255,255,0.8)';
                follower.style.backdropFilter = 'blur(4px)';
            } else {
                follower.innerText = '';
                follower.style.width = '40px';
                follower.style.height = '40px';
                follower.style.border = '2px solid var(--primary)';
                follower.style.borderRadius = '50%';
                follower.style.opacity = '0.3';
                follower.style.background = 'transparent';
                follower.style.backdropFilter = 'none';
            }
        }

        async function handleToggleWishlist(id, btn) {
            btn.disabled = true;
            const icon = btn.querySelector('i');
            const originalClass = icon.className;
            icon.className = 'fas fa-circle-notch fa-spin';

            try {
                const res = await fetch(`/wishlist/toggle/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                
                if (data.status === 'added') {
                    icon.className = 'fas fa-heart text-red-500';
                    btn.classList.add('text-red-500');
                    showToast('Saved to your Sacred Collection.', '❤️');
                } else {
                    icon.className = 'far fa-heart';
                    btn.classList.remove('text-red-500');
                    showToast('Removed from your collection.', '🌬️');
                    
                    // Specific to Wishlist page
                    const itemWrapper = document.querySelector(`.wishlist-item-wrapper[data-id="${id}"]`);
                    if (itemWrapper) {
                        itemWrapper.style.opacity = '0';
                        itemWrapper.style.transform = 'scale(0.9)';
                        setTimeout(() => itemWrapper.remove(), 300);
                    }
                }
                triggerHaptic();
            } catch (err) {
                icon.className = originalClass;
                console.error('Wishlist toggle failed');
            } finally {
                btn.disabled = false;
            }
        }

        async function handleAddToCart(btn, url, name) {
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';
            
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest' 
                    }
                });
                const data = await res.json();
                
                if (data.success) {
                    const badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.innerText = data.cartCount;
                        badge.classList.remove('hidden');
                    }
                    showToast(`Successfully added ${name}.`, '🍵');
                    triggerHaptic();
                    openCart();
                    // If on cart page, reload or update UI
                    if (window.location.pathname === '/shop/cart') {
                        setTimeout(() => window.location.reload(), 500);
                    }
                }
            } catch (err) {
                console.error('Add failed');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        }

        async function handleAddToCartFromDetail(btn, url, name) {
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';
            
            const qty = document.getElementById('qty')?.value || 1;
            
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    body: JSON.stringify({ quantity: qty }),
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest' 
                    }
                });
                const data = await res.json();
                
                if (data.success) {
                    const badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.innerText = data.cartCount;
                        badge.classList.remove('hidden');
                    }
                    triggerHaptic();
                    openCart();
                }
            } catch (err) {
                console.error('Add failed');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        }

        function showToast(message, icon = '🍵') {
            const toast = document.createElement('div');
            toast.className = 'premium-toast';
            toast.innerHTML = `
                <span style="font-size:24px;">${icon}</span>
                <div>
                    <div style="font-size:10px; opacity:0.6; text-transform:uppercase; letter-spacing:1px; margin-bottom:2px;">Store Alert</div>
                    <div style="font-size:14px;">${message}</div>
                </div>
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.transform = 'translateY(120%) scale(0.8)';
                toast.style.opacity = '0';
                toast.style.transition = 'all 0.6s ease';
                setTimeout(() => toast.remove(), 600);
            }, 3000);
        }

        // Page Shutter Logic
        window.addEventListener('load', () => {
            const shutter = document.getElementById('page-shutter');
            if(shutter) {
                // Initial opening
                shutter.style.opacity = '1';
                setTimeout(() => {
                    shutter.querySelector('.shutter-circle').style.width = '0';
                    shutter.querySelector('.shutter-circle').style.height = '0';
                }, 100);
            }
        });

        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('#') && !link.target && !e.ctrlKey && !e.shiftKey && !e.metaKey && !e.altKey) {
                    // Internal link
                    e.preventDefault();
                    const shutter = document.getElementById('page-shutter');
                    shutter.classList.add('active');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 600);
                }
            });
        });

        function triggerHaptic() {
            const haptic = document.getElementById('haptic-feedback');
            if (haptic) {
                haptic.classList.add('haptic-pop');
                setTimeout(() => haptic.classList.remove('haptic-pop'), 200);
            }
        }
    </script>
    <!-- 🟢 LiveChat Premium Widget -->
    <div id="live-chat-bubble" class="fixed bottom-8 left-8 z-[1000] cursor-pointer group" onclick="toggleLiveChat()">
        <div class="relative w-16 h-16 bg-matcha-500 rounded-2xl flex items-center justify-center shadow-2xl group-hover:scale-110 group-active:scale-95 transition-all duration-300">
            <i class="fas fa-comment-dots text-white text-2xl"></i>
            <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
        </div>
        <div class="absolute bottom-full left-0 mb-4 w-48 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all pointer-events-none">
            <div class="bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-xl text-center">
                Chat with a Soshi
            </div>
        </div>
    </div>

    <div id="live-chat-panel" class="fixed bottom-28 left-8 w-[380px] h-[500px] bg-white rounded-[32px] shadow-[0_20px_60px_rgba(0,0,0,0.15)] z-[1000] border border-slate-100 flex flex-col overflow-hidden pointer-events-none opacity-0 translate-y-10 scale-90 transition-all duration-500">
        <div class="bg-matcha-500 p-6 text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-lg">🍵</div>
                <div>
                    <h4 class="font-black text-sm uppercase tracking-widest">{{ $layoutLang['chat_title'] }}</h4>
                    <p class="text-[10px] opacity-80 font-bold">{{ $layoutLang['chat_subtitle'] }}</p>
                </div>
                <button onclick="toggleLiveChat()" class="ml-auto w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="flex-1 p-6 overflow-y-auto bg-slate-50 space-y-4" id="chat-messages">
            <div class="flex gap-2">
                <div class="w-8 h-8 rounded-full bg-matcha-100 flex items-center justify-center text-xs">🌿</div>
                <div class="bg-white p-3 rounded-2xl rounded-tl-none text-xs font-bold text-slate-700 shadow-sm max-w-[80%]">
                    {{ $layoutLang['chat_welcome'] }}
                </div>
            </div>
        </div>
        <div class="p-4 bg-white border-t border-slate-100">
            <form onsubmit="sendChatMessage(event)" class="flex gap-2 bg-slate-50 border border-slate-100 p-2 rounded-2xl focus-within:border-matcha-400 transition-all">
                <input type="text" id="chat-input" placeholder="{{ $layoutLang['chat_input'] }}" class="flex-1 bg-transparent border-none px-2 text-xs font-bold focus:outline-none focus:ring-0">
                <button type="submit" class="w-8 h-8 rounded-xl bg-matcha-500 text-white flex items-center justify-center hover:bg-matcha-600 transition-all">
                    <i class="fas fa-paper-plane fa-xs"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Modern Search Logic 
        const searchInput = document.getElementById('shop-search-input');
        
        // Focus state polish
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('scale-105', 'shadow-2xl');
            searchInput.parentElement.style.maxWidth = '600px';
        });

        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('scale-105', 'shadow-2xl');
            searchInput.parentElement.style.maxWidth = '448px'; // md:max-w-md
        });

        // Keyboard Shortcut ( / )
        window.addEventListener('keydown', (e) => {
            if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                e.preventDefault();
                searchInput.focus();
            }
        });

        function toggleLiveChat() {
            const panel = document.getElementById('live-chat-panel');
            const isOpen = panel.classList.contains('opacity-100');
            if(isOpen) {
                panel.classList.remove('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                panel.classList.add('opacity-0', 'translate-y-10', 'scale-90', 'pointer-events-none');
            } else {
                panel.classList.remove('opacity-0', 'translate-y-10', 'scale-90', 'pointer-events-none');
                panel.classList.add('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                triggerHaptic();
            }
        }

        function sendChatMessage(e) {
            e.preventDefault();
            const input = document.getElementById('chat-input');
            const msg = input.value.trim();
            if(!msg) return;

            const container = document.getElementById('chat-messages');
            
            // User Message
            const userHtml = `<div class="flex gap-2 justify-end">
                <div class="bg-[#2E7D32] text-white p-3 rounded-2xl rounded-tr-none text-xs font-bold shadow-sm max-w-[80%] uppercase tracking-widest">
                    ${msg}
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', userHtml);
            input.value = '';
            container.scrollTop = container.scrollHeight;

            // Bot Reply (Simulated)
            setTimeout(() => {
                let reply = "Processing your celestial request...";
                const query = msg.toLowerCase();
                
                if (query.includes('halo') || query.includes('helo') || query.includes('hi')) {
                    reply = "Greetings, Ritual Master! How can I guide your matcha journey today? 🌿";
                } else if (query.includes('bisa apa') || query.includes('help') || query.includes('fitur')) {
                    reply = "I can help you track orders, explain our ceremonial grades, or suggest the perfect whisking temperature! Just ask. ✨";
                } else if (query.includes('order') || query.includes('pesan')) {
                    reply = "Your latest order is currently being blessed by our artisans and will be shipped shortly! Check 'Orders' for details.";
                } else if (query.includes('promo') || query.includes('diskon')) {
                    reply = "We have a Flash Sale happening right now on our homepage! Don't miss the 25% discount. ⚡";
                } else if (query.includes('poin') || query.includes('point')) {
                    reply = "You can view your Ritual Points in your Profile sanctuary. Keep brewing to level up to Sage Master! 👑";
                }

                const botHtml = `<div class="flex gap-2">
                    <div class="w-8 h-8 rounded-full bg-matcha-100 flex items-center justify-center text-xs shadow-sm">🌿</div>
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none text-xs font-bold text-slate-700 shadow-sm max-w-[80%]">
                        ${reply}
                    </div>
                </div>`;
                container.insertAdjacentHTML('beforeend', botHtml);
                container.scrollTop = container.scrollHeight;
                triggerHaptic();
            }, 800);
        }

        function triggerHaptic() {
            const haptic = document.getElementById('haptic-feedback');
            if (haptic) {
                haptic.classList.add('haptic-pop');
                setTimeout(() => haptic.classList.remove('haptic-pop'), 200);
            }
        }
    </script>
    @stack('scripts')
</body>
</html>