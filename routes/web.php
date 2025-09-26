<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Routes requiring authentication
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // User Dashboard Route
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('products.dashboard');

    // Wishlist Routes (Save/Unsave and View)
    Route::post('/products/{product}/wishlist', [ProductController::class, 'toggleWishlist'])->name('products.wishlist.toggle');
    Route::get('/wishlist', [ProductController::class, 'wishlist'])->name('products.wishlist');
    
    // Product Management Routes (Protected)
    // NOTE ON PRECEDENCE: /products/create MUST come before /products/{product} 
    // to prevent the show route from "eating" the create route.
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Public Product Routes
// Index is placed here as it is public
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// The dynamic show route MUST be placed at the very end of the /products routes
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
