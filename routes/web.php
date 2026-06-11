<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Product routes
Route::get('myproducts', [ProductController::class, 'index'])->name('products.index');
Route::delete('myproducts/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::delete('myproductsDeleteAll', [ProductController::class, 'deleteAll'])->name('products.deleteAll');
