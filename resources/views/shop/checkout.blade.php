
@php
    $lang = app()->getLocale() == 'id' ? [
        'title' => 'Pembayaran — MariMatcha',
        'heading' => 'Finalisasi Pesanan Anda',
        'bag' => 'Bag',
        'checkout' => 'Pembayaran',
        'confirm' => 'Konfirmasi',
        'shipping_info' => 'Informasi Pengiriman',
        'pick_maps' => 'Pilih di Peta',
        'first_name' => 'Nama Depan',
        'last_name' => 'Nama Belakang',
        'address' => 'Alamat Lengkap',
        'city' => 'Kota',
        'postal_code' => 'Kode Pos',
        'email' => 'Email',
        'phone' => 'Nomor Telepon',
        'make_gift' => 'Jadikan Hadiah',
        'gift_desc' => 'Termasuk kotak premium dan kartu ucapan.',
        'payment_method' => 'Metode Pembayaran',
        'credit_card' => 'Kartu Kredit / Debit',
        'bank_transfer' => 'Transfer Bank',
        'e_wallet' => 'E-Wallet',
        'direct_wire' => 'Transfer langsung ke akun',
        'card_no' => 'Nomor Kartu',
        'expiry' => 'Tgl Kadaluarsa',
        'cvv' => 'CVV',
        'order_items' => 'Item Pesanan',
        'subtotal' => 'Total Sementara',
        'shipping' => 'Ritual Pengiriman',
        'tax' => 'Est. Pajak',
        'grand_total' => 'Total Keseluruhan',
        'expected' => 'Estimasi Tiba',
        'place_order' => 'Buat Pesanan Sekarang',
        'secure_note' => 'Pembayaran Anda aman dan terenkripsi.',
        'search_maps' => 'Cari kota, jalan, atau tempat...',
        'map_info' => 'Geser pin atau klik pada peta untuk menentukan alamat Anda.',
        'confirm_loc' => 'Konfirmasi Lokasi',
        'loc_not_found' => 'Alamat tidak ditemukan / Location not found.',
        'loc_confirmed' => 'Lokasi dikonfirmasi! Alamat telah diperbarui berdasarkan titik koordinat.'
    ] : [
        'title' => 'Checkout — MariMatcha',
        'heading' => 'Finalizing Your Order',
        'bag' => 'Bag',
        'checkout' => 'Checkout',
        'confirm' => 'Confirm',
        'shipping_info' => 'Shipping Information',
        'pick_maps' => 'Pick on Maps',
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'address' => 'Address Line 1',
        'city' => 'City',
        'postal_code' => 'Postal Code',
        'email' => 'Email',
        'phone' => 'Phone Number',
        'make_gift' => 'Make this a Gift',
        'gift_desc' => 'Includes a premium box and hand-written note.',
        'payment_method' => 'Payment Method',
        'credit_card' => 'Credit / Debit Card',
        'bank_transfer' => 'Bank Transfer',
        'e_wallet' => 'E-Wallet',
        'direct_wire' => 'Direct wire to account',
        'card_no' => 'Card Number',
        'expiry' => 'Expiry Date',
        'cvv' => 'CVV',
        'order_items' => 'Order Items',
        'subtotal' => 'Subtotal',
        'shipping' => 'Shipping Ritual',
        'tax' => 'Tax Est.',
        'grand_total' => 'Grand Total',
        'expected' => 'Expected Arrival',
        'place_order' => 'Place Order',
        'secure_note' => 'Secure Note',
        'search_maps' => 'Search for city, street, or landmark...',
        'map_info' => 'Geser pin atau klik pada peta untuk menentukan alamat Anda.',
        'confirm_loc' => 'Confirm Location',
        'loc_not_found' => 'Alamat tidak ditemukan / Location not found.',
        'loc_confirmed' => 'Lokasi dikonfirmasi! Alamat telah diperbarui berdasarkan titik koordinat.'
    ];
@endphp
@extends('layouts.shop')
@section('title', $lang['title'])

@push('styles')
    <style>
        /* Checkout Stepper */
        .order-stepper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 48px;
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 800;
            color: var(--muted);
            opacity: 0.5;
        }
        .step.active {
            color: var(--primary);
            opacity: 1;
        }
        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--bg);
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        .step.active .step-num {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        .step-line {
            width: 40px;
            height: 2px;
            background: var(--border);
        }

        .checkout-wrap {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 32px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 60px;
        }

        .checkout-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 32px;
            /* Very Rounded */
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-fine);
            transition: var(--transition);
        }

        .checkout-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .checkout-card-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 1.5px solid var(--border);
            border-radius: 18px;
            /* Rounded inputs */
            font-size: 14px;
            outline: none;
            transition: var(--transition);
            font-family: inherit;
            background: var(--bg);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .payment-option {
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 18px 20px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-option:hover {
            border-color: var(--primary);
            background: var(--bg);
        }

        .payment-option.selected {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .payment-option input[type=radio] {
            accent-color: var(--primary);
            width: 20px;
            height: 20px;
            margin-left: auto;
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: var(--shadow-sm);
        }

        .payment-label {
            font-size: 15px;
            font-weight: 700;
        }

        .payment-sub {
            font-size: 13px;
            color: var(--muted);
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }

        .order-item:last-child {
            border: none;
        }

        .order-img {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .order-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-name {
            font-size: 14px;
            font-weight: 700;
        }

        .order-sub {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        .qty-adj {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
        }

        .qty-adj button {
            width: 28px;
            height: 28px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .qty-adj button:hover {
            border-color: var(--primary);
        }

        .qty-adj span {
            min-width: 24px;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 14px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 16px 0 8px;
            font-size: 20px;
            font-weight: 900;
            border-top: 2px solid var(--border);
            margin-top: 12px;
            color: var(--text);
        }

        .total-row span:last-child {
            color: var(--text);
        }

        .place-btn {
            width: 100%;
            background: var(--text);
            color: #fff;
            border: none;
            padding: 18px;
            border-radius: 18px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: var(--transition);
            margin-top: 24px;
        }

        .place-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(60, 200, 60, 0.2);
        }

        .place-btn:active {
            transform: scale(0.98);
        }

        .secure-note {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* MAP MODAL */
        #map-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .map-picker-container {
            background: white;
            width: 90%;
            max-width: 800px;
            height: 600px;
            border-radius: 32px;
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        #map-canvas {
            flex: 1;
        }

        .map-footer {
            padding: 24px;
            background: #fff;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-confirm-loc {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-maps-trigger {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            transition: var(--transition);
        }

        .btn-maps-trigger:hover {
            background: var(--primary);
            color: white;
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    </style>
@endpush

@section('content')
    <div style="padding:40px 60px 8px; text-align: center;">
        <h1 style="font-size:48px; font-weight:950; color: var(--text); letter-spacing: -1.5px; line-height: 1.1; margin-bottom: 32px;">
            {{ $lang['heading'] }}
        </h1>
        
        <div class="order-stepper">
            <div class="step active">
                <div class="step-num"><i class="fas fa-check"></i></div> {{ $lang['bag'] }}
            </div>
            <div class="step-line" style="background: var(--primary);"></div>
            <div class="step active">
                <div class="step-num">2</div> {{ $lang['checkout'] }}
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-num">3</div> {{ $lang['confirm'] }}
            </div>
        </div>
    </div>

    <form action="{{ route('shop.checkout.post') }}" method="POST">
        @csrf
        <div class="checkout-wrap">
            <div>
                <!-- Shipping Info -->
                <div class="premium-card" style="padding: 40px; margin-bottom: 32px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:40px;">
                        <div class="checkout-card-title"
                            style="margin-bottom:0; font-size: 20px; font-weight: 950; letter-spacing: -0.5px;">
                            <i class="fas fa-truck-fast" style="color: var(--primary);"></i>
                            {{ $lang['shipping_info'] }}
                        </div>
                        <button type="button" class="btn-premium btn-premium-outline" onclick="openMapPicker()"
                            style="padding: 10px 20px; font-size: 13px; border-radius: 20px;">
                            <i class="fas fa-map-marker-alt"></i> {{ $lang['pick_maps'] }}
                        </button>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">{{ $lang['first_name'] }}</label>
                            <input name="first_name" type="text" class="form-control" placeholder="John" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ $lang['last_name'] }}</label>
                            <input name="last_name" type="text" class="form-control" placeholder="Doe" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ $lang['address'] }}</label>
                        <input name="address" id="address_input" type="text" class="form-control"
                            placeholder="123 Matcha Street" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">{{ $lang['city'] }}</label>
                            <input name="city" type="text" class="form-control" placeholder="Kyoto" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ $lang['postal_code'] }}</label>
                            <input name="postal_code" type="text" class="form-control" placeholder="604-8091" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">{{ $lang['email'] }}</label>
                            <input name="email" type="email" class="form-control" placeholder="your@email.com" required
                                value="{{ auth()->user()->email ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ $lang['phone'] }}</label>
                            <input name="phone" type="tel" class="form-control" placeholder="+1 90-1234-5678">
                        </div>
                    </div>

                    <!-- Gift Option -->
                    <div style="margin-top: 32px; padding: 24px; background: #fff9f0; border-radius: 20px; border: 1px solid #fee2e2; display: flex; align-items: center; gap: 20px;">
                        <input type="checkbox" id="is_gift" name="is_gift" style="width: 24px; height: 24px; accent-color: #f97316;">
                        <div style="flex: 1;">
                            <label for="is_gift" style="font-weight: 800; color: #9a3412; cursor: pointer;">{{ $lang['make_gift'] }}</label>
                            <p style="font-size: 11px; color: #c2410c; font-weight: 600;">{{ $lang['gift_desc'] }}</p>
                        </div>
                        <div style="font-size: 24px;">🎁</div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="premium-card" style="padding: 40px;">
                    <div class="checkout-card-title"
                        style="font-size: 20px; font-weight: 950; letter-spacing: -0.5px; margin-bottom: 32px;">
                        <i class="fas fa-credit-card" style="color: var(--primary);"></i> {{ $lang['payment_method'] }}
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                        <label class="payment-option selected" id="opt-credit">
                            <div class="payment-icon"><i class="fas fa-credit-card"></i></div>
                            <div>
                                <div class="payment-label">{{ $lang['credit_card'] }}</div>
                                <div class="payment-sub">Visa, Mastercard, AMEX</div>
                            </div>
                            <input type="radio" name="payment_method" value="credit_card" checked
                                onchange="selectPayment(this, 'opt-credit')">
                        </label>
                        <label class="payment-option" id="opt-bank">
                            <div class="payment-icon"><i class="fas fa-university"></i></div>
                            <div>
                                <div class="payment-label">{{ $lang['bank_transfer'] }}</div>
                                <div class="payment-sub">{{ $lang['direct_wire'] }}</div>
                            </div>
                            <input type="radio" name="payment_method" value="bank_transfer"
                                onchange="selectPayment(this, 'opt-bank')">
                        </label>
                        <label class="payment-option" id="opt-wallet">
                            <div class="payment-icon"><i class="fas fa-wallet"></i></div>
                            <div>
                                <div class="payment-label">{{ $lang['e_wallet'] }}</div>
                                <div class="payment-sub">PayPal, Apple Pay, Google Pay</div>
                            </div>
                            <input type="radio" name="payment_method" value="e_wallet"
                                onchange="selectPayment(this, 'opt-wallet')">
                        </label>
                    </div>

                    <div id="card-fields"
                        style="margin-top:32px; padding: 24px; background: #f8fafc; border-radius: 20px; border: 1px solid #e2e8f0;">
                        <div class="form-group">
                            <label class="form-label">{{ $lang['card_no'] }}</label>
                            <input type="text" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">{{ $lang['expiry'] }}</label>
                                <input type="text" class="form-control" placeholder="MM/YY">
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ $lang['cvv'] }}</label>
                                <input type="text" class="form-control" placeholder="***" maxlength="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div style="position: sticky; top: 100px;">
                <div class="premium-card"
                    style="padding: 40px; border: 2px solid var(--text); box-shadow: 0 40px 80px rgba(0,0,0,0.12);">
                    <div class="checkout-card-title"
                        style="margin-bottom:32px; font-size: 20px; font-weight: 950; letter-spacing: -0.5px;">
                        <i class="fas fa-receipt" style="color: var(--primary);"></i> {{ $lang['order_items'] }}
                    </div>

                    <div style="max-height: 300px; overflow-y: auto; margin-bottom: 32px; padding-right: 8px;">
                        @foreach($cart as $item)
                            <div class="order-item">
                                <div class="order-img">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="">
                                    @else 🍵 @endif
                                </div>
                                <div style="flex:1;">
                                    <div class="order-name" style="font-weight: 800;">{{ $item['name'] }}</div>
                                    <div class="order-sub">{{ $item['quantity'] }} x @currency($item['price'])</div>
                                </div>
                                <div style="font-size:16px; font-weight:950; color: var(--text);">
                                    @currency($item['price'] * $item['quantity'])</div>
                            </div>
                        @endforeach
                    </div>

                    <div
                        style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 32px; padding-bottom: 32px; border-bottom: 1px solid var(--border);">
                        <div class="summary-row" style="padding: 0;">
                            <span style="color:var(--muted); font-weight: 700;">{{ $lang['subtotal'] }}</span>
                            <span style="font-weight: 900; color: var(--text);">@currency($subtotal)</span>
                        </div>
                        <div class="summary-row" style="padding: 0;">
                            <span style="color:var(--muted); font-weight: 700;">{{ $lang['shipping'] }}</span>
                            <span
                                style="font-weight: 900; color: #10b981;">{{ $shipping == 0 ? __('FREE') : \App\Providers\AppServiceProvider::formatCurrency($shipping) }}</span>
                        </div>
                        <div class="summary-row" style="padding: 0;">
                            <span style="color:var(--muted); font-weight: 700;">{{ $lang['tax'] }}</span>
                            <span style="font-weight: 900; color: var(--text);">@currency($tax)</span>
                        </div>
                    </div>

                    <!-- Delivery Date Estimation -->
                    <div style="background: var(--primary-light); padding: 20px; border-radius: 20px; margin-bottom: 32px;">
                        <div style="font-size: 11px; font-weight: 900; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">{{ $lang['expected'] }}</div>
                        <div style="font-size: 18px; font-weight: 950; color: var(--text);">{{ now()->addDays(3)->format('D, M d') }} – {{ now()->addDays(5)->format('D, M d') }}</div>
                        <div style="font-size: 11px; color: var(--primary); font-weight: 700; margin-top: 4px;"><i class="fas fa-bolt"></i> Order now to receive by next week.</div>
                    </div>

                    <div class="total-row" style="border: none; margin: 0 0 40px; padding: 0;">
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <span
                                style="font-size: 13px; font-weight: 800; color: var(--muted); text-transform: uppercase;">{{ $lang['grand_total'] }}</span>
                            <span style="font-size: 40px; font-weight: 950; letter-spacing: -2px;">@currency($total)</span>
                        </div>
                        <div
                            style="width: 56px; height: 56px; background: var(--primary-light); border-radius: 16px; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                            <i class="fas fa-award"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-premium btn-premium-primary"
                        style="width: 100%; height: 72px; font-size: 18px; border-radius: 20px; background: var(--text);">
                        {{ $lang['place_order'] }} <i class="fas fa-arrow-right" style="margin-left: 12px;"></i>
                    </button>

                    <div class="secure-note" style="font-weight: 700; margin-top: 24px;">
                        <i class="fas fa-shield-halved" style="color: var(--primary);"></i> {{ $lang['secure_note'] }}
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Map Modal -->
    <div id="map-modal">
        <div class="map-picker-container">
            <div
                style="padding:24px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border);">
                <h3 style="font-size:18px; font-weight:800;">📍 {{ $lang['pick_maps'] }}</h3>
                <button type="button" onclick="closeMapPicker()"
                    style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
            </div>
            <div
                style="padding: 16px 24px; border-bottom: 1px solid var(--border); display: flex; gap: 12px; background: #f8fafc;">
                <input type="text" id="map-search-input" class="form-control"
                    placeholder="{{ $lang['search_maps'] }}"
                    style="margin: 0; border-radius: 12px; padding: 12px 16px;"
                    onkeypress="if(event.key === 'Enter') { event.preventDefault(); searchLocation(); }">
                <button type="button" class="btn-premium" onclick="searchLocation()"
                    style="border-radius: 12px; padding: 0 24px; border:none; background:var(--primary); color:#fff; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div id="map-canvas"></div>
            <div class="map-footer">
                <div style="font-size:13px; color:var(--muted); max-width:400px;">
                    <i class="fas fa-info-circle"></i>
                    {{ $lang['map_info'] }}
                </div>
                <button type="button" class="btn-confirm-loc"
                    onclick="confirmLocation()">{{ $lang['confirm_loc'] }}</button>
            </div>
        </div>
    </div>

    <script>
        let map, marker;
        function openMapPicker() {
            document.getElementById('map-modal').style.display = 'flex';
            const navbar = document.querySelector('.navbar-floating');
            if (navbar) navbar.style.bottom = '-100px'; // Animate floating bar down

            if (!map) {
                map = L.map('map-canvas').setView([-6.200000, 106.816666], 13); // Default Jakarta
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
                marker = L.marker([-6.200000, 106.816666], { draggable: true }).addTo(map);
                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                });
            }
            setTimeout(() => { map.invalidateSize(); }, 200);
        }

        function closeMapPicker() {
            document.getElementById('map-modal').style.display = 'none';
            const navbar = document.querySelector('.navbar-floating');
            if (navbar) navbar.style.bottom = '32px'; // Restore floating bar
        }

        async function searchLocation() {
            const query = document.getElementById('map-search-input').value;
            if (!query) return;

            const btn = document.querySelector('.btn-premium i.fa-search');
            btn.className = 'fas fa-spinner fa-spin';

            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
                const data = await res.json();
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    map.setView([lat, lon], 15);
                    marker.setLatLng([lat, lon]);
                } else {
                    alert("{{ $lang['loc_not_found'] }}");
                }
            } catch (err) {
                console.error(err);
            } finally {
                btn.className = 'fas fa-search';
            }
        }

        function confirmLocation() {
            const pos = marker.getLatLng();

            const btn = document.querySelector('.btn-confirm-loc');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            // Reverse geocode to get actual address
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.lat}&lon=${pos.lng}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.display_name) {
                        document.getElementById('address_input').value = data.display_name;
                    } else {
                        document.getElementById('address_input').value = `📍 Selected Location (${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)})`;
                    }
                    closeMapPicker();
                    alert("{{ $lang['loc_confirmed'] }}");
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('address_input').value = `📍 Selected Location (${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)})`;
                    closeMapPicker();
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                });
        }

        function selectPayment(radio, id) {
            document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
            document.getElementById(id).classList.add('selected');
            document.getElementById('card-fields').style.display = id === 'opt-credit' ? 'block' : 'none';
        }
    </script>
@endsection