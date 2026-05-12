<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return "Laravel jalan";
});

Route::get('/product', [ProductController::class, 'index']);

Route::get('/product/create', [ProductController::class, 'create']);

Route::post('/product/store', [ProductController::class, 'store']);

Route::get('/test', function () {

    \App\Models\Product::create([
        'nama_product' => 'Laptop',
        'harga' => 5000000,
        'deskripsi' => 'Laptop gaming'
    ]);

    return 'Data berhasil ditambah';
});