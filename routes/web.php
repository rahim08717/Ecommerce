<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers Import
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserAdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes
Auth::routes();

// --- PUBLIC FRONTEND ROUTES (Everyone can access) ---

// Home Page
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');

// All Categories Page
Route::get('all-categories', [FrontendController::class, 'category'])->name('frontend.category');

// Show Products of a specific Category
Route::get('view-category/{slug}', [FrontendController::class, 'viewcategory'])->name('view.category');

// Show Product Details
Route::get('category/{cate_slug}/{prod_slug}', [FrontendController::class, 'productview'])->name('product.view');


// --- AUTHENTICATED ROUTES (Login Required) ---
// Cart, Order Tracking, Checkout access korar jonno login thakte hobe
Route::middleware(['auth'])->group(function () {

    // 1. Cart Routes
    Route::post('add-to-cart', [CartController::class, 'addProduct'])->name('add.to.cart');
    Route::get('cart', [CartController::class, 'viewcart'])->name('cart.view');
    Route::post('delete-cart-item', [CartController::class, 'deleteproduct'])->name('cart.delete');
    Route::post('update-cart', [CartController::class, 'updatecart'])->name('cart.update');
    Route::get('load-cart-data', [CartController::class, 'cartcount'])->name('cart.count'); // For Navbar Badge

    // 2. Order Tracking Routes (Restricted)
    Route::get('order-tracking', [FrontendController::class, 'searchOrder'])->name('order.track');
    Route::post('track-my-order', [FrontendController::class, 'trackOrder'])->name('order.track.submit');

    // 3. Checkout Routes
    Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('place-order', [CheckoutController::class, 'placeorder'])->name('place.order');
//include user controller for order viewing and invoice downloading
    Route::get('my-orders/{id}', [UserController::class, 'viewOrder'])->name('view.order');
    Route::get('download-invoice/{id}', [UserController::class, 'downloadInvoice'])->name('download.invoice');



});


// --- ADMIN ROUTES (Protected by Admin Middleware) ---
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('dashboard');

    // Category CRUD
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('add-category', [CategoryController::class, 'add'])->name('categories.add');
    Route::post('insert-category', [CategoryController::class, 'insert'])->name('categories.insert');
    Route::get('edit-category/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('update-category/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('delete-category/{id}', [CategoryController::class, 'destroy'])->name('categories.delete');

    // Product CRUD
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('add-products', [ProductController::class, 'add'])->name('products.add');
    Route::post('insert-product', [ProductController::class, 'insert'])->name('products.insert');
    Route::get('edit-product/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('update-product/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::get('delete-product/{id}', [ProductController::class, 'destroy'])->name('products.delete');

    Route::get('orders', [OrderController::class, 'index']); // New Orders
    Route::get('admin/view-order/{id}', [OrderController::class, 'view']); // Order Details
    Route::put('update-order/{id}', [OrderController::class, 'updateorder']); // Update Status
    Route::get('order-history', [OrderController::class, 'orderhistory']); // Completed Orders

    // User & Admin Management
    Route::get('users', [UserAdminController::class, 'users']); // Customer List
    Route::get('admins', [UserAdminController::class, 'admins']); // Admin List
    Route::get('view-user/{id}', [UserAdminController::class, 'view']); // Role Manage

    // Settings (Get Settings)
    Route::get('get-settings', [SettingController::class, 'index']);
    Route::post('save-settings', [SettingController::class, 'savedata']);

});

// User Home Route
Route::get('/home', [HomeController::class, 'index'])->name('home');
