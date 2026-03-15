<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\GoodsReceiptController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\BranchController;

// === STORE FRONT (Customer-facing) ===
Route::get('/', function () {
    return redirect()->route('shop.index');
});

// === AUTHENTICATION ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/search-suggestions', [ShopController::class, 'searchSuggestions'])->name('shop.search.suggestions');
Route::get('/shop/product/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/orders', [ShopController::class, 'orders'])->name('shop.orders');
Route::get('/wishlist', [ShopController::class, 'wishlist'])->name('shop.wishlist');
Route::post('/wishlist/toggle/{product}', [ShopController::class, 'toggleWishlist'])->name('shop.wishlist.toggle');
Route::post('/shop/review/{product}', [\App\Http\Controllers\ReviewController::class, 'store'])->name('shop.review.store');
Route::get('/profile', [ShopController::class, 'profile'])->name('shop.profile');
Route::get('/settings', [ShopController::class, 'settings'])->name('shop.settings');
Route::get('/set-locale/{locale}', [ShopController::class, 'setLocale'])->name('shop.set-locale');
Route::post('/logout', [ShopController::class, 'logout'])->name('shop.logout');
Route::get('/logout', [ShopController::class, 'logout'])->name('shop.logout.get');
Route::post('/cart/add/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::get('/cart', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/cart/update/{productId}', [ShopController::class, 'updateCart'])->name('shop.cart.update');
Route::delete('/cart/remove/{productId}', [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('shop.checkout.post');
Route::get('/order/confirmation/{order}', [ShopController::class, 'orderConfirmation'])->name('shop.order.confirmation');
Route::get('/order/{order}/invoice', [ShopController::class, 'downloadInvoice'])->name('shop.order.invoice');

// === ADMIN PANEL ===
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::resource('goods-receipts', GoodsReceiptController::class);
    Route::resource('branches', BranchController::class);

    // Categories
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    // Stock
    Route::get('stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('stocks/history', [StockController::class, 'history'])->name('stocks.history');
    Route::post('stocks/add/{product}', [StockController::class, 'addStock'])->name('stocks.add');
    Route::post('stocks/reset/{product}', [StockController::class, 'resetStock'])->name('stocks.reset');
    Route::get('stocks/export', [StockController::class, 'exportCsv'])->name('stocks.export');
    Route::post('stocks/import', [StockController::class, 'importCsv'])->name('stocks.import');

    // Orders
    Route::resource('orders', OrderController::class)->only(['index', 'show']);
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('orders/{order}/notes', [OrderController::class, 'updateNotes'])->name('orders.updateNotes');
    Route::get('orders/export/csv', [OrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('orders/{order}/invoice', [OrderController::class, 'printInvoice'])->name('orders.invoice');

    // Customers
    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);

    // Promos
    Route::resource('promos', PromoController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/export/sales', [ReportController::class, 'exportSalesCsv'])->name('reports.export-sales-csv');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::post('/newsletter/subscribe', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/product/{product}/review', [\App\Http\Controllers\ReviewController::class, 'store'])->name('shop.review.store')->middleware('auth');
