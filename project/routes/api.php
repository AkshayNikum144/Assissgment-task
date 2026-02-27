<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SellerController;
use App\Http\Controllers\API\ProductController;

Route::post('/product/add', [ProductController::class, 'store']);

Route::post('admin/seller', [SellerController::class, 'store']);