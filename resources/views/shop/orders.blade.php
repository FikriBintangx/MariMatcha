
@php
    $lang = app()->getLocale() == 'id' ? [
        'title' => 'Pesanan Saya',
        'history_label' => 'Riwayat Pesanan Anda',
        'desc' => 'Lacak pengiriman dan lihat pembelian masa lalu Anda di satu tempat.',
        'th_id' => 'Identifikasi',
        'th_date' => 'Tanggal Pembelian',
        'th_amount' => 'Jumlah Dibayar',
        'th_fulfillment' => 'Pemenuhan',
        'th_action' => 'Aksi',
        'items' => 'Item',
        'details' => 'Detail',
        'no_journeys' => 'Belum Ada Perjalanan',
        'no_journeys_desc' => 'Mulailah perjalanan matcha Anda hari ini dengan set seremonial kurasi kami.',
        'initiate_first' => 'Mulai Pesanan Pertama Anda'
    ] : [
        'title' => 'My Orders',
        'history_label' => 'Your Order History',
        'desc' => 'Track your deliveries and view your past purchases in one place.',
        'th_id' => 'Identification',
        'th_date' => 'Purchase Date',
        'th_amount' => 'Amount Paid',
        'th_fulfillment' => 'Fulfillment',
        'th_action' => 'Action',
        'items' => 'Items',
        'details' => 'Details',
        'no_journeys' => 'No Journeys Yet',
        'no_journeys_desc' => 'Begin your matcha journey today with our curated ceremonial sets.',
        'initiate_first' => 'Initiate Your First Order'
    ];
@endphp
@extends('layouts.shop')
@section('title', $lang['title'])

@section('content')
    <div style="margin-bottom: 56px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
            <div style="width: 48px; height: 1px; background: var(--primary);"></div>
            <span style="font-size: 13px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">{{ $lang['history_label'] }}</span>
        </div>
        <h1 style="font-size: 44px; font-weight: 950; color: var(--text); letter-spacing: -2px; line-height: 1.1;">{{ $lang['title'] }}</h1>
        <p style="color: var(--muted); font-size: 17px; font-weight: 500; margin-top: 12px; max-width: 500px;">{{ $lang['desc'] }}</p>
    </div>

    <div class="page-surface" style="padding: 0; overflow: hidden;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
            <thead>
                <tr style="text-align: left; background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <th
                        style="padding: 24px 32px; font-size: 11px; font-weight: 900; text-transform: uppercase; color: var(--muted); letter-spacing: 1px;">
                        {{ $lang['th_id'] }}</th>
                    <th
                        style="padding: 24px; font-size: 11px; font-weight: 900; text-transform: uppercase; color: var(--muted); letter-spacing: 1px;">
                        {{ $lang['th_date'] }}</th>
                    <th
                        style="padding: 24px; font-size: 11px; font-weight: 900; text-transform: uppercase; color: var(--muted); letter-spacing: 1px;">
                        {{ $lang['th_amount'] }}</th>
                    <th
                        style="padding: 24px; font-size: 11px; font-weight: 900; text-transform: uppercase; color: var(--muted); letter-spacing: 1px;">
                        {{ $lang['th_fulfillment'] }}</th>
                    <th
                        style="padding: 24px 32px; font-size: 11px; font-weight: 900; text-transform: uppercase; color: var(--muted); letter-spacing: 1px; text-align: right;">
                        {{ $lang['th_action'] }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="order-row" style="border-bottom: 1px solid var(--border); transition: var(--transition); background: white;">
                        <td style="padding: 24px 32px;">
                            <div style="font-weight: 900; font-size: 16px; color: var(--text); font-family: 'Outfit';">#{{ $order->order_number }}</div>
                            <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">{{ $order->payment_method ?? 'Bank Transfer' }}</div>
                        </td>
                        <td style="padding: 24px; color: var(--text); font-weight: 700; font-family: 'Outfit';">
                            {{ $order->created_at->format('M d, Y') }}
                            <div style="font-size: 11px; margin-top: 4px; color: var(--muted); font-weight: 500;">{{ $order->created_at->format('h:i A') }}</div>
                        </td>
                        <td style="padding: 24px;">
                            <div style="font-weight: 950; font-size: 18px; color: var(--primary); font-family: 'Outfit';">@currency($order->total)</div>
                            <div style="font-size: 10px; color: var(--muted); margin-top: 4px;">{{ $order->items->count() }} {{ $lang['items'] }}</div>
                        </td>
                        <td style="padding: 24px;">
                            <span
                                style="background: {{ $order->status === 'completed' ? '#ecfdf5' : '#fff7ed' }}; color: {{ $order->status === 'completed' ? '#059669' : '#ea580c' }}; padding: 6px 14px; border-radius: 10px; font-size: 10px; font-weight: 900; text-transform: uppercase;">
                                <i class="fas fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 6px;"></i>
                                {{ $order->status }}
                            </span>
                        </td>
                        <td style="padding: 24px 32px; text-align: right;">
                            <a href="{{ route('shop.order.confirmation', $order) }}"
                                class="btn-premium" style="padding: 10px 24px; font-size: 13px; border-radius: 14px; background: var(--text); color: white; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                {{ $lang['details'] }} <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 100px 32px; text-align: center; color: var(--disabled);">
                            <div style="width: 100px; height: 100px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 24px; opacity: 0.3;">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <h3 style="font-size: 24px; font-weight: 900; color: var(--muted);">{{ $lang['no_journeys'] }}</h3>
                            <p style="color: var(--muted); max-width: 300px; margin: 12px auto 32px; font-weight: 500;">{{ $lang['no_journeys_desc'] }}</p>
                            <a href="{{ route('shop.index') }}" class="btn-premium btn-premium-primary"
                                style="padding: 16px 40px;">{{ $lang['initiate_first'] }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <style>
        .order-row:hover {
            background: #fdfdfd !important;
        }
        .order-row:hover td {
            border-bottom-color: var(--primary-light);
        }
        .order-row:last-child {
            border-bottom: none;
        }
    </style>
@endsection