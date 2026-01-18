<?php


use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\ProductController;

// Admin
Route::post('/admin/login', [AdminController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/sellers', [AdminController::class, 'createSeller']);
    Route::get('/admin/sellers', [AdminController::class, 'listSellers']);
});

// Seller
Route::post('/seller/login', [SellerController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/seller/products', [ProductController::class, 'addProduct']);
    Route::get('/seller/products', [ProductController::class, 'listProducts']);
    Route::get('/seller/products/{id}/pdf', [ProductController::class, 'viewPdf']);
    Route::delete('/seller/products/{id}', [ProductController::class, 'deleteProduct']);
});

Route::get('/seller/products/{id}/pdf', [ProductController::class, 'viewPdf']);



