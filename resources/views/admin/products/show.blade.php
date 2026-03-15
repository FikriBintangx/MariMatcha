@extends('layouts.admin')
@section('title', $product->name)
@section('page-title', 'Product Detail')

@section('content')
    <div style="display:grid;grid-template-columns:320px 1fr;gap:16px;">
        <div class="card" style="height:fit-content;">
            <div
                style="height:220px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:80px;">
                @if($product->image)<img src="{{ asset('storage/' . $product->image) }}"
                style="width:100%;height:100%;object-fit:cover;" alt="">@else 🍵 @endif
            </div>
            <div class="card-body">
                <div style="font-size:18px;font-weight:700;">{{ $product->name }}</div>
                <div class="text-sm text-muted" style="margin-top:4px;">SKU: {{ $product->sku }}</div>
                <div style="margin-top:12px; font-size:22px; font-weight:700; color:var(--primary);">
                    ${{ number_format($product->price, 2) }}</div>
                <div style="margin-top:12px;">
                    <span
                        class="badge {{ $product->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                    @if($product->is_best_seller)<span class="badge"
                    style="background:#fef3c7;color:#b45309;margin-left:4px;">Best Seller</span>@endif
                </div>
                <div class="flex gap-8" style="margin-top:16px;">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary w-full"
                        style="justify-content:center;"><i class="fas fa-pencil"></i> Edit</a>
                </div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Details</div>
                </div>
                <div class="card-body">
                    <div class="grid-2">
                        <div>
                            <div class="text-sm text-muted">Category</div>
                            <div class="fw-600">{{ $product->category->name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-muted">Stock</div>
                            <div class="fw-600">{{ $product->stock }} {{ $product->unit }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-muted">Min Stock</div>
                            <div class="fw-600">{{ $product->min_stock }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-muted">Sold Count</div>
                            <div class="fw-600">{{ $product->sold_count }}</div>
                        </div>
                    </div>
                    <div style="margin-top:14px;">
                        <div class="text-sm text-muted">Description</div>
                        <div style="margin-top:4px;line-height:1.6;">{{ $product->description }}</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Stock History</div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockHistories->take(10) as $h)
                                <tr>
                                    <td class="text-sm text-muted">{{ $h->created_at->format('M d, Y') }}</td>
                                    <td><span
                                            class="badge {{ $h->type === 'in' ? 'badge-active' : 'badge-cancelled' }}">{{ ucfirst($h->type) }}</span>
                                    </td>
                                    <td class="fw-600" style="color:{{ $h->type === 'in' ? 'var(--primary)' : '#dc2626' }}">
                                        {{ $h->type === 'in' ? '+' : '-' }}{{ $h->quantity }}</td>
                                    <td class="text-sm text-muted">{{ $h->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;padding:20px;" class="text-muted">No history yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection