@extends('layouts.admin')
@section('title', $customer->name)
@section('page-title', 'Customer Detail')

@section('content')
    <div style="display:grid;grid-template-columns:320px 1fr;gap:16px;">
        <div class="card" style="height:fit-content;">
            <div class="card-body" style="text-align:center;padding:28px 20px;">
                <img src="{{ $customer->avatar_url }}"
                    style="width:72px;height:72px;border-radius:50%;margin:0 auto 12px;display:block;" alt="">
                <div style="font-size:18px;font-weight:700;">{{ $customer->name }}</div>
                <div class="text-muted text-sm">Customer since {{ $customer->created_at->format('M Y') }}</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:16px 0;text-align:left;">
                    <div style="background:var(--bg);border-radius:8px;padding:12px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;">{{ $customer->total_orders }}</div>
                        <div class="text-sm text-muted">Orders</div>
                    </div>
                    <div style="background:var(--bg);border-radius:8px;padding:12px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:var(--primary)">
                            ${{ number_format($customer->total_spent, 0) }}</div>
                        <div class="text-sm text-muted">Total Spent</div>
                    </div>
                </div>
                <div style="text-align:left;font-size:13.5px;">
                    <div class="flex items-center gap-8" style="padding:8px 0;border-bottom:1px solid var(--border);">
                        <i class="fas fa-envelope text-muted" style="width:16px;"></i> {{ $customer->email }}
                    </div>
                    <div class="flex items-center gap-8" style="padding:8px 0;border-bottom:1px solid var(--border);">
                        <i class="fas fa-phone text-muted" style="width:16px;"></i> {{ $customer->phone ?? '-' }}
                    </div>
                    <div class="flex items-center gap-8" style="padding:8px 0;">
                        <i class="fas fa-map-marker-alt text-muted" style="width:16px;"></i> {{ $customer->city ?? '-' }}
                    </div>
                </div>
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline w-full"
                    style="margin-top:16px;justify-content:center;"><i class="fas fa-pencil"></i> Edit Profile</a>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">Purchase History</div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders as $order)
                            <tr>
                                <td class="fw-600">#{{ $order->order_number }}</td>
                                <td class="text-muted text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="fw-600">${{ number_format($order->total, 2) }}</td>
                                <td>{!! $order->status_badge !!}</td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn-ghost"><i
                                            class="fas fa-eye"></i></a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:24px;" class="text-muted">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection