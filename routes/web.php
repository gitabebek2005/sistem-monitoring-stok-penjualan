<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Auth::routes();

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Product routes
Route::resource('products', 'App\Http\Controllers\ProductController')->middleware('auth');
Route::post('products/{product}/toggle-status', 'App\Http\Controllers\ProductController@toggleStatus')->name('products.toggle-status')->middleware('auth');
Route::resource('categories', 'App\Http\Controllers\CategoryController')->middleware('auth');
Route::resource('customers', 'App\Http\Controllers\CustomerController')->middleware('auth');
Route::resource('sales', 'App\Http\Controllers\SaleController')->middleware('auth');
Route::get('sales/{sale}/invoice', 'App\Http\Controllers\SaleController@printInvoice')->name('sales.invoice')->middleware('auth');

// Order management routes
Route::get('/orders', 'App\Http\Controllers\OrderController@index')->name('orders.index')->middleware('auth');
Route::get('/orders/{order}', 'App\Http\Controllers\OrderController@show')->name('orders.show')->middleware('auth');
Route::get('/orders/{order}/edit', 'App\Http\Controllers\OrderController@edit')->name('orders.edit')->middleware('auth');
Route::put('/orders/{order}', 'App\Http\Controllers\OrderController@update')->name('orders.update')->middleware('auth');
Route::delete('/orders/{order}', 'App\Http\Controllers\OrderController@destroy')->name('orders.destroy')->middleware('auth');
Route::put('/orders/{order}/status', 'App\Http\Controllers\OrderController@updateStatus')->name('orders.updateStatus')->middleware('auth');

// Stock management routes
Route::resource('stock', 'App\Http\Controllers\StockController')->middleware('auth')->except(['destroy']);

// Return management routes
Route::get('/returns', 'App\Http\Controllers\ReturnController@index')->name('returns.index')->middleware('auth');
Route::get('/returns/create', 'App\Http\Controllers\ReturnController@create')->name('returns.create')->middleware('auth');
Route::post('/returns', 'App\Http\Controllers\ReturnController@store')->name('returns.store')->middleware('auth');
Route::get('/returns/{productReturn}', 'App\Http\Controllers\ReturnController@show')->name('returns.show')->middleware('auth');
Route::post('/returns/{productReturn}/approve', 'App\Http\Controllers\ReturnController@approve')->name('returns.approve')->middleware('auth');
Route::post('/returns/{productReturn}/reject', 'App\Http\Controllers\ReturnController@reject')->name('returns.reject')->middleware('auth');
Route::post('/returns/{productReturn}/complete', 'App\Http\Controllers\ReturnController@complete')->name('returns.complete')->middleware('auth');

// Reports routes
Route::get('/reports', 'App\Http\Controllers\ReportController@index')->name('reports.index')->middleware('auth');
Route::get('/reports/sales/daily', 'App\Http\Controllers\ReportController@salesDaily')->name('reports.sales.daily')->middleware('auth');
Route::get('/reports/sales/monthly', 'App\Http\Controllers\ReportController@salesMonthly')->name('reports.sales.monthly')->middleware('auth');
Route::get('/reports/sales/product', 'App\Http\Controllers\ReportController@salesProduct')->name('reports.sales.product')->middleware('auth');
Route::get('/reports/sales/customer', 'App\Http\Controllers\ReportController@salesCustomer')->name('reports.sales.customer')->middleware('auth');
Route::get('/reports/stock/current', 'App\Http\Controllers\ReportController@stockCurrent')->name('reports.stock.current')->middleware('auth');
Route::get('/reports/stock/low', 'App\Http\Controllers\ReportController@stockLow')->name('reports.stock.low')->middleware('auth');
Route::get('/reports/stock/movement', 'App\Http\Controllers\ReportController@stockMovement')->name('reports.stock.movement')->middleware('auth');
Route::get('/reports/products/all', 'App\Http\Controllers\ReportController@productsAll')->name('reports.products.all')->middleware('auth');
Route::get('/reports/products/bestseller', 'App\Http\Controllers\ReportController@productsBestseller')->name('reports.products.bestseller')->middleware('auth');
Route::get('/reports/products/category', 'App\Http\Controllers\ReportController@productsCategory')->name('reports.products.category')->middleware('auth');
Route::get('/reports/customers/all', 'App\Http\Controllers\ReportController@customersAll')->name('reports.customers.all')->middleware('auth');
Route::get('/reports/customers/active', 'App\Http\Controllers\ReportController@customersActive')->name('reports.customers.active')->middleware('auth');

// PDF Export routes
Route::get('/reports/export/pdf/{reportType}', 'App\Http\Controllers\ReportController@exportPDF')->name('reports.export.pdf')->middleware('auth');

// Excel Export routes
Route::get('/reports/export/excel/{reportType}', 'App\Http\Controllers\ReportController@exportExcel')->name('reports.export.excel')->middleware('auth');

// Receipt printing route
Route::get('/reports/receipt/{id}', 'App\Http\Controllers\ReportController@printReceipt')->name('reports.receipt')->middleware('auth');

// Receipt PDF download route
Route::get('/reports/receipt-pdf/{id}', 'App\Http\Controllers\ReportController@downloadReceiptPDF')->name('reports.receipt.pdf')->middleware('auth');

// API routes for real-time updates
Route::get('/api/stock/levels', 'App\Http\Controllers\ApiController@stockLevels')->name('api.stock.levels')->middleware('auth');
Route::get('/api/recent-sales', 'App\Http\Controllers\ApiController@recentSales')->name('api.recent.sales')->middleware('auth');
Route::get('/api/products/realtime', 'App\Http\Controllers\ApiController@productsRealtime')->name('api.products.realtime')->middleware('auth');

// Public API routes for marketplace
Route::get('/api/products/public', 'App\Http\Controllers\MarketplaceController@products')->name('api.products.public');
Route::get('/api/categories/public', 'App\Http\Controllers\MarketplaceController@categories')->name('api.categories.public');
Route::get('/api/stock/public', 'App\Http\Controllers\MarketplaceController@stockLevels')->name('api.stock.public');

// Marketplace routes
Route::get('/marketplace', 'App\Http\Controllers\MarketplaceController@index')->name('marketplace.index');
Route::get('/product/{slug}', 'App\Http\Controllers\MarketplaceController@productDetail')->name('marketplace.product');
Route::get('/category/{slug}', 'App\Http\Controllers\MarketplaceController@category')->name('marketplace.category');
Route::get('/search', 'App\Http\Controllers\MarketplaceController@search')->name('marketplace.search');
Route::post('/cart/add', 'App\Http\Controllers\MarketplaceController@addToCart')->name('marketplace.cart.add');
Route::get('/cart', 'App\Http\Controllers\MarketplaceController@cart')->name('marketplace.cart');
Route::post('/cart/remove', 'App\Http\Controllers\MarketplaceController@removeFromCart')->name('marketplace.cart.remove');
Route::get('/checkout', 'App\Http\Controllers\MarketplaceController@checkout')->name('marketplace.checkout');
Route::post('/checkout/process', 'App\Http\Controllers\MarketplaceController@processCheckout')->name('marketplace.checkout.process');

// Payment Gateway routes
Route::match(['get', 'post'], '/payment/create', 'App\Http\Controllers\PaymentController@createPayment')->name('payment.create');
Route::post('/payment/notification', 'App\Http\Controllers\PaymentController@notification')->name('payment.notification');
Route::get('/payment/success', 'App\Http\Controllers\PaymentController@success')->name('payment.success');
Route::get('/payment/failure', 'App\Http\Controllers\PaymentController@failure')->name('payment.failure');
Route::get('/payment/pending', 'App\Http\Controllers\PaymentController@pending')->name('payment.pending');
Route::get('/payment/check/{id}', 'App\Http\Controllers\PaymentController@checkStatus')->name('payment.check');
Route::post('/payment/cancel/{id}', 'App\Http\Controllers\PaymentController@cancel')->name('payment.cancel');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
