<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;

//auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ROUTE YANG SEMUA WAJIB TOKEN
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // produk
    Route::get('/produk', [ProdukController::class, 'read']);
    Route::post('/produk/create', [ProdukController::class, 'create']);
    Route::put('/produk/update/{id}', [ProdukController::class, 'update']);
    Route::delete('/produk/delete/{id}', [ProdukController::class, 'delete']);

    // kategori
    Route::get('/kategori', [KategoriController::class, 'read']);
    Route::post('/kategori/create', [KategoriController::class, 'store']);
    Route::put('/kategori/update/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategori/delete/{id}', [KategoriController::class, 'delete']);

    // pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'read']);
    Route::post('/pelanggan/create', [PelangganController::class, 'create']);
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'delete']);
});

?>