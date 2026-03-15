@extends('layouts.shop')
@section('title', 'Order Confirmed — MariMatcha')

@push('styles')
    <style>
        .confirm-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .confirm-header {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 60px 40px;
            text-align: center;
            margin-bottom: 32px;
            box-shadow: var(--shadow-md);
        }

        .check-circle {
            width: 80px;
            height: 80px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 36px;
            box-shadow: 0 10px 20px rgba(60, 200, 60, 0.1);
        }

        .confirm-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            color: var(--text);
        }

        .confirm-order-num {
            display: inline-block;
            background: var(--bg);
            padding: 8px 16px;
            border-radius: 12px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .confirm-desc {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
            max-width: 500px;
            margin: 0 auto;
        }

        .confirm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .info-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 32px;
            box-shadow: var(--shadow-sm);
        }

        .info-card-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
        }

        .order-item-row {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .item-img {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 15px;
        }

        .track-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: var(--text);
            color: #fff;
            border: none;
            border-radius: 18px;
            padding: 18px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            width: 100%;
            text-decoration: none;
            transition: var(--transition);
        }

        .track-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(60, 200, 60, 0.2);
        }

        .continue-btn {
            display: block;
            text-align: center;
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
            margin-top: 16px;
            text-decoration: none;
            transition: var(--transition);
        }

        .continue-btn:hover {
            color: var(--primary);
        }

        .map-area {
            background: #e7f3e7;
            border: 2px dashed var(--primary);
            border-radius: 32px;
            height: 240px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 32px;
            position: relative;
            overflow: hidden;
            background-image: linear-gradient(var(--border) 1px, transparent 1px), linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .map-marker {
            font-size: 48px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
    </style>
@endpush

@section('content')
    <div class="confirm-wrap">
        <!-- Header Section -->
        <div class="confirm-header">
            <div class="check-circle">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="confirm-title">Order Received!</h1>
            
            <div class="order-stepper" style="margin: 32px 0;">
                <div class="step active">
                    <div class="step-num"><i class="fas fa-check"></i></div> Bag
                </div>
                <div class="step-line" style="background: var(--primary);"></div>
                <div class="step active">
                    <div class="step-num"><i class="fas fa-check"></i></div> Checkout
                </div>
                <div class="step-line" style="background: var(--primary);"></div>
                <div class="step active">
                    <div class="step-num"><i class="fas fa-check"></i></div> Confirm
                </div>
            </div>

            <div class="confirm-order-num">#{{ $order->order_number }}</div>
            <p class="confirm-desc">
                We've received your order and are getting it ready for shipment.
                Expect a confirmation email shortly.
            </p>
        </div>

        <!-- Details Grid -->
        <div class="confirm-grid">
            <!-- Left: Order Summary -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="fas fa-list-ul"></i> Order Summary
                </div>

                @foreach($order->items as $item)
                    <div class="order-item-row">
                        <div class="item-img">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}">
                            @else
                                🍵
                            @endif
                        </div>
                        <div style="flex:1;">
                            <div style="font-size:15px; font-weight:800; color: var(--text);">{{ $item->product_name }}</div>
                            <div style="font-size:13px; color:var(--muted); font-weight: 600;">Qty: {{ $item->quantity }}</div>
                        </div>
                        <div style="font-weight:800; color: var(--text);">@currency($item->subtotal)</div>
                    </div>
                @endforeach

                <div style="margin-top: 32px; border-top: 2px solid var(--border); padding-top: 16px;">
                    <div class="total-line">
                        <span style="color:var(--muted); font-weight: 600;">Subtotal</span>
                        <span style="font-weight: 700;">@currency($order->subtotal)</span>
                    </div>
                    <div class="total-line">
                        <span style="color:var(--muted); font-weight: 600;">Shipping</span>
                        <span
                            style="color:var(--primary); font-weight: 800;">{{ $order->shipping_cost == 0 ? 'FREE' : \App\Providers\AppServiceProvider::formatCurrency($order->shipping_cost) }}</span>
                    </div>
                    <div class="total-line" style="margin-top:12px; font-size:22px; font-weight:900; color: var(--text);">
                        <span>Total</span>
                        <span>@currency($order->total)</span>
                    </div>
                </div>
            </div>

            <!-- Right: Shipping + Info -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <div class="info-card">
                    <div class="info-card-title">
                        <i class="fas fa-truck"></i> Shipping Address
                    </div>
                    <div
                        style="background: var(--bg); padding: 20px; border-radius: 20px; border: 1px solid var(--border);">
                        <div style="font-weight:800; font-size: 16px; margin-bottom: 8px; color: var(--text);">
                            {{ $order->customer_name }}
                        </div>
                        <div style="color:var(--muted); font-size:14px; line-height:1.8; font-weight: 500;">
                            {{ $order->shipping_address }}<br>
                            {{ $order->city }}, {{ $order->postal_code }}
                        </div>
                    </div>
                </div>

                <div class="info-card" style="border-color: var(--primary); background: #f0fdf4;">
                    <div class="info-card-title" style="color: var(--primary);">
                        <i class="fas fa-leaf"></i> Quick Brewing Guide
                    </div>
                    <div style="font-size: 13px; color: var(--text); line-height: 1.6; font-weight: 600;">
                        1. Use 80°C water (not boiling).<br>
                        2. Sift 1-2 tsp of matcha.<br>
                        3. Whisk in a 'W' motion for 40s.<br>
                        4. Sip and find your inner peace.
                    </div>
                    <a href="#" class="continue-btn" style="margin-top: 16px; color: var(--primary);">Watch Video Tutorial</a>
                </div>
                
                <a href="{{ route('shop.index') }}" class="track-btn">
                    <i class="fas fa-box"></i> Back to Shop
                </a>
                <a href="{{ route('shop.orders') }}" class="continue-btn">
                    View My History
                </a>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-area"
            style="padding: 0; border: 1px solid var(--border); border-radius: 32px; background: none; box-shadow: var(--shadow-sm);">
            <iframe width="100%" height="100%" style="border:0; border-radius: 31px;" loading="lazy" allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q={{ urlencode($order->shipping_address . ' ' . $order->city) }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
            </iframe>
        </div>

        <div style="text-align:center; margin-top:40px; font-size:15px; color:var(--muted); font-weight: 500;">
            Butuh bantuan? <a href="#" style="color:var(--primary); font-weight: 800; text-decoration: none;">Hubungi Matcha
                Expert</a>
        </div>
    </div>
@endsection