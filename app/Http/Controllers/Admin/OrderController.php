<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items', 'customer']);

        if ($request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                ->orWhere('customer_name', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        $totalToday = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $revenueMTD = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('payment_status', 'paid')
            ->sum('total');

        return view('admin.orders.index', compact('orders', 'totalToday', 'pendingOrders', 'revenueMTD'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'customer']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            $order->update(['payment_status' => 'paid', 'paid_at' => now()]);

            // Update customer stats
            if ($order->customer) {
                $order->customer->increment('total_orders');
                $order->customer->increment('total_spent', (float) $order->total);
            }

            // Deduct stock
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->decrement('stock', $item->quantity);
                    $item->product->increment('sold_count', $item->quantity);
                }
            }
        }

        return redirect()->back()->with('success', 'Order status updated to ' . $request->status);
    }

    public function confirmPayment(Order $order)
    {
        $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
        return redirect()->back()->with('success', 'Payment confirmed!');
    }

    public function cancel(Order $order)
    {
        if (in_array($order->status, ['pending', 'processing'])) {
            $order->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Order cancelled.');
        }
        return redirect()->back()->with('error', 'Cannot cancel this order.');
    }

    public function updateNotes(Request $request, Order $order)
    {
        $order->update(['notes' => $request->notes]);
        return redirect()->back()->with('success', 'Catatan internal berhasil disimpan.');
    }

    public function exportCsv(Request $request)
    {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();

        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="orders_' . now()->format('Y-m-d') . '.csv"'];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order #', 'Customer', 'Date', 'Total', 'Status', 'Payment']);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer_name,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->total,
                    $order->status,
                    $order->payment_status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printInvoice(Order $order)
    {
        $order->load('items.product');
        return view('admin.orders.invoice', compact('order'));
    }
}
