@extends('layouts.admin')
@section('title', 'Stock History')
@section('page-title', 'Stock History')

@section('content')
    <div class="card mb-20">
        <div class="card-body" style="padding:14px 20px;">
            <form method="GET" class="flex gap-8 items-center">
                <select name="product_id" class="form-control form-select" style="width:200px;">
                    <option value="">All Products</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}
                        </option>
                    @endforeach
                </select>
                <select name="type" class="form-control form-select" style="width:130px;">
                    <option value="">All Types</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stock In</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out</option>
                    <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                </select>
                <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-filter"></i> Filter</button>
                <a href="{{ route('admin.stocks.history') }}" class="btn btn-outline btn-sm">Reset</a>
                <div class="ml-auto">
                    <a href="{{ route('admin.stocks.index') }}" class="btn btn-primary btn-sm"><i
                            class="fas fa-arrow-left"></i> Back to Stock</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Stock History Log</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Qty Change</th>
                        <th>Before</th>
                        <th>After</th>
                        <th>Reference</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $h)
                        <tr>
                            <td class="text-sm text-muted">{{ $h->created_at->format('M d, Y H:i') }}</td>
                            <td class="fw-600">{{ $h->product->name ?? 'Deleted Product' }}</td>
                            <td>
                                @if($h->type === 'in')
                                    <span class="badge badge-active">+ Stock In</span>
                                @elseif($h->type === 'out')
                                    <span class="badge badge-cancelled">- Stock Out</span>
                                @else
                                    <span class="badge badge-processing">~ Adjustment</span>
                                @endif
                            </td>
                            <td class="fw-600" style="color:{{ $h->type === 'in' ? '#16a34a' : '#dc2626' }}">
                                {{ $h->type === 'in' ? '+' : '-' }}{{ $h->quantity }}
                            </td>
                            <td>{{ $h->stock_before }}</td>
                            <td class="fw-600">{{ $h->stock_after }}</td>
                            <td class="text-muted text-sm">{{ $h->reference ?? '-' }}</td>
                            <td class="text-muted text-sm">{{ $h->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:32px;" class="text-muted">No history yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:14px 20px; border-top:1px solid var(--border);">
            {{ $histories->links() }}
        </div>
    </div>
@endsection