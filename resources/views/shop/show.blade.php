
@php
    $lang = app()->getLocale() == 'id' ? [
        'feed' => 'Beranda',
        'collection' => 'Koleksi',
        'best_seller' => 'Terlaris',
        'organic_fine' => 'Organik Murni',
        'reviews' => 'Ulasan',
        'in_stock' => 'Stok Tersedia',
        'default_desc' => 'Rasakan kedalaman rasa dan warna yang cerah dari matcha ceremonial grade kami, dipanen pertama kali di Uji, Kyoto.',
        'origin' => 'Asal',
        'texture' => 'Tekstur',
        'ultra_fine' => 'Sangat Halus',
        'selected_qty' => 'Jumlah Terpilih',
        'add_to_cart' => 'Tambah ke Keranjang',
        'unavailable' => 'Sementara Tidak Tersedia',
        'authentic' => 'Sumber Otentik',
        'ships_direct' => 'Langsung dari Uji',
        'express' => 'Ekspres Hari yang Sama',
        'brew_ritual' => 'Ritual Penyeduhan',
        'step1' => 'Ayak 1-2 sendok bambu matcha ke dalam chawan untuk memastikan tekstur halus.',
        'step2' => 'Tambahkan 60ml air yang dipanaskan tepat ke 80°C (175°F).',
        'step3' => 'Kocok kuat-kuat dengan gerakan W hingga terbentuk busa hijau yang kental dan lembut.',
        'nutritional' => 'Nutrisi & Aura',
        'calories' => 'Kalori',
        'shared_love' => 'Cinta yang Dibagikan',
        'no_reviews' => 'Belum ada ulasan. Jadilah yang pertama berbagi ritual Anda!',
        'write_exp' => 'Tulis pengalaman Anda...',
        'submit_feedback' => 'Kirim Masukan',
        'login_to_share' => 'Silakan login untuk berbagi ritual Anda.',
        'you_may_like' => 'Anda Mungkin Juga Suka',
        'view_full' => 'Lihat Toko Lengkap'
    ] : [
        'feed' => 'Feed',
        'collection' => 'Collection',
        'best_seller' => 'Best Seller',
        'organic_fine' => 'Organic Fine',
        'reviews' => 'Reviews',
        'in_stock' => 'In Stock',
        'default_desc' => 'Experience the profound depth and vibrant color of our ceremonial grade matcha, harvested during the first flush in Uji, Kyoto.',
        'origin' => 'Origin',
        'texture' => 'Texture',
        'ultra_fine' => 'Ultra Fine',
        'selected_qty' => 'Selected Quantity',
        'add_to_cart' => 'Add to Cart',
        'unavailable' => 'Temporarily Unavailable',
        'authentic' => 'Authentic Source',
        'ships_direct' => 'Directly from Uji',
        'express' => 'Same Day Express',
        'brew_ritual' => 'Brewing Ritual',
        'step1' => 'Sift 1-2 bamboo scoops of matcha into a chawan to ensure silky texture.',
        'step2' => 'Add 60ml of water heated to exactly 80°C (175°F).',
        'step3' => 'Whisk vigorously in a W-motion until a thick, creamy emerald froth forms.',
        'nutritional' => 'Nutritional Aura',
        'calories' => 'Calories',
        'shared_love' => 'Shared Love',
        'no_reviews' => 'No reviews yet. Be the first to share your ritual!',
        'write_exp' => 'Write your celestial experience...',
        'submit_feedback' => 'Submit Feedback',
        'login_to_share' => 'Please login to share your ritual.',
        'you_may_like' => 'You May Also Like',
        'view_full' => 'View Full Shop'
    ];
@endphp
@extends('layouts.shop')
@section('title', $product->name . ' — MariMatcha')

@push('styles')
    <style>
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            padding: 40px 60px;
        }

        .thumb-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 12px;
        }

        .thumb {
            border: 2px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--green-light);
            font-size: 24px;
        }

        .thumb.active {
            border-color: var(--green);
        }

        .product-right {
            padding-top: 8px;
        }

        .breadcrumb {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 16px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--text);
        }

        .product-badge {
            background: var(--green-light);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: inline-block;
        }

        .product-name-h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .stars {
            color: #f59e0b;
            font-size: 16px;
        }

        .review-count {
            color: var(--muted);
            font-size: 13px;
            margin-left: 8px;
        }

        .price-tag {
            font-size: 30px;
            font-weight: 700;
            color: var(--text);
            margin: 14px 0;
        }

        .product-desc {
            color: var(--muted);
            font-size: 14.5px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .meta-item {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .meta-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--green-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green);
        }

        .meta-label {
            font-size: 11px;
            color: var(--muted);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .meta-value {
            font-size: 13.5px;
            font-weight: 700;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 0;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            width: fit-content;
        }

        .qty-btn {
            width: 38px;
            height: 38px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .2s;
        }

        .qty-btn:hover {
            background: var(--bg);
        }

        .qty-val {
            min-width: 40px;
            text-align: center;
            font-size: 15px;
            font-weight: 600;
            border: none;
            outline: none;
            padding: 0 8px;
        }

        .cart-btn-big {
            flex: 1;
            background: var(--green);
            color: #fff;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            transition: background .2s;
        }

        .cart-btn-big:hover {
            background: var(--green-dark);
        }

        .trust-badges {
            display: flex;
            gap: 16px;
            margin-top: 14px;
        }

        .trust-badge {
            font-size: 12.5px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .trust-badge i {
            color: var(--green);
        }

        /* Bottom info */
        .info-section {
            padding: 60px;
            background: var(--bg);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 32px;
        }

        .brew-step {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
        }

        .brew-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .nutrition-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .review-item {
            margin-bottom: 16px;
        }

        .review-name {
            font-weight: 700;
            font-size: 13.5px;
        }

        .review-text {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            margin-top: 4px;
            font-style: italic;
        }

        .read-all {
            color: var(--green);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            float: right;
            margin-top: 8px;
        }
    </style>
@endpush

@section('content')
    <div class="product-detail"
        style="border-radius: 32px; background: white; border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow-md); margin-top: 10px;">
        <!-- Left: Images -->
        <div style="padding: 48px;">
            <div id="main-image-container"
                style="background:var(--bg); border:1px solid var(--border); border-radius:24px; height:450px; display:flex; align-items:center; justify-content:center; font-size:140px; overflow:hidden; position: relative;">
                @if($product->image)
                    <img id="main-product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        style="width:100%; height:100%; object-fit:cover; transition: var(--transition);">
                @else
                    <span id="main-emoji">🍵</span>
                @endif
                <div style="position: absolute; top: 20px; right: 20px;">
                    <div class="p-fav"
                        style="width: 44px; height: 44px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); cursor: pointer; color: var(--muted);"
                        onclick="handleFavorite(this)">
                        <i class="far fa-heart" style="font-size: 20px;"></i>
                    </div>
                </div>
            </div>
            <div class="thumb-grid" style="grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 24px;">
                @foreach([['🍵', 'active'], ['🌿', ''], ['🫙', ''], ['☕', '']] as $index => $thumb)
                    <div class="thumb {{ $thumb[1] }}" onclick="switchThumb(this, '{{ $thumb[0] }}')"
                        style="border: 2px solid {{ $thumb[1] ? 'var(--primary)' : 'var(--border)' }}; border-radius: 14px; height: 80px; font-size: 32px; transition: var(--transition); background: {{ $thumb[1] ? 'var(--primary-light)' : 'white' }};">
                        {{ $thumb[0] }}
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Product Info -->
        <div class="product-right" style="padding: 48px; background: var(--bg); border-left: 1px solid var(--border);">
            <div class="breadcrumb"
                style="display: flex; gap: 10px; font-weight: 700; font-size: 13px; color: var(--muted); margin-bottom: 24px; text-transform: uppercase; letter-spacing: 1px;">
                <a href="{{ route('shop.index') }}"
                    style="text-decoration: none; color: var(--primary);">{{ $lang['feed'] }}</a>
                <i class="fas fa-chevron-right" style="font-size: 10px; margin-top: 2px;"></i>
                <a href="{{ route('shop.index', ['category' => $product->category_id]) }}"
                    style="text-decoration: none; color: var(--primary);">{{ $product->category->name ?? $lang['collection'] }}</a>
                <i class="fas fa-chevron-right" style="font-size: 10px; margin-top: 2px;"></i>
                <span style="color: var(--text);">{{ $product->name }}</span>
            </div>

            <div style="display: flex; gap: 8px; margin-bottom: 16px;">
                @if($product->is_best_seller)
                    <span
                        style="background: var(--primary-light); color: var(--primary); padding: 6px 14px; border-radius: 10px; font-size: 12px; font-weight: 800; text-transform: uppercase;">{{ $lang['best_seller'] }}</span>
                @endif
                <span
                    style="background: #e0f2fe; color: #0369a1; padding: 6px 14px; border-radius: 10px; font-size: 12px; font-weight: 800; text-transform: uppercase;">{{ $lang['organic_fine'] }}</span>
            </div>

            <h1 style="font-size: 40px; font-weight: 900; line-height: 1.1; color: var(--text); margin-bottom: 12px;">
                {{ $product->name }}
            </h1>

            <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
                <div class="stars" style="color: #f59e0b; font-size: 18px;">
                    @for($i=1; $i<=5; $i++)
                        <i class="{{ $i <= $product->average_rating ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                </div>
                <span style="font-size: 14px; font-weight: 700; color: var(--muted);">{{ $product->reviews_count }} {{ $lang['reviews'] }}</span>
                <span style="width: 4px; height: 4px; background: var(--border); border-radius: 50%;"></span>
                <span style="font-size: 14px; font-weight: 700; color: #059669;">{{ $lang['in_stock'] }}</span>
            </div>

            <div style="font-size: 32px; font-weight: 950; color: var(--text); letter-spacing: -1px;">
                <span id="price-total">@currency($product->price)</span>
            </div>

            <p
                style="font-size: 16px; color: var(--muted); line-height: 1.6; font-weight: 500; margin-bottom: 32px; border-left: 4px solid var(--primary-light); padding-left: 20px;">
                {{ $product->description ?? $lang['default_desc'] }}
            </p>

            <div class="meta-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px;">
                <div
                    style="background: white; border: 1px solid var(--border); border-radius: 18px; padding: 18px; display: flex; align-items: center; gap: 16px; box-shadow: var(--shadow-sm);">
                    <div
                        style="width: 44px; height: 44px; background: var(--primary-light); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div>
                        <div
                            style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px;">
                            {{ $lang['origin'] }}
                        </div>
                        <div style="font-size: 14px; font-weight: 800; color: var(--text);">Uji, Kyoto</div>
                    </div>
                </div>
                <div
                    style="background: white; border: 1px solid var(--border); border-radius: 18px; padding: 18px; display: flex; align-items: center; gap: 16px; box-shadow: var(--shadow-sm);">
                    <div
                        style="width: 44px; height: 44px; background: #fff7ed; color: #ea580c; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="fas fa-mortar-pestle"></i>
                    </div>
                    <div>
                        <div
                            style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px;">
                            {{ $lang['texture'] }}
                        </div>
                        <div style="font-size: 14px; font-weight: 800; color: var(--text);">{{ $lang['ultra_fine'] }}</div>
                    </div>
                </div>
            </div>

            <div>
                <div
                    style="font-size: 14px; font-weight: 800; color: var(--text); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px;">
                    {{ $lang['selected_qty'] }}
                </div>
                <div style="display:flex; gap:16px;">
                    <div
                        style="display: flex; align-items: center; background: white; border: 1.5px solid var(--border); border-radius: 16px; padding: 4px; height: 56px;">
                        <button type="button" onclick="changeQty(-1)"
                            style="width: 48px; height: 48px; border: none; background: transparent; color: var(--text); font-size: 20px; font-weight: 800; cursor: pointer; transition: background .2s, transform .1s; border-radius: 12px;"
                            onmouseover="this.style.background='var(--bg)'"
                            onmouseout="this.style.background='transparent'">−</button>
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                            style="width: 50px; border: none; text-align: center; font-size: 18px; font-weight: 800; outline: none; background: transparent;">
                        <button type="button" onclick="changeQty(1)"
                            style="width: 48px; height: 48px; border: none; background: transparent; color: var(--text); font-size: 20px; font-weight: 800; cursor: pointer; transition: background .2s, transform .1s; border-radius: 12px;"
                            onmouseover="this.style.background='var(--bg)'"
                            onmouseout="this.style.background='transparent'">+</button>
                    </div>
                    @if($product->stock > 0)
                        <button type="button" class="btn-premium btn-bounce"
                            onclick="handleAddToCartFromDetail(this, '{{ route('shop.cart.add', $product) }}', '{{ $product->name }}')"
                            style="flex: 1; height: 56px; border-radius: 16px; background: var(--primary); color: white; border: none; font-size: 16px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 12px; cursor: pointer; box-shadow: 0 10px 20px rgba(78, 141, 156, 0.2);">
                            <i class="fas fa-shopping-bag"></i> {{ $lang['add_to_cart'] }}
                        </button>
                    @else
                        <button disabled
                            style="flex: 1; height: 56px; background: var(--border); color: var(--muted); border: none; border-radius: 16px; font-size: 16px; font-weight: 800; cursor: not-allowed;">
                            {{ $lang['unavailable'] }}
                        </button>
                    @endif
                </div>
            </div>

            <div style="margin-top: 32px; display: flex; gap: 24px;">
                <div class="cursor-help" title="{{ $lang['ships_direct'] }}"
                    style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--muted);">
                    <i class="fas fa-shield-alt" style="color: var(--primary);"></i> {{ $lang['authentic'] }}
                </div>
                <div class="cursor-help" title="{{ $lang['express'] }}"
                    style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--muted);">
                    <i class="fas fa-truck-loading" style="color: var(--primary);"></i> {{ $lang['express'] }}
                </div>
            </div>
        </div>
    </div>

    <!-- Info Tabs Section -->
    <div style="margin-top: 56px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 32px;">
        <div
            style="background: white; border: 1px solid var(--border); border-radius: 28px; padding: 40px; box-shadow: var(--shadow-sm);">
            <div
                style="width: 48px; height: 48px; background: var(--primary-light); color: var(--primary); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 24px;">
                <i class="fas fa-tint"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 900; margin-bottom: 20px;">{{ $lang['brew_ritual'] }}</h3>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div style="display: flex; gap: 16px;">
                    <span style="font-weight: 900; color: var(--primary); font-size: 14px;">01</span>
                    <p style="font-size: 14px; color: var(--muted); line-height: 1.5; font-weight: 500;">
                        {{ $lang['step1'] }}</p>
                </div>
                <div style="display: flex; gap: 16px;">
                    <span style="font-weight: 900; color: var(--primary); font-size: 14px;">02</span>
                    <p style="font-size: 14px; color: var(--muted); line-height: 1.5; font-weight: 500;">
                        {{ $lang['step2'] }}</p>
                </div>
                <div style="display: flex; gap: 16px;">
                    <span style="font-weight: 900; color: var(--primary); font-size: 14px;">03</span>
                    <p style="font-size: 14px; color: var(--muted); line-height: 1.5; font-weight: 500;">
                        {{ $lang['step3'] }}</p>
                </div>
            </div>
        </div>

        <div
            style="background: white; border: 1px solid var(--border); border-radius: 28px; padding: 40px; box-shadow: var(--shadow-sm);">
            <div
                style="width: 48px; height: 48px; background: #fdf2f2; color: #ef4444; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 24px;">
                <i class="fas fa-heartbeat"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 900; margin-bottom: 20px;">{{ $lang['nutritional'] }}</h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div
                    style="display: flex; justify-content: space-between; padding-bottom: 12px; border-bottom: 1px dashed var(--border);">
                    <span style="font-weight: 700; color: var(--muted);">L-Theanine</span>
                    <span style="font-weight: 800; color: var(--text);">20mg / serving</span>
                </div>
                <div
                    style="display: flex; justify-content: space-between; padding-bottom: 12px; border-bottom: 1px dashed var(--border);">
                    <span style="font-weight: 700; color: var(--muted);">EGCG Antioxidants</span>
                    <span style="font-weight: 800; color: var(--text);">High Potency</span>
                </div>
                <div
                    style="display: flex; justify-content: space-between; padding-bottom: 12px; border-bottom: 1px dashed var(--border);">
                    <span style="font-weight: 700; color: var(--muted);">Caffeine Level</span>
                    <span style="font-weight: 800; color: var(--text);">Eco-Balanced</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 4px;">
                    <span style="font-weight: 700; color: var(--muted);">{{ $lang['calories'] }}</span>
                    <span style="font-weight: 800; color: #059669;">Only 2 kcal</span>
                </div>
            </div>
        </div>

        <div
            style="background: white; border: 1px solid var(--border); border-radius: 28px; padding: 40px; box-shadow: var(--shadow-sm);">
            <div
                style="width: 48px; height: 48px; background: #eef2ff; color: #4f46e5; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 24px;">
                <i class="fas fa-star"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 900; margin-bottom: 20px;">{{ $lang['shared_love'] }}</h3>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                @forelse($product->reviews()->with('user')->where('is_published', true)->orderBy('created_at', 'desc')->take(3)->get() as $review)
                    <div class="review-box p-4 bg-slate-50/50 rounded-2xl border border-slate-100 hover:border-matcha-200 transition-all">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-matcha-100 flex items-center justify-center text-[10px] font-black uppercase">
                                    {{ substr($review->user->name, 0, 2) }}
                                </div>
                                <span style="font-weight: 900; font-size: 13px;">{{ $review->user->name }}</span>
                            </div>
                            <div style="color: #f59e0b; font-size: 10px;">
                                @for($i=1; $i<=5; $i++)
                                    <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p style="font-size: 12px; color: var(--muted); line-height: 1.5; font-style: italic;">
                            "{{ $review->comment }}"</p>
                        <div style="font-size: 9px; color: var(--slate-300); margin-top: 8px; font-weight: 700;">
                            {{ $review->created_at->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--muted); font-size: 13px;">{{ $lang['no_reviews'] }}</p>
                @endforelse

                @auth
                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 10px 0; opacity: 0.3;">
                    <form action="{{ route('shop.review.store', $product) }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 12px;">
                            <select name="rating" style="width: 100%; padding: 10px; border-radius: 12px; border: 1.5px solid var(--border); font-size: 12px; font-weight: 800; focus:outline-none; focus:border-matcha-400;">
                                <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                                <option value="4">⭐⭐⭐⭐ (Great)</option>
                                <option value="3">⭐⭐⭐ (Average)</option>
                                <option value="2">⭐⭐ (Poor)</option>
                                <option value="1">⭐ (Terrible)</option>
                            </select>
                        </div>
                        <textarea name="comment" required placeholder="{{ $lang['write_exp'] }}" style="width: 100%; border: 1.5px solid var(--border); border-radius: 14px; padding: 14px; font-size: 12px; height: 100px; resize: none; focus:outline-none; focus:border-matcha-400;"></textarea>
                        <button type="submit" class="bg-matcha-500 text-white w-full py-4 rounded-xl font-black text-sm mt-3 hover:bg-matcha-600 transition-all shadow-lg shadow-matcha-100 haptic-pop">
                            {{ $lang['submit_feedback'] }}
                        </button>
                    </form>
                @else
                    <div class="p-6 bg-slate-50 rounded-2xl text-center border border-dashed border-slate-200">
                        <p style="font-size: 12px; color: var(--muted); font-weight: 600;">{{ $lang['login_to_share'] }}</p>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <div style="margin-top: 72px;">
            <div class="section-header" style="margin-bottom: 32px;">
                <h3 style="font-size: 22px; font-weight: 950; color: var(--text); letter-spacing: -0.5px;">
                    {{ $lang['you_may_like'] }}</h3>
                <a href="{{ route('shop.index') }}" class="see-all"
                    style="font-size: 14px; font-weight: 800; color: var(--primary);">{{ $lang['view_full'] }} <i
                        class="fas fa-arrow-right" style="margin-left: 6px;"></i></a>
            </div>
            <div class="products-row">
                @foreach($related as $r)
                    <div class="p-card premium-card"
                        style="border-radius: 28px; padding: 24px; background: white; border: 1px solid var(--border); transition: var(--transition);">
                        <div class="p-fav"
                            style="width: 32px; height: 32px; top: 16px; right: 16px; font-size: 14px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);"
                            onclick="handleFavorite(this)">
                            <i class="far fa-heart"></i>
                        </div>
                        <a href="{{ route('shop.show', $r) }}" style="text-decoration:none; color:inherit;">
                            <div class="p-img-box"
                                style="border-radius: 18px; background: var(--bg); height: 200px; display: flex; align-items: center; justify-content: center; font-size: 48px; overflow: hidden;">
                                @if($r->image) <img src="{{ asset('storage/' . $r->image) }}" alt="{{ $r->name }}"
                                style="width:100%; height:100%; object-fit:cover;"> @else 🍵 @endif
                            </div>
                        </a>
                        <div class="p-cat"
                            style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-top: 16px;">
                            {{ $r->category->name ?? 'Matcha' }}
                        </div>
                        <div class="p-name" style="font-size: 15px; font-weight: 900; margin-bottom: 12px; color: var(--text);">
                            {{ $r->name }}
                        </div>
                        <div class="p-footer">
                            <div class="p-price" style="font-size: 16px; font-weight: 900; color: var(--primary);">
                                @currency($r->price)</div>
                            <button type="button" class="p-add" style="width: 40px; height: 40px; border-radius: 12px;"
                                onclick="handleAddToCart(this, '{{ route('shop.cart.add', $r) }}', '{{ $r->name }}')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <script>
        function changeQty(diff) {
            const input = document.getElementById('qty');
            const val = parseInt(input.value) + diff;
            if (val >= 1 && val <= {{ $product->stock ?? 99 }}) {
                input.value = val;
                input.style.transform = 'scale(1.1)';
                setTimeout(() => input.style.transform = 'scale(1)', 100);
            }
        }

        function switchThumb(el, emoji) {
            document.querySelectorAll('.thumb').forEach(t => {
                t.classList.remove('active');
                t.style.borderColor = 'var(--border)';
                t.style.background = 'white';
            });
            el.classList.add('active');
            el.style.borderColor = 'var(--primary)';
            el.style.background = 'var(--primary-light)';

            const mainImg = document.getElementById('main-product-image');
            const mainEmoji = document.getElementById('main-emoji');
            const container = document.getElementById('main-image-container');

            // Flash effect
            container.style.opacity = '0';
            setTimeout(() => {
                if (mainImg) {
                    // Update main image logic - for demo we just toggle visibility or update Emoji
                    container.innerHTML = `<div style="font-size:140px; transform: scale(1.1); transition: all 0.5s;">${emoji}</div>`
                } else if (mainEmoji) {
                    mainEmoji.innerText = emoji;
                }
                container.style.opacity = '1';
                triggerHaptic();
            }, 300);
        }

        function handleAddToCartFromDetail(btn, url, name) {
            const qty = document.getElementById('qty').value;
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding to Bag...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ quantity: qty })
            })
                .then(res => res.json())
                .then(data => {
                    btn.innerHTML = '<i class="fas fa-check"></i> Added Successfully!';
                    btn.style.background = 'var(--primary)';

                    // Update Sidebar
                    const badge = document.querySelector('.cart-count-badge');
                    if (badge) {
                        badge.innerText = data.cartCount;
                    }

                    // Show Toast
                    const toast = document.createElement('div');
                    toast.style = "position:fixed; bottom:30px; right:30px; background:var(--text); color:white; padding:20px 32px; border-radius:24px; font-weight:800; display:flex; align-items:center; gap:16px; box-shadow:0 10px 40px rgba(0,0,0,0.3); z-index:10000; animation: slideInUp 0.6s cubic-bezier(0.23, 1, 0.32, 1); border: 2px solid var(--primary);";
                    toast.innerHTML = `<span style="font-size:32px;">🍵</span> <div><div style="font-size:11px; opacity:0.6; text-transform:uppercase; letter-spacing:1px; margin-bottom:2px;">Added to Cart</div><div style="font-size:16px;">${qty}x ${name}</div></div>`;
                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.style.transform = 'translateY(120%) scale(0.8)';
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 600);
                        btn.innerHTML = originalHtml;
                        btn.style.background = 'var(--text)';
                        btn.disabled = false;
                    }, 3000);
                });
        }

        function handleFavorite(el) {
            const icon = el.querySelector('i');
            const url = '{{ route('shop.wishlist.toggle', $product) }}';

            el.disabled = true;
            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'added') {
                        icon.className = 'fas fa-heart';
                        el.style.color = '#ef4444';
                        el.style.transform = 'scale(1.2)';
                    } else {
                        icon.className = 'far fa-heart';
                        el.style.color = var(--muted);
                        el.style.transform = 'scale(1)';
                    }
                    el.disabled = false;
                });
        }
    </script>

    <style>
        @keyframes slideInUp {
            from {
                transform: translateY(120%) scale(0.8);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .thumb:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        #qty::-webkit-inner-spin-button,
        #qty::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
@endsection