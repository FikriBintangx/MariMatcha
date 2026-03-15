@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number)

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <div class="flex items-center gap-8 text-sm text-muted font-bold mb-8">
                <a href="{{ route('admin.orders.index') }}" style="color: inherit; text-decoration: none;">ORDERS</a>
                <span>/</span>
                <span class="text-primary">#{{ $order->order_number }}</span>
            </div>
            <div class="flex items-center gap-16">
                <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Order #{{ $order->order_number }}</h1>
                @php
                    $statusClass = match($order->status) {
                        'completed' => 'badge-success',
                        'processing' => 'badge-warning',
                        'shipped' => 'badge-info',
                        'cancelled' => 'badge-danger',
                        default => 'badge-info'
                    };
                @endphp
                <span class="badge {{ $statusClass }}" style="font-size: 11px; padding: 6px 14px;">{{ strtoupper($order->status) }}</span>
            </div>
            <p class="text-muted" style="font-size: 14px; font-weight: 500; margin-top: 4px;">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <div class="flex gap-12">
            <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-outline" target="_blank"><i class="fas fa-file-invoice"></i> Cetak Invoice</a>
            <div style="position: relative; display: inline-block;">
                <button onclick="document.getElementById('statusDropdown').classList.toggle('hidden')" class="btn btn-primary" style="background: var(--primary); border: none;">
                    Update Status <i class="fas fa-chevron-down ml-8" style="font-size: 10px;"></i>
                </button>
                <div id="statusDropdown" class="hidden absolute right-0 mt-8 py-8 card z-[60] shadow-2xl border border-slate-100" style="width: 200px; border-radius: 12px; transform-origin: top right;   animation: fadeInDown 0.2s ease-out;">
                    @foreach(['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $s)
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="status" value="{{ $s }}">
                            <button type="submit" class="w-full text-left px-16 py-12 font-bold text-xs hover:bg-matcha-50 transition-colors {{ $order->status === $s ? 'text-primary bg-matcha-50/50' : 'text-slate-600' }}" style="border-radius:0; border:none; border-bottom:1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                                {{ strtoupper($s) }}
                                @if($order->status === $s) <i class="fas fa-check"></i> @endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
        <!-- Left Side: Items & Logistics -->
        <div class="flex flex-col gap-32">
            <!-- Order Items Table -->
            <div class="card overflow-hidden">
                <div class="p-20 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
                    <h3 style="font-size: 16px; font-weight: 800;">Daftar Produk</h3>
                    <span class="text-xs font-bold text-muted">{{ $order->items->count() }} Items</span>
                </div>
                <div class="table-container">
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th style="text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-12">
                                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #F8FAF9; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 18px;">🍵</div>
                                            <div>
                                                <div style="font-weight: 800; font-size: 14px;">{{ $item->product_name }}</div>
                                                <div class="text-xs text-muted font-bold">{{ $item->product_sku }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>@currency($item->price)</td>
                                    <td><span style="font-weight: 800;">x{{ $item->quantity }}</span></td>
                                    <td style="text-align: right;"><span style="font-weight: 800; color: var(--text-main);">@currency($item->subtotal)</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-24 border-top" style="background: #FAFBFA;">
                    <div class="flex flex-col gap-12" style="max-width: 300px; margin-left: auto;">
                        <div class="flex justify-between text-sm">
                            <span class="text-muted font-bold">Subtotal</span>
                            <span class="font-bold">@currency($order->subtotal)</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-muted font-bold">Pengiriman</span>
                            <span class="font-bold">@currency($order->shipping_cost)</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-muted font-bold">Pajak (8%)</span>
                            <span class="font-bold">@currency($order->tax)</span>
                        </div>
                        @if($order->discount > 0)
                        <div class="flex justify-between text-sm text-success">
                            <span class="font-bold">Potongan Diskon</span>
                            <span class="font-bold">-@currency($order->discount)</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center pt-12 border-top">
                            <span class="font-black" style="font-size: 16px;">Total Keseluruhan</span>
                            <span class="font-black text-primary" style="font-size: 20px;">@currency($order->total)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping & Payment Details -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="card p-24">
                    <div class="flex items-center gap-10 mb-20 text-muted">
                        <i class="fas fa-truck" style="font-size: 14px;"></i>
                        <h3 style="font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Logistik Pengiriman</h3>
                    </div>
                    <div style="font-weight: 800; font-size: 15px; margin-bottom: 4px;">{{ $order->customer_name }}</div>
                    <div class="text-sm text-muted font-medium mb-16" style="line-height: 1.6;">
                        {{ $order->shipping_address }}<br>
                        {{ $order->city }}, {{ $order->postal_code }}
                    </div>
                    <div class="p-12 rounded-xl" style="background: var(--bg); border: 1px solid var(--border);">
                        <div class="text-xs text-muted font-bold mb-4">Metode Pengiriman</div>
                        <div class="font-black text-sm">{{ $order->shipping_method }}</div>
                    </div>
                </div>
                <div class="card p-24">
                    <div class="flex items-center gap-10 mb-20 text-muted">
                        <i class="fas fa-credit-card" style="font-size: 14px;"></i>
                        <h3 style="font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Informasi Pembayaran</h3>
                    </div>
                    <div class="flex items-center justify-between mb-16">
                        <div style="font-weight: 800; font-size: 15px;">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</div>
                        <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}" style="font-size: 10px;">{{ strtoupper($order->payment_status) }}</span>
                    </div>
                    @if($order->payment_status !== 'paid')
                        <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-full" style="justify-content: center; padding: 12px;">Confirm Payment</button>
                        </form>
                    @else
                        <div class="p-16 rounded-xl text-center" style="background: rgba(46, 125, 50, 0.05); border: 1px solid rgba(46, 125, 50, 0.1);">
                            <i class="fas fa-check-circle text-primary mb-8" style="font-size: 24px;"></i>
                            <div class="text-xs font-black text-primary">AUTHORIZED & VERIFIED</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Side: Customer & Internal -->
        <div class="flex flex-col gap-32">
            <!-- Customer Summary -->
            <div class="card p-24">
                <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 20px;">Profil Pelanggan</h3>
                <div class="flex items-center gap-16 mb-20">
                    <div class="user-avatar" style="width: 56px; height: 56px; font-size: 20px; box-shadow: var(--shadow-sm);">{{ strtoupper(substr($order->customer_name, 0, 1)) }}</div>
                    <div>
                        <div style="font-weight: 800; font-size: 16px;">{{ $order->customer_name }}</div>
                        <div class="text-xs text-muted font-bold">PELANGGAN SEJAK {{ $order->created_at->format('Y') }}</div>
                    </div>
                </div>
                <div class="flex flex-col gap-12">
                    <div class="flex items-center gap-10 text-sm font-bold text-muted">
                        <i class="fas fa-envelope w-16"></i> {{ $order->customer_email }}
                    </div>
                    <div class="flex items-center gap-10 text-sm font-bold text-muted">
                        <i class="fas fa-phone w-16"></i> {{ $order->customer_phone ?? 'N/A' }}
                    </div>
                </div>
                <div class="mt-20 flex gap-8">
                    <a href="mailto:{{ $order->customer_email }}" class="btn btn-outline flex-1" style="justify-content: center; font-size: 12px;">Email Customer</a>
                    @if($order->customer)
                        <a href="{{ route('admin.customers.show', $order->customer) }}" class="btn btn-outline" style="width: 36px; padding: 0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-external-link-alt"></i></a>
                    @endif
                </div>
            </div>

            <!-- Notes Section -->
            <div class="card p-24">
                <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 20px;">Catatan Internal</h3>
                <form action="{{ route('admin.orders.updateNotes', $order) }}" method="POST">
                    @csrf
                    <textarea name="notes" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; min-height: 120px; font-size: 13px;" placeholder="Tambahkan catatan privat untuk tim...">{{ $order->notes }}</textarea>
                    <button type="submit" class="btn btn-outline w-full mt-12 hover:bg-primary hover:text-white transition-all" style="font-size: 12px; font-weight: 800; border: none; background: var(--bg);">Simpan Catatan</button>
                </form>
            </div>

            <!-- Danger Zone -->
            @if(in_array($order->status, ['pending', 'processing']))
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Aksi ini tidak dapat dibatalkan.')">
                    @csrf
                    <button type="submit" class="p-16 rounded-xl border-dashed border-2 border-red-100 text-red-500 font-black text-xs w-full hover:bg-red-50 transition-colors uppercase tracking-widest">
                        <i class="fas fa-times-circle mr-8"></i> Batalkan Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection