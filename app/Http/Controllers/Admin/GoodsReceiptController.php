<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\Product;
use Illuminate\Http\Request;

class GoodsReceiptController extends Controller
{
    public function index()
    {
        $receipts = GoodsReceipt::with('purchaseOrder.supplier')->latest()->paginate(10);
        
        // Stats for the view (we need a separate query for MTD since $receipts is now paginated)
        $totalReceiptsMTD = GoodsReceipt::where('created_at', '>=', now()->startOfMonth())->count();
        
        $totalAll = GoodsReceipt::count();
        $discrepancyCount = GoodsReceipt::where('status', 'discrepancy')->count();
        $discrepancyRate = $totalAll > 0 ? ($discrepancyCount / $totalAll) * 100 : 0;

        return view('admin.goods_receipts.index', compact('receipts', 'totalReceiptsMTD', 'discrepancyRate'));
    }

    public function create(Request $request)
    {
        $po = PurchaseOrder::with(['items', 'supplier'])->findOrFail($request->purchase_order_id);
        return view('admin.goods_receipts.create', compact('po'));
    }

    public function store(Request $request)
    {
        $po = PurchaseOrder::findOrFail($request->purchase_order_id);

        $gr = GoodsReceipt::create([
            'purchase_order_id' => $po->id,
            'receipt_number' => GoodsReceipt::generateGRNumber(),
            'status' => $request->status ?? 'completed',
            'notes' => $request->notes,
            'total_items_received' => array_sum($request->received_quantities),
        ]);

        foreach ($request->received_quantities as $index => $receivedQty) {
            $gr->items()->create([
                'product_name' => $request->product_names[$index],
                'quantity_ordered' => $request->ordered_quantities[$index],
                'quantity_received' => $receivedQty,
                'condition' => $request->conditions[$index] ?? 'Good',
            ]);

            // Update product stock if matched by name
            $product = Product::where('name', $request->product_names[$index])->first();
            if ($product) {
                $product->increment('stock', $receivedQty);
            }
        }

        $po->update(['status' => 'received']);

        return redirect()->route('admin.goods-receipts.index')->with('success', 'Goods Receipt #' . $gr->receipt_number . ' processed successfully!');
    }
}
