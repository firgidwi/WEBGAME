<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route ini nanti diakses Android dengan alamat: http://10.0.2.2:8000/api/products
Route::get('/products', [ProductController::class, 'getProductsForApi']);