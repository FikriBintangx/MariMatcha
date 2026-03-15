
@php
    $lang = app()->getLocale() == 'id' ? [
        'title' => 'Koleksi Favorit — MariMatcha',
        'fav_label' => 'Favorit Anda',
        'collection_title' => 'Koleksi Favorit',
        'desc' => 'Kurasi pilihan ritual matcha favorit dan perlengkapan seremonial Anda.',
        'empty_title' => 'Koleksi Anda kosong',
        'empty_desc' => 'Jalan menuju ketenangan dimulai dengan satu pilihan. Jelajahi hasil panen terlangka kami.',
        'discover' => 'Jelajahi Hasil Panen',
        'remove_cursor' => 'Hapus Item'
    ] : [
        'title' => 'Your Sacred Collection — MariMatcha',
        'fav_label' => 'Your Favorites',
        'collection_title' => 'Sacred Collection',
        'desc' => 'A handpicked curation of your favorite matcha rituals and ceremonial essentials.',
        'empty_title' => 'Your collection is empty',
        'empty_desc' => 'The path to tranquility begins with a single selection. Explore our rarest harvests.',
        'discover' => 'Discover Our Harvests',
        'remove_cursor' => 'Remove Item'
    ];
@endphp
@extends('layouts.shop')
@section('title', $lang['title'])

@section('content')
    <div style="margin-bottom: 56px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
            <div style="width: 48px; height: 1px; background: var(--primary);"></div>
            <span
                style="font-size: 13px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">{{ $lang['fav_label'] }}</span>
        </div>
        <h1 style="font-size: 44px; font-weight: 950; color: var(--text); letter-spacing: -2px; line-height: 1;">
            {{ $lang['collection_title'] }}</h1>
        <p style="color: var(--muted); font-size: 17px; font-weight: 500; margin-top: 12px; max-width: 500px;">A handpicked
            curation of your favorite matcha rituals and ceremonial essentials.</p>
    </div>

    @if($wishlist->isEmpty())
        <div
            style="min-height: 500px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: #fff; border: 2px dashed var(--border); border-radius: 48px; padding: 80px 40px; box-shadow: var(--shadow-sm); animation: fadeIn 0.8s ease-out;">
            <div
                style="width: 140px; height: 140px; background: var(--bg); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 64px; color: var(--border); margin-bottom: 32px; box-shadow: inset 0 4px 12px rgba(0,0,0,0.02);">
                <i class="far fa-heart"></i>
            </div>
            <h2 style="font-size: 28px; font-weight: 950; color: var(--text);">{{ $lang['empty_title'] }}</h2>
            <p style="color: var(--muted); max-width: 360px; margin: 16px 0 40px; font-weight: 600; line-height: 1.6;">The path
                to tranquility begins with a single selection. Explore our rarest harvests.</p>
            <a href="{{ route('shop.index') }}" class="btn-premium btn-premium-primary"
                style="padding: 18px 48px; font-size: 16px;">{{ $lang['discover'] }}</a>
        </div>
    @else
        <div class="page-surface">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="wishlist-grid">
                @foreach($wishlist as $p)
                    <div class="wishlist-item-wrapper relative group" data-id="{{ $p->id }}" onmouseenter="updateCursor($lang['remove_cursor'])" onmouseleave="updateCursor('')">
                        <x-product-card :product="$p" />
                        <button type="button" onclick="handleToggleWishlist({{ $p->id }}, this)"
                            style="position: absolute; top: 16px; right: 16px; width: 40px; height: 40px; border-radius: 12px; background: white; color: #ef4444; border: none; shadow: var(--shadow-sm); z-index: 20; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif


    <style>
        .wishlist-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-light);
        }

        .wishlist-item:hover .p-img {
            transform: scale(1.08);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection