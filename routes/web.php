<?php

use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerNotificationController;
use App\Http\Controllers\SettingController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::with('contacts')->active()->get();
    $categories = Product::active()->whereNotNull('category')->distinct()->pluck('category');
    return view('tienda.code', compact('products', 'categories'));
})->name('tienda');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/productos', [ProductController::class, 'index'])->name('productos');
    Route::get('/listado', [ProductController::class, 'listado'])->name('listado');

    Route::resource('pedidos', OrderController::class)->except(['edit'])->parameters(['pedidos' => 'order'])->names('orders');
    Route::resource('categorias', CategoryController::class)->except(['show'])->parameters(['categorias' => 'category'])->names('categories');
    Route::resource('contactos', ContactController::class)->except(['show'])->parameters(['contactos' => 'contact'])->names('contacts');

    Route::resource('clientes', CustomerController::class)->except(['show'])->parameters(['clientes' => 'customer'])->names('customers');
    Route::resource('cupones', CouponController::class)->except(['show'])->parameters(['cupones' => 'coupon'])->names('coupons');
    Route::resource('resenas', ReviewController::class)->except(['show'])->parameters(['resenas' => 'review'])->names('reviews');
    Route::resource('blog', BlogPostController::class)->except(['show'])->parameters(['blog' => 'post'])->names('blog');

    Route::get('configuracion', [SettingController::class, 'index'])->name('settings.index');
    Route::patch('configuracion', [SettingController::class, 'update'])->name('settings.update');
    Route::get('reportes', [ReportController::class, 'index'])->name('reports.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('api')->group(function () {

    Route::get('products', [ProductController::class, 'apiIndex'])->name('products.apiIndex');
    Route::apiResource('products', ProductController::class)->except(['index', 'create', 'edit']);
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');

    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('cart', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('notifications', [SellerNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications', [SellerNotificationController::class, 'store'])->name('notifications.store');
    Route::patch('notifications/{sellerNotification}', [SellerNotificationController::class, 'update'])->name('notifications.update');
    Route::delete('notifications/{sellerNotification}', [SellerNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('notifications-stats', [SellerNotificationController::class, 'stats'])->name('notifications.stats');
});

require __DIR__.'/auth.php';
