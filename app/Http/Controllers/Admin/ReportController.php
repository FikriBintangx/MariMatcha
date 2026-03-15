<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders = Order::where('payment_status', 'paid')->count();
        $products = Product::with('category')->get();
        
        $topProducts = OrderItem::select('product_name', 'product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_sold', 'desc')
            ->take(3)
            ->get();

        return view('admin.reports.index', compact('totalRevenue', 'totalOrders', 'products', 'topProducts'));
    }

    public function sales(Request $request)
    {
        $type = $request->type ?? 'daily';
        $period = $request->period ?? now()->format('Y-m');

        $query = Order::where('payment_status', 'paid');

        if ($type === 'daily') {
            $year = substr($period, 0, 4);
            $month = substr($period, 5, 2);
            $orders = $query->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->orderBy('created_at')
                ->get()
                ->groupBy(fn($o) => $o->created_at->format('Y-m-d'));
        } else {
            $year = $period;
            $orders = $query->whereYear('created_at', $year)
                ->orderBy('created_at')
                ->get()
                ->groupBy(fn($o) => $o->created_at->format('Y-m'));
        }

        $reportData = $orders->map(fn($group) => [
            'period' => $group->first()->created_at->format($type === 'daily' ? 'd M' : 'M Y'),
            'orders' => $group->count(),
            'total' => $group->sum('total'),
        ]);

        $totalRevenue = $reportData->sum('total');
        $totalOrders = $reportData->sum('orders');

        return view('admin.reports.sales', compact('reportData', 'totalRevenue', 'totalOrders', 'type', 'period'));
    }

    public function stock()
    {
        $products = Product::with('category')->orderBy('stock', 'asc')->get();
        $histories = StockHistory::with('product')->latest()->take(20)->get();
        return view('admin.reports.stock', compact('products', 'histories'));
    }

    public function exportSalesCsv(Request $request)
    {
        $orders = Order::where('payment_status', 'paid')->with('items')->orderBy('created_at', 'desc')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="sales_report_' . now()->format('Y-m-d') . '.csv"'];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order #', 'Date', 'Customer', 'Items', 'Subtotal', 'Shipping', 'Total', 'Status']);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d'),
                    $order->customer_name,
                    $order->items->count(),
                    $order->subtotal,
                    $order->shipping_cost,
                    $order->total,
                    $order->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
