<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/import-form', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
