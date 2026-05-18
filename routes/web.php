<?php
// routes/web.php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PromotionController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Categories
Route::get('/category', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Tags (reuse products index with tag filter)
Route::get('/tag', [ProductController::class, 'tagIndex'])->name('tags.index');
Route::get('/tag/{tag:slug}', [ProductController::class, 'byTag'])->name('tags.show');

// Promotions
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Admin On-Page Actions
use App\Http\Controllers\AdminController;
Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/images', [AdminController::class, 'getImages'])->name('admin.images.index');
    Route::post('/admin/category', [AdminController::class, 'storeCategory'])->name('admin.category.store');
    Route::put('/admin/category/{category:id}', [AdminController::class, 'updateCategory'])->name('admin.category.update');
    Route::delete('/admin/category/{category:id}', [AdminController::class, 'destroyCategory'])->name('admin.category.destroy');
    
    Route::post('/admin/product', [AdminController::class, 'storeProduct'])->name('admin.product.store');
    Route::put('/admin/product/{product:id}', [AdminController::class, 'updateProduct'])->name('admin.product.update');
    Route::delete('/admin/product/{product:id}', [AdminController::class, 'destroyProduct'])->name('admin.product.destroy');

    Route::post('/admin/tag', [AdminController::class, 'storeTag'])->name('admin.tag.store');
    Route::put('/admin/tag/{tag:id}', [AdminController::class, 'updateTag'])->name('admin.tag.update');
    Route::delete('/admin/tag/{tag:id}', [AdminController::class, 'destroyTag'])->name('admin.tag.destroy');

    Route::post('/admin/promotion', [AdminController::class, 'storePromotion'])->name('admin.promotion.store');
    Route::put('/admin/promotion/{promotion:id}', [AdminController::class, 'updatePromotion'])->name('admin.promotion.update');
    Route::delete('/admin/promotion/{promotion:id}', [AdminController::class, 'destroyPromotion'])->name('admin.promotion.destroy');

    Route::post('/admin/slider', [AdminController::class, 'storeSlider'])->name('admin.slider.store');
    Route::put('/admin/slider/{slider:id}', [AdminController::class, 'updateSlider'])->name('admin.slider.update');
    Route::delete('/admin/slider/{slider:id}', [AdminController::class, 'destroySlider'])->name('admin.slider.destroy');
});
