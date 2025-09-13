<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorbikeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StripePaymentController;
use App\Models\Admin;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\Route;
use Stripe\Stripe;

Route::get('/', function () {
    return view('welcome');
});
Route::view('layout/app', 'layout/app');
Route::view('admin/app', 'admin/app');
// Route::middleware('auth')->group(function () {
Route::view('product/create', 'product.create')->name('product_create');
Route::post('product/store', [ProductController::class, 'store'])->name('product_store');
Route::get('product/index', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::post('product/update', [ProductController::class, 'update'])->name('product.update');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::view('category/create', 'category.create')->name('category.create');
Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
Route::view('category/index', 'category.index')->name('category.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('name_table');
Route::get('category/{id}/products', [CategoryController::class, 'showProducts'])->name('show_products');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
// });


// Route::view('login', 'auth.login')->name('login');
// Route::view('register', 'auth.register')->name('register');
// Route::post('admin/register', [AdminAuthController::class, 'register'])->name('auth.register.submit');
// Route::post('admin/login', [AdminAuthController::class, 'login'])->name('auth.login.submit');
// Route::get('logout', [AdminAuthController::class, 'logout'])->name('auth.logout');
// Route::view('desktop/index', 'desktop.index')->name('index');


Route::get('/products', function () {
    $products = App\Models\Product::all();
    return view('layout.app', compact('products'));
 });

Route::get('/search', [ProductController::class, 'search'])->name('product.search');
Route::get('cart', [ProductController::class, 'cart'])->name('cart');
Route::view('showproducts', 'home.cart')->name('home.cart');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::view('checkout', 'home.checkout')->name('checkout');
Route::post('order/store',  [OrderController::class, 'store'])->name('order.store');
Route::get('/billing-details', [OrderController::class, 'billIndex'])->name('billing.index');
Route::controller(StripeController::class)->group(function () {
         Route::get('stripe', action: 'stripe')->name('stripe');
        Route::post('stripestore', 'stripestore')->name('stripe.store');
    });
    Route::get('shop', [ProductController::class, 'home'])->name('showproducts');
    Route::view('order/index','order.show')->name('order.index');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/delete/{id}', [OrderController::class, 'delete'])->name('order.delete');
    // Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/products/{categoryId}', [ProductController::class, 'getProductsByCategory']);


    Route::view('sale', 'sale.index')->name('sale');
    Route::post('/sale/store', [SaleController::class, 'store'])->name('sale.store');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    Route::view('show', 'sale.sale_show')->name('show');
    Route::delete('/sales/{id}', [SaleController::class, 'destroy'])->name('sale.delete');

Route::post('/fire', [ChatController::class,'fire_event'])->name('fire.event');
Route::post('/chat', [ChatController::class,'chatroom'])->name('chat');
Route::get('/chat', [ChatController::class,'notFound'])->name('notFound');
Route::get('/messages', [ChatController::class, 'fetchMessages']);
Route::get('/chat/{receiver_id}', [ChatController::class, 'chat']);

Broadcast::channel('private-chat.{receiver_id}', function ($user, $receiver_id) {
    // Allow user if they're the one being messaged
    return (int) $user->id === (int) $receiver_id;
});
