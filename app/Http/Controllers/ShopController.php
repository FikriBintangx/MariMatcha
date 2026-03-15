<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductReview;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Category::where('is_active', true)->withCount('products')->get();
        $bestSellers = Product::where('is_best_seller', true)->take(3)->get();
        $promos = Promo::where('is_active', true)->where('valid_until', '>=', now())->get();
        $ritualDate = \App\Models\Setting::get('ritual_progress_date', 'Today');

        $lastOrder = Order::where(function ($q) {
            if (auth()->check()) {
                $q->where('customer_email', auth()->user()->email);
            } else {
                $q->where('id', 0); // No order if guest and no session track
            }
        })->orderBy('created_at', 'desc')->first();

        $testimonials = \App\Models\Testimonial::where('is_featured', true)->take(10)->get();
        $dailyMeditation = \App\Models\Setting::get('daily_meditation', 'In the simplicity of a single cup of tea, you find the tranquility of the entire universe.');

        $newArrivals = Product::latest()->take(8)->get();
        $trending = Product::where('is_best_seller', true)->inRandomOrder()->take(6)->get();
        $activityFeed = ProductReview::with(['user', 'product'])->where('is_published', true)->latest()->take(6)->get();
        
        // Mocking some sections for demo
        $flashSales = Product::inRandomOrder()->take(4)->get();
        $seasonal = Product::where('is_featured', true)->take(4)->get();
        
        return view('shop.index', compact(
            'products', 'categories', 'bestSellers', 'promos', 
            'ritualDate', 'lastOrder', 'testimonials', 'dailyMeditation',
            'newArrivals', 'trending', 'activityFeed', 'flashSales', 'seasonal'
        ));
    }

    public function searchSuggestions(Request $request)
    {
        $query = $request->get('q');
        if (!$query) {
            return response()->json([]);
        }

        $products = Product::where('is_active', true)
            ->where('name', 'like', "%{$query}%")
            ->limit(5)
            ->get();

        $formatted = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'image' => $p->image_url,
                'url' => route('shop.show', $p->id)
            ];
        });

        return response()->json($formatted);
    }

    public function show(Product $product)
    {
        $product->load('category');
        $related = Product::with('category')->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        $inWishlist = \App\Models\Wishlist::where('product_id', $product->id)
            ->where(function ($q) {
                $q->where('session_id', session()->getId());
                if (auth()->check())
                    $q->orWhere('user_id', auth()->id());
            })->exists();

        return view('shop.show', compact('product', 'related', 'inWishlist'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $cart = Session::get('cart', []);
        $qty = $request->quantity ?? 1;

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $qty,
            ];
        }

        Session::put('cart', $cart);

        if ($request->wantsJson()) {
            $formattedCart = array_map(function ($item) {
                $item['formatted_price'] = \App\Providers\AppServiceProvider::formatCurrency($item['price']);
                return $item;
            }, $cart);
            return response()->json([
                'success' => true,
                'message' => "{$product->name} added to cart!",
                'cartCount' => array_sum(array_column($cart, 'quantity')),
                'cart' => $formattedCart,
                'total' => \App\Providers\AppServiceProvider::formatCurrency(array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart)))
            ]);
        }

        return redirect()->back()->with('success', "{$product->name} added to cart!");
    }

    public function cart()
    {
        $cart = Session::get('cart', []);
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
        $shipping = \App\Models\Setting::get('shipping_fee', 0);
        $taxRate = \App\Models\Setting::get('tax_rate', 0) / 100;
        $tax = round($subtotal * $taxRate, 2);
        $total = $subtotal + $shipping + $tax;

        if (request()->wantsJson()) {
            $formattedCart = array_map(function ($item) {
                $item['formatted_price'] = \App\Providers\AppServiceProvider::formatCurrency($item['price']);
                return $item;
            }, $cart);
            return response()->json([
                'cart' => $formattedCart,
                'subtotal' => \App\Providers\AppServiceProvider::formatCurrency($subtotal),
                'total' => \App\Providers\AppServiceProvider::formatCurrency($total),
                'cartCount' => array_sum(array_column($cart, 'quantity'))
            ]);
        }

        return view('shop.cart', compact('cart', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function updateCart(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = max(1, (int) $request->quantity);
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
            $shipping = \App\Models\Setting::get('shipping_fee', 0);
            $taxRate = \App\Models\Setting::get('tax_rate', 0) / 100;
            $tax = round($subtotal * $taxRate, 2);
            $total = $subtotal + $shipping + $tax;

            $formattedCart = array_map(function ($item) {
                $item['formatted_price'] = \App\Providers\AppServiceProvider::formatCurrency($item['price']);
                return $item;
            }, $cart);
            $cartCount = array_sum(array_column($cart, 'quantity'));
            return response()->json([
                'success' => true,
                'cart' => $formattedCart,
                'subtotal' => \App\Providers\AppServiceProvider::formatCurrency($subtotal),
                'shipping' => \App\Providers\AppServiceProvider::formatCurrency($shipping),
                'tax' => \App\Providers\AppServiceProvider::formatCurrency($tax),
                'total' => \App\Providers\AppServiceProvider::formatCurrency($total),
                'cartCount' => $cartCount
            ]);
        }

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function removeFromCart($productId)
    {
        $cart = Session::get('cart', []);
        unset($cart[$productId]);
        Session::put('cart', $cart);
        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);
        if (empty($cart))
            return redirect()->route('shop.cart')->with('error', 'Your cart is empty!');

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
        $shipping = \App\Models\Setting::get('shipping_fee', 0);
        $taxRate = \App\Models\Setting::get('tax_rate', 0) / 100;
        $tax = round($subtotal * $taxRate, 2);
        $total = $subtotal + $shipping + $tax;

        return view('shop.checkout', compact('cart', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'payment_method' => 'required|in:credit_card,bank_transfer,e_wallet',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart))
            return redirect()->route('shop.cart')->with('error', 'Your cart is empty!');

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
        $shipping = \App\Models\Setting::get('shipping_fee', 0);
        $taxRate = \App\Models\Setting::get('tax_rate', 0) / 100;
        $tax = round($subtotal * $taxRate, 2);

        // Discount via promo
        $discount = 0;
        if ($request->promo_code) {
            $promo = Promo::where('code', $request->promo_code)->where('is_active', true)->first();
            if ($promo && $promo->isValid()) {
                $discount = $promo->type === 'percentage'
                    ? round($subtotal * ($promo->value / 100), 2)
                    : $promo->value;
                if ($promo->max_discount)
                    $discount = min($discount, $promo->max_discount);
                $promo->increment('used_count');
            }
        }

        $total = $subtotal + $shipping + $tax - $discount;

        // Find or create customer
        $customer = Customer::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->first_name . ' ' . $request->last_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
            ]
        );

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_id' => $customer->id,
            'customer_name' => $request->first_name . ' ' . $request->last_name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $order->save();

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_sku' => Product::find($item['id'])->sku ?? 'N/A',
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        // Award Loyalty Points (1 point for every 1000 currency units)
        if (auth()->check()) {
            $pointsAwarded = (int) ($total / 1000);
            auth()->user()->increment('loyalty_points', $pointsAwarded);
        }

        Session::forget('cart');
        return redirect()->route('shop.order.confirmation', $order)->with(['success' => 'Order placed!', 'order_success' => true]);
    }

    public function downloadInvoice(Order $order)
    {
        // Mock PDF response for now
        $content = "MARIMATCHA INVOICE\nOrder: #{$order->order_number}\nTotal: {$order->total}\nDate: " . now();
        return response($content)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"invoice_{$order->order_number}.pdf\"");
    }

    public function orderConfirmation(Order $order)
    {
        $order->load('items');
        return view('shop.confirmation', compact('order'));
    }

    public function orders()
    {
        $query = Order::orderBy('created_at', 'desc');

        if (auth()->check()) {
            $query->where('customer_email', auth()->user()->email);
        } else {
            // For guests, we could track via session order IDs, but for now show last 5
            $query->limit(5);
        }

        $orders = $query->get();
        return view('shop.orders', compact('orders'));
    }

    public function wishlist()
    {
        $wishlist = \App\Models\Wishlist::with('product.category')
            ->where(function ($q) {
                $q->where('session_id', session()->getId());
                if (auth()->check())
                    $q->orWhere('user_id', auth()->id());
            })
            ->get()
            ->pluck('product');

        return view('shop.wishlist', compact('wishlist'));
    }

    public function toggleWishlist(Product $product)
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        $existing = \App\Models\Wishlist::where('product_id', $product->id)
            ->where(function ($q) use ($userId, $sessionId) {
                $q->where('session_id', $sessionId);
                if ($userId)
                    $q->orWhere('user_id', $userId);
            })->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            \App\Models\Wishlist::create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'session_id' => $sessionId
            ]);
            $status = 'added';
        }

        $wishlistCount = \App\Models\Wishlist::where(function ($q) use ($userId, $sessionId) {
            $q->where('session_id', $sessionId);
            if ($userId)
                $q->orWhere('user_id', $userId);
        })->count();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'wishlistCount' => $wishlistCount
            ]);
        }

        return redirect()->back()->with('success', "Product {$status} wishlist!");
    }

    public function profile()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $ordersCount = Order::where('customer_email', $user->email)->count();
        $wishlistCount = \App\Models\Wishlist::where('user_id', $user->id)->count();

        return view('shop.profile', compact('user', 'ordersCount', 'wishlistCount'));
    }

    public function settings()
    {
        return view('shop.settings');
    }

    public function setLocale($locale)
    {
        if (in_array($locale, ['en', 'id'])) {
            Session::put('locale', $locale);
        }
        return redirect()->back();
    }

    public function logout(Request $request)
    {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('shop.index');
    }
}
