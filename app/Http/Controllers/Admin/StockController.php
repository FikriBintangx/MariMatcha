<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filter === 'low') {
            $query->whereRaw('stock <= min_stock')->where('stock', '>', 0);
        } elseif ($request->filter === 'out') {
            $query->where('stock', 0);
        }

        $products = $query->orderBy('stock', 'asc')->paginate(10);
        $lowStockCount = Product::whereRaw('stock <= min_stock')->where('stock', '>', 0)->count();
        $outOfStockCount = Product::where('stock', 0)->count();

        return view('admin.stocks.index', compact('products', 'lowStockCount', 'outOfStockCount'));
    }

    public function history(Request $request)
    {
        $query = StockHistory::with(['product', 'user']);

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $histories = $query->latest()->paginate(15);
        $products = Product::all();

        return view('admin.stocks.history', compact('histories', 'products'));
    }

    public function addStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $stockBefore = $product->stock;
        $product->increment('stock', $request->quantity);

        StockHistory::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $product->fresh()->stock,
            'reference' => 'Manual Restock',
            'note' => $request->note,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', "Added {$request->quantity} units to {$product->name}");
    }

    public function resetStock(Request $request, Product $product)
    {
        $stockBefore = $product->stock;
        $product->update(['stock' => 0]);

        StockHistory::create([
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity' => $stockBefore,
            'stock_before' => $stockBefore,
            'stock_after' => 0,
            'reference' => 'Reset',
            'note' => 'Stock reset to zero',
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', "Stock reset for {$product->name}");
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        // Skip header
        fgetcsv($handle);

        $count = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            $sku = $data[0];
            $newStock = (int) $data[1];

            $product = Product::where('sku', $sku)->first();
            if ($product) {
                $product->update(['stock' => $newStock]);
                $count++;
            }
        }
        fclose($handle);

        return redirect()->back()->with('success', "Successfully updated stock for {$count} products.");
    }

    public function exportCsv()
    {
        $products = Product::with('category')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="stock_report_' . now()->format('Y-m-d') . '.csv"'];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['SKU', 'Product', 'Category', 'Stock', 'Min Stock', 'Status', 'Price']);
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->sku,
                    $product->name,
                    $product->category->name ?? '-',
                    $product->stock,
                    $product->min_stock,
                    $product->stock_status,
                    $product->price,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
