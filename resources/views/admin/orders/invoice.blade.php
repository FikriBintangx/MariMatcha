<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; font-size: 13px; color: #1a1a1a; padding: 40px; }
        .header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 40px; border-bottom: 2px solid #3CC83C; padding-bottom: 20px; }
        .logo { font-size: 22px; font-weight: 800; color: #3CC83C; }
        .logo span { color: #1a1a1a; }
        .invoice-title { font-size: 28px; font-weight: 700; text-align: right; }
        .invoice-num { font-size: 14px; color: #6b7280; }
        .meta-section { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .meta-box h4 { font-size: 11px; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th { background: #f9fafb; text-align: left; padding: 10px 14px; font-size: 11px; text-transform: uppercase; color: #6b7280; letter-spacing: 0.4px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; }
        .total-section { width: 300px; margin-left: auto; }
        .total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px; }
        .grand-total { display: flex; justify-content: space-between; padding: 10px 0; font-size: 17px; font-weight: 700; border-top: 2px solid #3CC83C; margin-top: 4px; color: #3CC83C; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 12px; text-align: center; }
        @media print { body { padding: 20px; } .no-print { display: none; } }
    </style>
</head>
<body>

<div class="no-print" style="margin-bottom:20px;">
    <button onclick="window.print()" style="background:#3CC83C;color:#fff;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;">🖨 Print Invoice</button>
    <a href="{{ route('admin.orders.show', $order) }}" style="margin-left:12px;font-size:13px;color:#6b7280;text-decoration:none;">← Back to Order</a>
</div>

<div class="header">
    <div>
        <div class="logo">🍵 MariMatcha<span> Tea Co.</span></div>
        <div style="color:#6b7280;margin-top:4px;font-size:12px;">
            21 Burns District, Tokyo, Japan<br>
            hello@marimatcha.com
        </div>
    </div>
    <div>
        <div class="invoice-title">INVOICE</div>
        <div class="invoice-num">#{{ $order->order_number }}</div>
        <div style="color:#6b7280;font-size:12px;margin-top:4px;">Date: {{ $order->created_at->format('M d, Y') }}</div>
    </div>
</div>

<div class="meta-section">
    <div class="meta-box">
        <h4>Bill To</h4>
        <strong>{{ $order->customer_name }}</strong><br>
        {{ $order->customer_email }}<br>
        {{ $order->customer_phone }}
    </div>
    <div class="meta-box">
        <h4>Ship To</h4>
        {{ $order->shipping_address }}<br>
        {{ $order->city }}, {{ $order->postal_code }}
    </div>
    <div class="meta-box">
        <h4>Payment</h4>
        <strong>{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</strong><br>
        Status: <span style="color:{{ $order->payment_status === 'paid' ? '#16a34a' : '#b45309' }}">{{ ucfirst($order->payment_status) }}</span><br>
        @if($order->paid_at)Due: {{ $order->paid_at->format('M d, Y') }}@endif
    </div>
</div>

<div class="map-preview no-print" style="margin-bottom: 30px; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; height: 180px;">
    <iframe
        width="100%"
        height="100%"
        style="border:0;"
        loading="lazy"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
        src="https://maps.google.com/maps?q={{ urlencode($order->shipping_address . ' ' . $order->city) }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
    </iframe>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>SKU</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $i => $item)
        <tr>
            <td>{{ $i+1 }}</td>
            <td><strong>{{ $item->product_name }}</strong></td>
            <td style="color:#6b7280;">{{ $item->product_sku }}</td>
            <td>{{ $item->quantity }}</td>
            <td>${{ number_format($item->price, 2) }}</td>
            <td><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="total-section">
    <div class="total-row"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
    <div class="total-row"><span>Shipping</span><span>${{ number_format($order->shipping_cost, 2) }}</span></div>
    <div class="total-row"><span>Tax (8%)</span><span>${{ number_format($order->tax, 2) }}</span></div>
    @if($order->discount > 0)
    <div class="total-row"><span>Discount</span><span style="color:#16a34a;">-${{ number_format($order->discount, 2) }}</span></div>
    @endif
    <div class="grand-total"><span>TOTAL DUE</span><span>${{ number_format($order->total, 2) }}</span></div>
</div>

<div class="footer">
    Thank you for choosing MariMatcha Tea Co.! Your support helps us deliver premium Japanese matcha to matcha lovers worldwide. 🍵<br>
    <strong>marimatcha.com</strong> | hello@marimatcha.com
</div>
</body>
</html>
