<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;

//Data
Route::get('/products/data', [DataController::class, 'produkData'])->name('products.data');


//Pages
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('/products', ProdukController::class);
