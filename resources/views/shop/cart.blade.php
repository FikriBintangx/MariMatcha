
@php
    $lang = app()->getLocale() == 'id' ? [
        'title' => 'Keranjang Belanja — MariMatcha',
        'heading' => 'Bag Belanja Saya',
        'bag' => 'Isi Bag',
        'checkout' => 'Pembayaran',
        'confirm' => 'Konfirmasi',
        'empty_title' => 'Bag Anda berbisik minta matcha',
        'empty_desc' => 'Jelajahi koleksi pilihan teh ceremonial grade kami dan temukan campuran sempurna untuk memulai ritual Anda.',
        'start_exploring' => 'Mulai Menjelajah',
        'premium_collection' => 'Koleksi Premium',
        'remove_item' => 'Hapus Item',
        'perfect_match' => 'Pasangan Sempurna',
        'essential_addons' => 'Tambahan Penting',
        'order_summary' => 'Ringkasan Pesanan',
        'items' => 'Item',
        'subtotal' => 'Total Sementara',
        'shipping' => 'Ritual Pengiriman',
        'tax' => 'Est. Pajak',
        'free' => 'GRATIS',
        'grand_total' => 'Total Keseluruhan',
        'proceed_to_ritual' => 'Lanjut ke Ritual',
        'secure_encryption' => 'Enkripsi Keamanan SSL'
    ] : [
        'title' => 'Your Cart — MariMatcha',
        'heading' => 'My Shopping Bag',
        'bag' => 'Bag',
        'checkout' => 'Checkout',
        'confirm' => 'Confirm',
        'empty_title' => 'Your bag is whispering for matcha',
        'empty_desc' => 'Explore our curated collection of ceremonial grade teas and find your perfect blend to start your ritual.',
        'start_exploring' => 'Start Exploring',
        'premium_collection' => 'Premium Collection',
        'remove_item' => 'Remove Item',
        'perfect_match' => 'Perfect Matches',
        'essential_addons' => 'Essential Add-ons',
        'order_summary' => 'Order Summary',
        'items' => 'Items',
        'subtotal' => 'Subtotal',
        'shipping' => 'Shipping Ritual',
        'tax' => 'Tax Est.',
        'free' => 'FREE',
        'grand_total' => 'Grand Total',
        'proceed_to_ritual' => 'Proceed to Ritual',
        'secure_encryption' => 'SSL Secure Encryption'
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

        .cart-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .cart-table th {
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 0;
            border-bottom: 2px solid var(--border);
        }

        .qty-control {
            display: flex;
            align-items: center;
            background: var(--bg);
            border-radius: 14px;
            padding: 4px;
            width: fit-content;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            background: white;
            border-radius: 10px;
            border: 1px solid var(--border);
            cursor: pointer;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .qty-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .qty-val {
            min-width: 40px;
            text-align: center;
            font-size: 15px;
            font-weight: 800;
        }

        .cart-total {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--card-radius);
            --sidebar-bg: #eff6ef;
            padding: 32px;
            max-width: 400px;
            margin-left: auto;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 100px;
        }
    </style>
@endpush

@section('content')
    <div class="cart-wrap" style="max-width: 1200px;">
        <div style="margin-bottom: 56px; text-align: center;">
            <h1 style="font-size: 48px; font-weight: 950; color: var(--text); letter-spacing: -1.5px; margin-bottom: 32px;">
                {{ $lang['heading'] }}</h1>
            
            <div class="order-stepper">
                <div class="step active">
                    <div class="step-num">1</div> {{ $lang['bag'] }}
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-num">2</div> {{ $lang['checkout'] }}
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-num">3</div> {{ $lang['confirm'] }}
                </div>
            </div>
        </div>

        @if(empty($cart))
            <div class="premium-card"
                style="padding: 120px 40px; text-align:center; box-shadow: var(--shadow-fine);">
                <div style="font-size:100px; margin-bottom:40px; animation: floating 3s ease-in-out infinite;">🍵</div>
                <h2 style="font-size:32px; font-weight:950; color: var(--text); margin-bottom:20px;">{{ $lang['empty_title'] }}</h2>
                <p
                    style="color:var(--muted); font-size: 18px; margin-bottom:48px; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.6; font-weight: 500;">
                    {{ $lang['empty_desc'] }}</p>
                <a href="{{ route('shop.index') }}" class="btn-premium btn-bounce"
                    style="padding: 24px 64px; background: var(--primary); border-radius: 24px; font-size: 18px;">
                    {{ $lang['start_exploring'] }} <i class="fas fa-leaf" style="margin-left: 12px;"></i>
                </a>
            </div>
        @else
            <div style="display: grid; grid-template-columns: 1fr 400px; gap: 64px; align-items: start;">
                <!-- Items Column -->
                <div style="display: flex; flex-direction: column; gap: 32px;">
                    @foreach($cart as $productId => $item)
                        <div class="premium-card cart-item-card" data-id="{{ $productId }}"
                            style="padding: 32px; display: flex; align-items: center; gap: 32px;">
                            <div
                                style="width: 140px; height: 140px; background: var(--primary-light); border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 56px; overflow: hidden; flex-shrink: 0; border: 1px solid rgba(60,200,60,0.1);">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                        style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    🍵
                                @endif
                            </div>

                            <div style="flex: 1;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                    <div>
                                        <div
                                            style="font-size: 13px; font-weight: 950; color: var(--primary); text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px;">
                                            {{ $lang['premium_collection'] }}</div>
                                        <h3 style="font-size: 22px; font-weight: 950; color: var(--text); letter-spacing: -0.5px;">{{ $item['name'] }}</h3>
                                    </div>
                                    <form action="{{ route('shop.cart.remove', $productId) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon" title="{{ $lang['remove_item'] }}"
                                            style="width: 44px; height: 44px; background: #fff1f2; border: 1px solid #ffe4e6; color: #f43f5e;">
                                            <i class="fas fa-times" style="font-size: 18px;"></i>
                                        </button>
                                    </form>
                                </div>

                                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 24px;">
                                    <div style="font-size: 20px; font-weight: 950; color: var(--text);">@currency($item['price'])
                                    </div>

                                    <div
                                        style="display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 18px; padding: 6px;">
                                        <button onclick="updateQty('{{ $productId }}', {{ $item['quantity'] - 1 }}, this)"
                                            class="qty-btn"
                                            style="width: 40px; height: 40px; border: none; background: white; border-radius: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-weight: 900; font-size: 18px; cursor: pointer;">−</button>
                                        <span class="qty-val"
                                            style="min-width: 50px; text-align: center; font-weight: 950; font-size: 18px; color: var(--text);">{{ $item['quantity'] }}</span>
                                        <button onclick="updateQty('{{ $productId }}', {{ $item['quantity'] + 1 }}, this)"
                                            class="qty-btn"
                                            style="width: 40px; height: 40px; border: none; background: white; border-radius: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-weight: 900; font-size: 18px; cursor: pointer;">+</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Loading Overlay -->
                            <div class="item-loader"
                                style="position: absolute; inset: 0; background: rgba(255,255,255,0.7); display: none; align-items: center; justify-content: center; z-index: 10; backdrop-filter: blur(4px);">
                                <i class="fas fa-circle-notch fa-spin" style="font-size: 32px; color: var(--primary);"></i>
                            </div>
                        </div>
                    @endforeach

                    <!-- Perfect Match (Upsell) -->
                    <div style="margin-top: 48px; padding: 40px; background: #f0f7f7; border-radius: 40px; border: 1px dashed var(--primary);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                            <h4 style="font-size: 20px; font-weight: 950; color: var(--text);">{{ $lang['perfect_match'] }}</h4>
                            <span style="font-size: 12px; font-weight: 800; color: var(--primary); text-transform: uppercase;">{{ $lang['essential_addons'] }}</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div style="background: white; padding: 20px; border-radius: 24px; display: flex; align-items: center; gap: 20px; box-shadow: var(--shadow-sm);">
                                <div style="width: 60px; height: 60px; background: var(--bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">🎋</div>
                                <div style="flex: 1;">
                                    <div style="font-size: 14px; font-weight: 800;">Bamboo Whisk</div>
                                    <div style="font-size: 12px; font-weight: 700; color: var(--primary);">@currency(12.00)</div>
                                </div>
                                <button class="btn-premium btn-bounce" 
                                    onclick="handleAddToCart(this, '{{ route('shop.cart.add', 1) }}', 'Bamboo Whisk')"
                                    style="padding: 8px 16px; font-size: 11px; background: var(--primary); border-radius: 12px;">Add</button>
                            </div>
                            <div style="background: white; padding: 20px; border-radius: 24px; display: flex; align-items: center; gap: 20px; box-shadow: var(--shadow-sm);">
                                <div style="width: 60px; height: 60px; background: var(--bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">🥣</div>
                                <div style="flex: 1;">
                                    <div style="font-size: 14px; font-weight: 800;">Ceramic Bowl</div>
                                    <div style="font-size: 12px; font-weight: 700; color: var(--primary);">@currency(24.00)</div>
                                </div>
                                <button class="btn-premium btn-bounce" 
                                    onclick="handleAddToCart(this, '{{ route('shop.cart.add', 2) }}', 'Ceramic Bowl')"
                                    style="padding: 8px 16px; font-size: 11px; background: var(--primary); border-radius: 12px;">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div style="position: sticky; top: 100px;">
                    <div class="cart-total">
                        <h3
                            style="font-size: 24px; font-weight: 950; color: var(--text); margin-bottom: 40px; display: flex; align-items: center; justify-content: space-between;">
                            {{ $lang['order_summary'] }} 
                            <span style="font-size: 14px; background: var(--bg); padding: 6px 12px; border-radius: 10px; border: 1px solid var(--border);">{{ count($cart) }} {{ $lang['items'] }}</span>
                        </h3>

                        <div style="display: flex; flex-direction: column; gap: 24px; margin-bottom: 40px; border-bottom: 1px solid var(--border); padding-bottom: 40px;">
                            <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--muted);">
                                <span>{{ $lang['subtotal'] }}</span>
                                <span class="summary-subtotal" style="color: var(--text); font-weight: 950;">@currency($subtotal)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--muted);">
                                <span>{{ $lang['shipping'] }}</span>
                                <span class="summary-shipping" style="{{ $shipping == 0 ? 'color: #10b981;' : 'color: var(--text);' }} font-weight: 950;">
                                    {{ $shipping == 0 ? __('FREE') : \App\Providers\AppServiceProvider::formatCurrency($shipping) }}
                                </span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--muted);">
                                <span>{{ $lang['tax'] }}</span>
                                <span class="summary-tax" style="color: var(--text); font-weight: 950;">@currency($tax)</span>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 48px;">
                            <div>
                                <div style="font-size: 13px; font-weight: 900; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">
                                    {{ $lang['grand_total'] }}</div>
                                <div class="summary-total" style="font-size: 40px; font-weight: 950; color: var(--text); letter-spacing: -2px;">
                                    @currency($total)</div>
                            </div>
                            <div style="width: 64px; height: 64px; background: var(--primary-light); border-radius: 20px; color: var(--primary); font-size: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-check-double"></i>
                            </div>
                        </div>

                        <a href="{{ route('shop.checkout') }}" class="btn-premium btn-premium-primary"
                            style="width: 100%; height: 72px; font-size: 18px; gap: 16px; border-radius: 24px; background: var(--text); box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
                            {{ $lang['proceed_to_ritual'] }} <i class="fas fa-arrow-right"></i>
                        </a>

                        <div style="margin-top: 40px; display: flex; align-items: center; justify-content: center; gap: 24px; font-size: 24px; color: var(--muted); opacity: 0.4;">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-apple-pay"></i>
                            <i class="fab fa-cc-paypal"></i>
                        </div>
                    </div>

                    <div style="margin-top: 32px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 12px; color: var(--muted); font-size: 14px; font-weight: 700;">
                        <i class="fas fa-shield-alt" style="color: var(--primary);"></i> {{ $lang['secure_encryption'] }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        async function updateQty(productId, newQty, btn) {
            if (newQty < 1) return;

            // Show item loader
            const card = document.querySelector(`[data-id="${productId}"]`);
            const loader = card.querySelector('.item-loader');
            loader.style.display = 'flex';

            try {
                const response = await fetch(`/cart/update/${productId}`, {
                    method: 'POST',
                    body: JSON.stringify({ quantity: newQty }),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    // Update the quantity display
                    card.querySelector('.qty-val').innerText = newQty;

                    // Update summary totals
                    document.querySelector('.summary-subtotal').innerText = data.subtotal;
                    document.querySelector('.summary-shipping').innerText = data.shipping;
                    document.querySelector('.summary-tax').innerText = data.tax;
                    document.querySelector('.summary-total').innerText = data.total;

                    // Update header cart badge
                    const badge = document.querySelector('.cart-badge');
                    if (badge) badge.innerText = data.cartCount;

                    // Refresh quantity buttons onclick to prevent stale values
                    const btns = card.querySelectorAll('.qty-btn');
                    btns[0].setAttribute('onclick', `updateQty('${productId}', ${newQty - 1}, this)`);
                    btns[1].setAttribute('onclick', `updateQty('${productId}', ${newQty + 1}, this)`);

                    // Visual feedback
                    card.style.borderColor = 'var(--primary)';
                    setTimeout(() => card.style.borderColor = 'var(--border)', 600);
                }
            } catch (err) {
                console.error('Update failed:', err);
            } finally {
                loader.style.display = 'none';
            }
        }
    </script>
@endpush