<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchase_orders = PurchaseOrder::with('supplier')->latest()->paginate(10);
        return view('admin.purchase_orders.index', compact('purchase_orders'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $order_number = PurchaseOrder::generatePONumber();
        return view('admin.purchase_orders.create', compact('suppliers', 'products', 'order_number'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'expected_delivery_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $po = PurchaseOrder::create([
            'supplier_id' => $request->supplier_id,
            'order_number' => PurchaseOrder::generatePONumber(),
            'status' => $request->status ?? 'draft',
            'expected_delivery_date' => $request->expected_delivery_date,
            'notes' => $request->notes,
            'subtotal' => 0,
            'tax' => $request->tax ?? 0,
            'shipping_estimate' => $request->shipping_estimate ?? 0,
        ]);

        $subtotal = 0;
        foreach ($request->items as $item) {
            $item_subtotal = $item['quantity'] * $item['unit_price'];
            $po->items()->create([
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item_subtotal,
            ]);
            $subtotal += $item_subtotal;
        }

        $po->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal + $po->tax + $po->shipping_estimate,
        ]);

        return redirect()->route('admin.purchase_orders.index')->with('success', 'Purchase Order created.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items']);
        return view('admin.purchase_orders.show', compact('purchaseOrder'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,received,cancelled',
        ]);

        $purchaseOrder->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status updated.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('admin.purchase_orders.index')->with('success', 'Deleted.');
    }
}
