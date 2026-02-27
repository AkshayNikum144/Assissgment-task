<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SellerController;
use App\Models\Product;
// ---------------------------
// Landing / Login Routes
// ---------------------------
Route::get('/', function () {
    return view('home'); // shows Admin / Seller buttons
});

// Admin login page
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])
    ->name('admin.login.form');

// Seller login page
Route::get('/seller/login', [LoginController::class, 'showSellerLoginForm'])
    ->name('seller.login.form');

// Handle login submission
Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// ---------------------------
// Admin Routes (Protected)
// ---------------------------
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Show seller form for admin
    Route::get('/seller', function () {
        return view('admin.seller');
    })->name('admin.seller.form');

    // Admin dashboard (optional)
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Product routes
    Route::get('/add_product', [ProductController::class, 'create'])
        ->name('admin.product.create');

    Route::post('/product/add', [ProductController::class, 'store'])
        ->name('admin.product.add');

    Route::get('/product/{id}', [ProductController::class, 'show'])
        ->name('admin.product.show');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('admin.product.index');

    Route::get('/product/{id}/pdf', [ProductController::class, 'generatePDF'])
        ->name('admin.product.pdf');

    Route::delete('/product/{id}/delete', [ProductController::class, 'destroy'])
        ->name('admin.product.delete');
});

Route::post('admin/seller', [SellerController::class, 'store'])
    ->name('admin.seller.register'); // give a proper route name
// ---------------------------
// Seller Routes (Protected)
// ---------------------------
Route::middleware('auth')->group(function () {
    Route::get('/seller/dashboard', function () {
        return view('seller.dashboard');
    })->name('seller.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/seller/dashboard', function () {
        $products = Product::all(); // fetch all products
        return view('seller.dashboard', compact('products'));
    })->name('seller.dashboard');
});
Route::middleware('auth')->group(function () {
    Route::get('/seller/dashboard', function () {
        $products = Product::where('seller_id', auth()->id())->paginate(10);
        return view('seller.dashboard', compact('products'));
    })->name('seller.dashboard');
});


Route::get('admin/product/{id}/pdf', [ProductController::class, 'generatePDF'])
    ->name('product.pdf');
    Route::delete('admin/product/{id}/delete', [ProductController::class, 'destroy'])
    ->name('product.delete');
    