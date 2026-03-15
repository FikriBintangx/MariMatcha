
@php
    $lang = app()->getLocale() == 'id' ? [
        'welcome' => 'Selamat Datang',
        'sub_welcome' => 'Rasakan pengalaman teh Jepang terbaik melalui pilihan premium kami.',
        'kyoto_fields' => 'Ladang Kyoto',
        'kyoto_weather' => '18°C · Berawan Sebagian',
        'new_collection' => 'Koleksi Baru',
        'ceremonial_grade' => 'Ceremonial Grade <br>Kelas Edukasi',
        'view_detail' => 'Lihat Detail',
        'watch_trailer' => 'Tonton Cuplikan',
        'your_points' => 'Poin Anda',
        'points_available' => 'Poin Tersedia',
        'master_rank' => 'Peringkat Master',
        'pts_needed' => 'Anda butuh ',
        'pts_suffix' => ' poin lagi untuk Peringkat Sage Master.',
        'redeem_reward' => 'Tarik Hadiah',
        'active_orders' => 'Pesanan Aktif',
        'track_delivery' => 'Lacak pengiriman kurir',
        'order_no' => 'Pesanan',
        'shop_catalog' => 'Katalog Toko',
        'all_ritual' => 'Semua Produk',
        'latest' => 'Terbaru',
        'seasonal' => 'Musiman',
        'accessories' => 'Aksesoris',
        'top_picks' => 'Pilihan Utama',
        'scrolling_news' => '🍃 Flash Sale: DISKON 20% untuk Panen A1 Ceremonial Grade — Gunakan kode: SPRING24 • GRATIS Ongkir untuk pesanan di atas Rp 500.000 • Lo-fi Matcha Beats baru ditambahkan ke Pemutar Hiburan • Cuaca Kyoto: 18°C Sempurna untuk Menyeduh 🍵',
        'add_to_cart' => 'Tambah ke Keranjang',
        'fast_buy' => 'Beli Cepat',
        'no_ritual' => 'Belum ada produk ritual di kategori ini.',
        'ritual_insights' => 'Wawasan Ritual',
        'secular' => 'Sekular',
        'brewing_time' => 'Waktu Seduh',
        'temp' => 'Suhu',
        'mins' => 'menit',
        'intensity' => 'Intensitas',
        'view_ritual' => 'Lihat Ritual'
    ] : [
        'welcome' => 'Welcome Back',
        'sub_welcome' => 'Experience the finest Japanese tea through our premium selections.',
        'kyoto_fields' => 'Kyoto Fields',
        'kyoto_weather' => '18°C · Partly Cloudy',
        'new_collection' => 'New Collection',
        'ceremonial_grade' => 'Ceremonial Grade <br>Education Class',
        'view_detail' => 'View Details',
        'watch_trailer' => 'Watch Trailer',
        'your_points' => 'Your Points',
        'points_available' => 'Points Available',
        'master_rank' => 'Master Ranking',
        'pts_needed' => 'You need ',
        'pts_suffix' => ' more points for Sage Master Rank.',
        'redeem_reward' => 'Redeem Rewards',
        'active_orders' => 'Active Orders',
        'track_delivery' => 'Track your delivery',
        'order_no' => 'Order',
        'shop_catalog' => 'Shop Catalog',
        'all_ritual' => 'All Rituals',
        'latest' => 'Latest',
        'seasonal' => 'Seasonal',
        'accessories' => 'Accessories',
        'top_picks' => 'Top Picks',
        'scrolling_news' => '🍃 Flash Sale: 20% OFF A1 Harvest Ceremonial Grade — Use code: SPRING24 • FREE Shipping on orders over Rp 500,000 • New Lo-fi Matcha Beats added to entertainment player • Kyoto Weather: 18°C Perfect for Brewing 🍵',
        'add_to_cart' => 'Add to Bag',
        'fast_buy' => 'Fast Buy',
        'no_ritual' => 'No rituals found in this category.',
        'ritual_insights' => 'Ritual Insights',
        'secular' => 'Secular',
        'brewing_time' => 'Brew Time',
        'temp' => 'Temp',
        'mins' => 'mins',
        'intensity' => 'Intensity',
        'view_ritual' => 'View Ritual'
    ];
@endphp

@extends('layouts.shop')

@section('title', 'MariMatcha — Premium Japanese Matcha')

@section('content')
<!-- 1. Scrolling Announcement Bar -->
<div class="bg-matcha-900 text-white py-2 overflow-hidden whitespace-nowrap relative z-[102] hidden sm:block">
    <div class="inline-block animate-marquee px-4 font-black text-[10px] uppercase tracking-widest">
        {{ $lang['scrolling_news'] }}
    </div>
</div>

<!-- Scroll Progress Bar -->
<div class="fixed top-0 left-0 w-full h-1 z-[100] pointer-events-none">
    <div id="scroll-progress" class="h-full bg-matcha-500 transition-all duration-100 ease-out" style="width: 0%"></div>
</div>

<div class="px-4 py-8 max-w-7xl mx-auto animation-fade-in">
    <!-- 1. Hero / Welcome Section with Typewriter Effect -->
    <div class="mb-16 flex flex-col md:flex-row justify-between items-end gap-8">
        <div class="flex-1">
            <h1 class="text-6xl font-black tracking-tight text-slate-800 leading-none mb-4">
                {{ $lang['welcome'] }}, <br>
                <span class="text-matcha-500 typewriter inline-block">{{ auth()->user()->name ?? 'Pecinta Matcha' }}!</span>
            </h1>
            <p class="text-xl text-slate-500 font-medium max-w-2xl leading-relaxed">
                {{ $lang['sub_welcome'] }}
            </p>
        </div>
        <div class="hidden lg:flex gap-4">
            <!-- 2. Weather & Vibe Widget -->
            <div class="glass-v2 p-4 rounded-3xl flex items-center gap-4 border border-matcha-100 group cursor-help transition-all hover:bg-white" title="Cuaca saat ini di perkebunan Kyoto kami.">
                <div class="w-12 h-12 bg-matcha-50 rounded-2xl flex items-center justify-center text-matcha-600 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-cloud-sun text-xl"></i>
                </div>
                <div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $lang['kyoto_fields'] }}</div>
                    <div class="text-sm font-bold text-slate-800">{{ $lang['kyoto_weather'] }}</div>
                </div>
            </div>

        </div>
    </div>

    <!-- 2. Bento Grid Features Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-20 auto-rows-[240px]">
        <!-- Featured Promo (Large Card) -->
        <div class="md:col-span-2 md:row-span-2 relative group overflow-hidden rounded-[48px] bg-slate-900 flex flex-col justify-end p-12 transition-all duration-700 hover:scale-[1.01] hover:shadow-2xl">
            <img src="https://images.unsplash.com/photo-1515822338988-151ec1a93481?auto=format&fit=crop&w=1200" 
                class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-[2000ms]">
            <div class="relative z-10">
                <span class="inline-block bg-matcha-500 text-white px-4 py-2 rounded-full text-xs font-black uppercase tracking-[0.2em] mb-6 shadow-xl">{{ $lang['new_collection'] }}</span>
                <h2 class="text-5xl font-black text-white leading-none mb-6">{!! $lang['ceremonial_grade'] !!}</h2>
                <div class="flex gap-4">
                    <a href="#" class="px-8 py-4 bg-white text-slate-900 rounded-2xl font-black text-sm hover:bg-matcha-500 hover:text-white transition-all shadow-xl">{{ $lang['view_detail'] }}</a>
                    <button class="px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-2xl font-black text-sm hover:bg-white/20 transition-all">{{ $lang['watch_trailer'] }}</button>
                </div>
            </div>
        </div>

        <!-- Loyalty Points Card (Interactive Flip) -->
        <div class="md:col-span-1 md:row-span-1 bento-card-flip group cursor-pointer" onclick="this.querySelector('.bento-card-inner').classList.toggle('flipped')">
            <div class="bento-card-inner h-full w-full">
                <!-- Front -->
                <div class="bento-card-front glass-v2 p-8 flex flex-col justify-between border-2 border-matcha-100 h-full w-full">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-2xl bg-yellow-400 flex items-center justify-center text-white text-xl shadow-lg shadow-yellow-200">
                            <i class="fas fa-crown"></i>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $lang['your_points'] }}</span>
                    </div>
                    <div>
                        <div class="text-4xl font-black text-slate-800">{{ number_format(auth()->user()->loyalty_points ?? 0) }}</div>
                        <p class="text-xs font-bold text-slate-500 mt-1">{{ $lang['points_available'] }}</p>
                    </div>
                </div>
                <!-- Back -->
                <div class="bento-card-back glass-v2 p-8 h-full w-full">
                    <h4 class="font-black text-lg mb-2">{{ $lang['master_rank'] }}</h4>
                    <p class="text-[10px] font-bold opacity-80 mb-4">{{ $lang['pts_needed'] }}{{ 5000 - (auth()->user()->loyalty_points ?? 0) }}{{ $lang['pts_suffix'] }}</p>
                    <button class="w-full py-2 bg-white text-matcha-600 rounded-xl text-[10px] font-black uppercase tracking-widest">{{ $lang['redeem_reward'] }}</button>
                </div>
            </div>
        </div>

        <!-- Current Status Card -->
        <div class="md:col-span-1 md:row-span-1 bg-matcha-500 text-white rounded-[40px] p-8 flex flex-col justify-between shadow-xl shadow-matcha-200 group relative overflow-hidden">
            <i class="fas fa-truck absolute -right-4 -bottom-4 text-8xl text-white/10 rotate-12 group-hover:rotate-0 transition-transform duration-500"></i>
            <div>
                @if($lastOrder)
                    <h4 class="font-black text-lg mb-1 leading-tight">{{ $lang['order_no'] }} #{{ $lastOrder->order_number }}</h4>
                    <p class="text-white/70 text-xs font-bold uppercase tracking-widest">{{ $lastOrder->status }}</p>
                @else
                    <h4 class="font-black text-lg mb-1 leading-tight">Keranjang Anda</h4>
                    <p class="text-white/70 text-xs font-bold">{{ $lang['track_delivery'] }}</p>
                @endif
            </div>
            <a href="{{ route('shop.orders') }}" class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white/30 transition-colors">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Referral Card -->
        <div class="md:col-span-2 md:row-span-1 bg-slate-50 border border-slate-100 rounded-[40px] p-8 flex items-center gap-8 group hover:bg-white transition-all duration-500 hover:shadow-xl hover:border-matcha-200">
            <div class="w-24 h-24 rounded-[32px] overflow-hidden flex-shrink-0 animate-pulse-slow">
                <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=400" class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h4 class="font-black text-xl text-slate-800 mb-2">Ajak Teman Anda</h4>
                <p class="text-slate-500 text-sm font-medium mb-4">Bagikan toko kami dengan 3 kolega & dapatkan set kado premium.</p>
                <div class="flex gap-2">
                     @php $refCode = 'MM-' . strtoupper(substr(auth()->user()->name ?? 'Lover', 0, 4)) . '-' . date('Y'); @endphp
                     <input type="text" id="referral-code" readonly value="{{ $refCode }}" class="bg-white border rounded-xl px-4 py-2 text-xs font-black text-slate-400 w-32 focus:outline-none">
                     <button onclick="handleInvite(this, '{{ $refCode }}')" class="bg-matcha-500 text-white text-xs font-black px-6 py-2 rounded-xl hover:bg-matcha-600 transition-colors haptic-pop">Salin Kode</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 🛍️ Personalized Discovery Strip (Recently Viewed & Continue Shopping) -->
    <div class="mb-12 flex flex-col md:flex-row gap-6 items-center bg-slate-50/50 p-6 rounded-[32px] border border-slate-100 overflow-hidden">
        <div class="flex items-center gap-3 pr-6 border-r border-slate-200">
            <div class="w-10 h-10 bg-matcha-500 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fas fa-play"></i></div>
            <div>
                <div class="text-[10px] font-black uppercase text-slate-400">Lanjutkan Belanja</div>
                <div class="text-xs font-bold text-slate-800">Set Perlengkapan Bambu</div>
            </div>
        </div>
        <div class="flex-1 flex gap-4 overflow-x-auto no-scrollbar scroll-smooth">
            <span class="text-[10px] font-black uppercase text-slate-400 self-center mr-2">Baru saja dilihat:</span>
            @foreach($products->take(4) as $rp)
                <a href="{{ route('shop.show', $rp) }}" class="flex items-center gap-3 bg-white px-3 py-2 rounded-xl border border-slate-100 hover:border-matcha-300 transition-all min-w-[180px]">
                    <div class="w-8 h-8 rounded-lg bg-matcha-50 overflow-hidden">
                        <img src="{{ $rp->image_url }}" class="w-full h-full object-cover">
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 truncate">{{ $rp->name }}</span>
                </a>
            @endforeach
        </div>
        <div class="pl-6 border-l border-slate-200 hidden md:block">
             <div class="flex items-center gap-2 text-matcha-600 font-black text-[10px] uppercase tracking-widest whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-matcha-500 animate-pulse"></span>
                REKOMENDASI AI UNTUK ANDA
             </div>
        </div>
    </div>

    <!-- 🏷️ Categories Strip -->
    <div class="flex flex-wrap gap-4 mb-16 overflow-x-auto no-scrollbar pb-2">
        @foreach($categories as $category)
            <div class="relative group cursor-pointer">
                <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="block px-8 py-4 {{ request('category') == $category->id ? 'bg-matcha-500 text-white shadow-lg' : 'bg-white text-slate-600 border border-matcha-100 hover:bg-matcha-500 hover:text-white' }} rounded-2xl transition-all duration-300 whitespace-nowrap group-active:scale-95 font-black text-sm">
                    {{ $category->name }}
                    <span class="ml-2 opacity-50 text-[10px]">{{ $category->products_count }}</span>
                </a>
            </div>
        @endforeach
    </div>

    <!-- ⚡ Flash Sale & Promo Today -->
    <div class="mb-16">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">FLASH SALE <span class="text-red-500 ml-2" id="flash-sale-timer">ENDS 02:45:00</span></h3>
                <p class="text-slate-500 font-bold italic">Hand-picked daily rituals at botanical prices.</p>
            </div>
            <a href="#" class="text-matcha-600 font-black text-xs uppercase tracking-widest hover:translate-x-2 transition-transform">See All Flash Deals <i class="fas fa-arrow-right ml-2"></i></a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($flashSales as $fs)
                <div class="relative group">
                    <x-product-card :product="$fs" />
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-[10px] font-black shadow-xl">-25% OFF</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ⚡ Dynamic Product Grids (Trending & New Arrivals) -->
    <div class="mb-24 grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- New Arrivals -->
        <div class="space-y-8">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">New Arrivals</h3>
                <a href="#" class="text-[10px] font-black uppercase text-slate-400 hover:text-matcha-600 transition-colors">See Fresh Harvests</a>
            </div>
            <div class="grid grid-cols-2 gap-6">
                @foreach($newArrivals->take(4) as $na)
                    <div class="relative group">
                        <x-product-card :product="$na" />
                        <span class="absolute top-4 left-4 bg-matcha-500 text-white text-[8px] font-black px-2 py-1 rounded-md shadow-lg">NEW</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Trending -->
        <div class="space-y-8">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">Trending Now</h3>
                <a href="#" class="text-[10px] font-black uppercase text-slate-400 hover:text-matcha-600 transition-colors">See Popular Rituals</a>
            </div>
            <div class="grid grid-cols-2 gap-6">
                @foreach($trending->take(4) as $tp)
                    <div class="relative group">
                        <x-product-card :product="$tp" />
                        <span class="absolute top-4 left-4 bg-yellow-400 text-slate-900 text-[8px] font-black px-2 py-1 rounded-md shadow-lg"><i class="fas fa-fire mr-1 text-[7px]"></i>TRENDING</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 🌟 Community Sanctuary (Reviews & Activity) -->
    <div class="mb-24 bg-white rounded-[56px] border border-slate-100 p-12 shadow-[0_20px_80px_rgba(0,0,0,0.03)]">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Activity Feed -->
            <div class="space-y-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white"><i class="fas fa-rss"></i></div>
                    <h4 class="text-xl font-black text-slate-800">Ritual Pulse</h4>
                </div>
                <div class="space-y-6">
                    @foreach($activityFeed as $activity)
                        <div class="flex gap-4 p-4 rounded-[24px] hover:bg-slate-50 transition-all group cursor-pointer border border-transparent hover:border-slate-100">
                             <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 relative">
                                <img src="https://i.pravatar.cc/150?u={{ $activity->user_id }}" class="w-full h-full object-cover">
                                <span class="absolute top-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                             </div>
                             <div class="flex-1">
                                <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">{{ $activity->created_at->diffForHumans() }}</div>
                                <p class="text-xs font-bold text-slate-700 leading-relaxed">
                                    <span class="text-slate-900 font-black">{{ $activity->user->name ?? 'A Ritualist' }}</span> 
                                    reviewed <span class="text-matcha-600">"{{ $activity->product->name }}"</span>
                                </p>
                             </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Featured Video/Shorts -->
            <div class="lg:col-span-2 space-y-8">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center text-white"><i class="fas fa-play"></i></div>
                        <h4 class="text-xl font-black text-slate-800">Short Content & Brewing Guides</h4>
                    </div>
                    <a href="#" class="text-[10px] font-black uppercase text-slate-400">View All Shorts</a>
                </div>
                <div class="flex gap-6 overflow-x-auto no-scrollbar scroll-smooth">
                    <!-- Brew Shorts Mock -->
                    @for($i=1; $i<=3; $i++)
                        <div class="min-w-[280px] h-[400px] rounded-[40px] bg-slate-900 overflow-hidden relative group cursor-pointer">
                            <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-[5s]">
                            <div class="absolute inset-x-0 bottom-0 p-8 bg-gradient-to-t from-black/80 to-transparent">
                                <div class="text-xs font-black text-matcha-400 uppercase tracking-widest mb-2">BREWING GUIDE</div>
                                <h5 class="text-white font-black text-lg">Perfect 80°C Whisking #Shorts</h5>
                                <div class="flex items-center gap-3 mt-4 text-[10px] font-black text-white/60">
                                    <i class="fas fa-eye"></i> 12.4K Views
                                    <i class="fas fa-heart ml-2"></i> 2.1K Likes
                                </div>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                                <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-xl scale-90 group-hover:scale-100 transition-transform"><i class="fas fa-play ml-1"></i></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <!-- 🌿 The Botanical Journal (Tips, Seasonal, Rewards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-24">
        <!-- Daily Matcha Tip -->
        <div class="page-surface p-10 bg-[#E8F5E9] border-none flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl mb-8 shadow-sm">💡</div>
                <h4 class="text-xs font-black uppercase text-[#2E7D32] tracking-widest mb-4">Daily Matcha Tip</h4>
                <p class="text-lg font-bold text-slate-800 leading-tight italic">"Sift your matcha powder before whisking to avoid clumps and ensure a smooth, velvety foam."</p>
            </div>
            <a href="#" class="text-[10px] font-black uppercase tracking-widest text-[#2E7D32] mt-10 hover:translate-x-2 transition-transform">Read more tips <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <!-- Seasonal Collection -->
        <div class="page-surface p-10 bg-slate-900 border-none relative overflow-hidden group">
            <i class="fas fa-snowflake absolute -right-6 -bottom-6 text-white/5 text-9xl group-hover:rotate-12 transition-transform"></i>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <div>
                    <h4 class="text-xs font-black uppercase text-matcha-400 tracking-widest mb-4">Seasonal Collection</h4>
                    <h3 class="text-2xl font-black text-white mb-4">WINTER HARVEST</h3>
                    <p class="text-xs font-bold text-white/40 leading-relaxed mb-6">Experience the crisp, earthy undertones of our rarest winter leaves.</p>
                </div>
                <button class="w-full py-4 bg-matcha-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-matcha-400 transition-all">Explore Seasonal</button>
            </div>
        </div>

        <!-- Limited Edition -->
        <div class="page-surface p-10 bg-white border-slate-100 shadow-sm relative overflow-hidden group">
             <div class="absolute top-0 right-0 p-4">
                <span class="bg-red-500 text-white text-[8px] font-black px-2 py-1 rounded-md animate-pulse">LIMITED</span>
             </div>
             <div class="relative z-10">
                <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mb-8"><i class="fas fa-star"></i></div>
                <h4 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Limited Edition</h4>
                <h3 class="text-xl font-black text-slate-800 mb-4">The Golden Whisk Set</h3>
                <p class="text-xs font-bold text-slate-500 leading-relaxed italic mb-8">"Only 50 units remaining in our global sanctuary."</p>
             </div>
             <a href="#" class="inline-block px-8 py-3 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition-all">Secure Yours</a>
        </div>

        <!-- Ward/Points Reminder -->
        <div class="page-surface p-10 bg-gradient-to-br from-[#2E7D32] to-[#66BB6A] border-none shadow-xl shadow-matcha-100 text-white">
             <div class="flex justify-between items-start mb-10">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md">💎</div>
                <div class="text-right">
                    <div class="text-[10px] font-black uppercase tracking-widest opacity-60">Your Balance</div>
                    <div class="text-2xl font-black">{{ number_format(auth()->user()->loyalty_points ?? 0) }} pts</div>
                </div>
             </div>
             <h4 class="text-xs font-black uppercase tracking-widest mb-3">Rewards Reminder</h4>
             <p class="text-[11px] font-bold opacity-80 leading-relaxed mb-8">You are only 150 points away from a FREE Bamboo Whisk! Make a purchase today to claim.</p>
             <a href="{{ route('shop.profile') }}" class="w-full block py-4 bg-white text-[#2E7D32] rounded-xl text-center text-[10px] font-black uppercase tracking-widest hover:scale-105 transition-all">Go to My Rewards</a>
        </div>
    </div>

    <!-- 🗓️ Events & Workshops -->
    <div class="mb-24 flex flex-col md:flex-row gap-12 items-center bg-white rounded-[56px] border border-slate-100 p-12 hover:shadow-2xl transition-all duration-700 overflow-hidden relative group">
        <div class="absolute inset-0 bg-[#E8F5E9] opacity-0 group-hover:opacity-40 transition-opacity"></div>
        <div class="md:w-1/2 relative">
             <div class="relative w-full aspect-video rounded-[32px] overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800" class="w-full h-full object-cover">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-2xl shadow-2xl scale-90 group-hover:scale-100 transition-transform"><i class="fas fa-play ml-1"></i></div>
                </div>
             </div>
        </div>
        <div class="md:w-1/2 space-y-8 relative">
            <span class="inline-block px-4 py-2 rounded-full border border-matcha-200 text-matcha-600 text-[10px] font-black uppercase tracking-widest">LIVE WORKSHOP</span>
            <h2 class="text-4xl font-black text-slate-800 leading-tight">Mastering Traditional<br><span class="text-matcha-600">Usucha Preparation</span></h2>
            <p class="text-slate-500 font-bold italic text-lg leading-relaxed">Join our Master Soshi 'Kaito' this Sunday for a live streaming workshop on the 15th-century Art of Whisking.</p>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <i class="far fa-calendar text-[#2E7D32]"></i>
                    <span class="text-xs font-black text-slate-700 mb-0">March 24, 2026</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="far fa-clock text-[#2E7D32]"></i>
                    <span class="text-xs font-black text-slate-700">10:00 AM JST</span>
                </div>
            </div>
            <button class="px-10 py-5 bg-[#2E7D32] text-white rounded-[20px] font-black text-xs uppercase tracking-widest shadow-xl shadow-[#2E7D32]/20 hover:-translate-y-1 transition-all">Reserve My Spot</button>
        </div>
    </div>

    <!-- 4-10. Utility Bento Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
        
        <!-- 4. Preparation Timer Widget -->
        <div class="page-surface" style="padding: 40px; background: var(--primary-dark); color: white;">
            <div class="flex justify-between items-center mb-6">
                <h4 class="font-black text-lg">Whisking Timer</h4>
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-white"><i class="fas fa-hourglass-half"></i></div>
            </div>
            <div class="text-center">
                <div id="timer-display" class="text-5xl font-black text-white mb-6">00:40</div>
                <div class="flex gap-4 justify-center">
                    <button id="timer-btn" onclick="toggleTimer()" class="px-8 py-3 bg-matcha-500 text-white rounded-xl font-bold text-sm shadow-lg shadow-black/20 hover:scale-105 transition-all">Start Whisking</button>
                    <button onclick="resetTimer()" class="w-12 h-12 border border-white/20 rounded-xl flex items-center justify-center text-white/40"><i class="fas fa-redo-alt"></i></button>
                </div>
            </div>
        </div>

        <!-- 5. Daily Affirmation -->
        <div class="page-surface" style="padding:40px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
            <h4 class="text-[10px] font-black text-matcha-700 uppercase tracking-widest mb-6">Morning Meditation</h4>
            <p class="text-xl font-bold text-slate-800 leading-tight mb-8 italic">"{{ $dailyMeditation }}"</p>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-[10px] shadow-sm">🌱</div>
                <span class="text-xs font-bold text-matcha-700">Daily Affirmation</span>
            </div>
        </div>

        <!-- 6. Prep Calculator -->
        <div class="page-surface" style="padding:40px; background: var(--primary-dark); color: white;">
            <h4 class="font-black text-lg mb-6">Matcha Ratio</h4>
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-white/40 block mb-2">Water Volume (ML)</label>
                    <input type="range" min="30" max="250" value="60" oninput="updateCalculator(this.value)" class="w-full accent-matcha-500 bg-white/10">
                    <div class="flex justify-between mt-1 text-[10px] font-bold text-white/40"><span>30ml</span><span id="calc-ml" class="text-white">60ml</span><span>250ml</span></div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div class="bg-white/10 p-3 rounded-xl text-center border border-white/5">
                        <div id="calc-tea" class="text-lg font-black text-white">2.0g</div>
                        <div class="text-[9px] font-bold text-white/40">TEA POWDER</div>
                    </div>
                    <div class="bg-white/10 p-3 rounded-xl text-center border border-white/5">
                        <div class="text-lg font-black text-white">80°C</div>
                        <div class="text-[9px] font-bold text-white/40">TEMPERATURE</div>
                    </div>
                </div>
            </div>
        </div>


        <!-- 8. Featured Review Ticker (Dynamic & Wider) -->
        <div class="page-surface md:col-span-2 overflow-hidden" style="padding:40px;">
            <h4 class="font-black text-lg mb-8">Celestial Testimonials</h4>
            <div class="flex gap-8 overflow-x-auto pb-4 no-scrollbar scroll-smooth">
                @foreach($testimonials as $t)
                    <div class="min-w-[320px] bg-slate-50/50 p-6 rounded-[32px] border border-slate-100 flex flex-col justify-between">
                        <div>
                            <div class="flex gap-1 text-yellow-400 mb-4">
                                @for($i=0; $i<$t->rating; $i++) <i class="fas fa-star text-[10px]"></i> @endfor
                            </div>
                            <p class="text-sm font-bold text-slate-700 leading-relaxed italic mb-6">"{{ $t->content }}"</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="{{ $t->avatar ?? 'https://i.pravatar.cc/150?u='.$t->id }}" class="w-8 h-8 rounded-full border-2 border-white shadow-sm">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">— {{ $t->customer_name }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>


    </div>



    <!-- 5. Matcha Ritual Quiz Card -->
    <div class="mb-24 relative overflow-hidden rounded-[56px] bg-matcha-900 p-16 group cursor-pointer" onmouseenter="updateCursor('Take Quiz')" onmouseleave="updateCursor('')">
        <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=1200')] bg-cover bg-center group-hover:scale-105 transition-transform duration-[3s]"></div>
        <div class="relative z-10 flex flex-col items-center text-center">
            <span class="inline-block px-4 py-2 rounded-full border border-white/20 text-white/60 text-[10px] font-black uppercase tracking-[0.3em] mb-8">Personalized Journey</span>
            <h2 class="text-5xl font-black text-white leading-tight mb-8">Not sure where to start?<br><span class="text-matcha-400">Find your Soul-Matcha.</span></h2>
            <p class="text-white/60 font-bold mb-12 max-w-xl text-lg">Our 30-second ritual sensory quiz will reveal the exact tea harvest your spirit is craving today.</p>
            <a href="#" class="px-12 py-6 bg-matcha-500 text-white rounded-[24px] font-black text-lg hover:bg-matcha-400 transition-all shadow-2xl shadow-matcha-900/50 btn-bounce">
                Begin Sensory Quiz
            </a>
        </div>
    </div>


    <!-- 4. Newsletter Subscription -->
    <div class="relative bg-matcha-900 rounded-[64px] p-16 overflow-hidden flex flex-col items-center text-center">
        <div class="absolute inset-0 bg-gradient-to-br from-matcha-800/50 to-transparent"></div>
        <div class="relative z-10 max-w-2xl">
            <h2 class="text-4xl font-black text-white mb-6 uppercase tracking-tighter">Stay Mindful. Stay Informed.</h2>
            <p class="text-matcha-100 font-bold mb-10 text-lg leading-relaxed">
                Join our botanical newsletter for weekly ritual guides, secret harvesting stories, and exclusive discount codes.
            </p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-4 w-full bg-white/10 backdrop-blur-md p-3 rounded-[32px] border border-white/20">
                @csrf
                <input type="email" name="email" required placeholder="Enter your celestial email..." 
                    class="flex-1 bg-transparent border-none px-6 text-white font-bold placeholder:text-matcha-300 focus:outline-none focus:ring-0">
                <button type="submit" class="bg-matcha-500 text-white px-10 py-5 rounded-[24px] font-black hover:bg-matcha-600 transition-all shadow-xl hover:shadow-black/20 haptic-pop">
                    Subscribe
                </button>
            </form>
        </div>
        
        <!-- Decoration icons -->
        <i class="fas fa-leaf absolute top-12 left-12 text-6xl text-matcha-200 -rotate-12"></i>
        <i class="fas fa-wind absolute bottom-12 right-12 text-6xl text-matcha-200 rotate-12"></i>
    </div>


    <!-- 15. Store Status Indicator (Floating Right) -->
    <div class="fixed bottom-32 right-8 z-[100] flex flex-col items-end gap-3 pointer-events-none">
        <div class="bg-white/80 backdrop-blur-md border border-slate-100 px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3">
             <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
             <span class="text-[10px] font-black text-slate-800 uppercase tracking-widest">Store Online · Orders Shipping</span>
        </div>
    </div>
</div>

<style>
    @keyframes marquee {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    .animate-marquee {
        animation: marquee 30s linear infinite;
    }
    .animate-spin-slow {
        animation: spin 8s linear infinite;
    }
    .animate-vertical-ticker {
        animation: vertical-ticker 10s linear infinite;
    }
    @keyframes vertical-ticker {
        0% { transform: translateY(0); }
        45% { transform: translateY(0); }
        50% { transform: translateY(-50%); }
        95% { transform: translateY(-50%); }
        100% { transform: translateY(0); }
    }
</style>

<script>
    // 4. Timer Logic
    let timerInterval;
    let timeLeft = 40;
    function toggleTimer() {
        const btn = document.getElementById('timer-btn');
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
            btn.innerText = 'Resume';
        } else {
            btn.innerText = 'Pause';
            timerInterval = setInterval(() => {
                timeLeft--;
                document.getElementById('timer-display').innerText = `00:${timeLeft < 10 ? '0' + timeLeft : timeLeft}`;
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    btn.innerText = 'Fine Emerald!';
                    showToast('Matcha is perfectly whisked!', '🍵');
                    triggerHaptic();
                }
            }, 1000);
        }
    }
    function resetTimer() {
        clearInterval(timerInterval);
        timerInterval = null;
        timeLeft = 40;
        document.getElementById('timer-display').innerText = '00:40';
        document.getElementById('timer-btn').innerText = 'Start Whisking';
    }

    // 6. Calculator Logic
    function updateCalculator(ml) {
        document.getElementById('calc-ml').innerText = ml + 'ml';
        const powder = (ml * 0.033).toFixed(1);
        document.getElementById('calc-tea').innerText = powder + 'g';
    }

    function handleInvite(btn, code) {
        const originalText = btn.innerText;
        btn.innerText = 'Copied!';
        btn.classList.add('bg-green-500');
        navigator.clipboard.writeText(code);
        showToast('Referral code copied to your ritual clipboard.');
        setTimeout(() => {
            btn.innerText = originalText;
            btn.classList.remove('bg-green-500');
        }, 2000);
    }

    // Scroll Progress Logic
    window.addEventListener('scroll', () => {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById("scroll-progress").style.width = scrolled + "%";
    });
</script>
@endsection