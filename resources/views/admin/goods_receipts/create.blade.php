@extends('layouts.admin')
@section('title', 'Goods Receipt')
@section('page-title', 'Goods Receipt')

@push('styles')
    <style>
        .receipt-header {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pending-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-transit {
            background: #fffcf0;
            color: #854d0e;
        }

        .status-scheduled {
            background: #f0f7fd;
            color: #0284c7;
        }

        .verify-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
        }

        .item-row {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }

        .item-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--muted);
        }

        .qty-input {
            width: 80px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 6px;
        }

        .condition-select {
            width: 120px;
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 6px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            height: fit-content;
        }

        .info-alert {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
    </style>
@endpush

@section('content')
    <div class="receipt-header">
        <div>
            <div style="font-size:18px;font-weight:800;">Receipt Management</div>
            <div style="color:var(--muted);font-size:13px;">Manage and verify incoming inventory shipments.</div>
        </div>
        <div
            style="background:#fff; border:1px solid var(--border); border-radius:50px; padding:10px 24px; display:flex; align-items:center; gap:12px;">
            <i class="far fa-clock" style="color:var(--primary);font-size:20px;"></i>
            <div>
                <div style="font-size:10px;color:var(--muted);text-transform:uppercase;font-weight:700;">Pending Today</div>
                <div style="font-size:18px;font-weight:800;">04</div>
            </div>
        </div>
    </div>

    <div class="pending-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <div style="font-size:16px;font-weight:800;">Pending Deliveries</div>
            <button class="btn btn-outline" style="font-size:12px;"><i class="fas fa-filter"></i> Filter</button>
        </div>
        <div class="table-wrap">
            <table style="width:100%;">
                <thead>
                    <tr style="text-align:left;font-size:11px;color:var(--muted);text-transform:uppercase;">
                        <th style="padding:12px 0;">PO Number</th>
                        <th style="padding:12px 0;">Supplier</th>
                        <th style="padding:12px 0;">Expected Date</th>
                        <th style="padding:12px 0;">Status</th>
                        <th style="padding:12px 0;text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-top:1px solid var(--border);">
                        <td style="padding:16px 0;font-weight:700;">{{ $po->order_number }}</td>
                        <td style="padding:16px 0;">{{ $po->supplier->name }}</td>
                        <td style="padding:16px 0;">Today</td>
                        <td style="padding:16px 0;"><span class="status-pill status-transit">In Transit</span></td>
                        <td style="padding:16px 0;text-align:right;">
                            <button class="btn btn-primary"
                                style="font-weight:700;border-radius:10px;padding:8px 20px;">Process Receipt</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div style="text-align:center; position:relative; margin:32px 0;">
        <div style="position:absolute; top:50%; left:0; width:100%; height:1px; background:var(--border); z-index:1;"></div>
        <span
            style="position:relative; z-index:2; background:var(--bg); padding:0 24px; color:var(--muted); font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:1px;">Processing
            {{ $po->order_number }}</span>
    </div>

    <form action="{{ route('admin.goods-receipts.store') }}" method="POST">
        @csrf
        <input type="hidden" name="purchase_order_id" value="{{ $po->id }}">
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
            <div class="verify-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                    <div style="font-size:16px;font-weight:800;">Verify Items Received</div>
                    <div style="font-size:12px;color:var(--muted);">Supplier: <span
                            style="font-weight:700;">{{ $po->supplier->name }}</span></div>
                </div>

                <div
                    style="display:flex; font-size:11px; color:var(--muted); text-transform:uppercase; font-weight:700; border-bottom:1px solid var(--border); padding-bottom:12px;">
                    <div style="flex:1;">Product Name</div>
                    <div style="width:100px; text-align:center;">Ordered</div>
                    <div style="width:100px; text-align:center;">Received</div>
                    <div style="width:140px; text-align:right;">Condition</div>
                </div>

                @foreach($po->items as $index => $item)
                    <div class="item-row">
                        <div style="flex:1; display:flex; align-items:center; gap:16px;">
                            <div class="item-icon"><i class="fas fa-box"></i></div>
                            <div>
                                <div style="font-weight:700; font-size:14px;">{{ $item->product_name }}</div>
                                <div style="font-size:11px; color:var(--muted);">SKU: MC-CG-001</div>
                                <input type="hidden" name="product_names[]" value="{{ $item->product_name }}">
                            </div>
                        </div>
                        <div style="width:100px; text-align:center; font-size:14px; color:var(--muted);">{{ $item->quantity }}
                            units</div>
                        <input type="hidden" name="ordered_quantities[]" value="{{ $item->quantity }}">
                        <div style="width:100px; text-align:center;">
                            <input type="number" name="received_quantities[]" value="{{ $item->quantity }}" class="qty-input"
                                required>
                        </div>
                        <div style="width:140px; text-align:right;">
                            <select name="conditions[]" class="condition-select">
                                <option value="Good">Good</option>
                                <option value="Damaged">Damaged</option>
                                <option value="Missing">Missing</option>
                            </select>
                        </div>
                    </div>
                @endforeach

                <div
                    style="margin-top:24px; padding:16px; background:#fef2f2; border-radius:12px; display:flex; align-items:center; gap:12px; color:#dc2626; font-size:13px; font-weight:700;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Damage Report</span>
                    <div style="margin-left:auto;">
                        <button type="submit" class="btn btn-primary"
                            style="background:var(--primary); color:#fff; padding:10px 24px; border-radius:12px; font-weight:800;">Complete
                            Receipt</button>
                    </div>
                </div>
            </div>

            <div>
                <div class="summary-card">
                    <div style="font-size:16px;font-weight:800;margin-bottom:20px;">Delivery Notes</div>
                    <textarea name="notes" placeholder="Add any observation about the shipment..."
                        style="width:100%; height:120px; border:1px solid var(--border); border-radius:12px; padding:12px; background:var(--bg); margin-bottom:24px; outline:none; font-size:13px;"></textarea>

                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:var(--muted); font-size:13px;">Total Items Expected</span>
                        <span style="font-weight:800; font-size:13px;">{{ $po->items->sum('quantity') }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:var(--muted); font-size:13px;">Total Items Received</span>
                        <span style="font-weight:800; font-size:13px;"
                            id="totalReceived">{{ $po->items->sum('quantity') }}</span>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding-top:12px; border-top:1px solid var(--border);">
                        <span style="color:#ef4444; font-size:13px; font-weight:700;">Discrepancy</span>
                        <span style="color:#ef4444; font-weight:800; font-size:13px;" id="discrepancy">0 units</span>
                    </div>

                    <div class="info-alert">
                        <div
                            style="width:24px; height:24px; background:var(--primary); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:12px;">
                            <i class="fas fa-info"></i></div>
                        <div style="font-size:11px; color:#15803d; line-height:1.5;">Completing this receipt will
                            automatically update inventory levels and trigger payment processing for the supplier.</div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            document.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('input', function () {
                    let totalExpected = {{ $po->items->sum('quantity') }};
                    let totalReceived = 0;
                    document.querySelectorAll('.qty-input').forEach(i => totalReceived += parseInt(i.value || 0));
                    document.getElementById('totalReceived').innerText = totalReceived;
                    let diff = totalReceived - totalExpected;
                    document.getElementById('discrepancy').innerText = (diff > 0 ? '+' : '') + diff + ' units';
                    document.getElementById('discrepancy').style.color = diff === 0 ? 'var(--primary)' : '#ef4444';
                });
            });
        </script>
    @endpush
@endsection