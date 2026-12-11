<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/products', [ProdukController::class, 'index']);

Route::get('/produk/{id}', [ProdukController::class, 'show']);

