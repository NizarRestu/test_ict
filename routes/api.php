<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ini adalah route API untuk POS (Point of Sale)
| Digunakan untuk menambahkan barang dan mengecek barang berdasarkan kode.
|
*/

// Tambah Barang melalui API (POST)
Route::post('/barang', [ApiController::class, 'tambahBarang']);

// Cek Barang berdasarkan kode_barang (GET)
Route::get('/barang/{kode_barang}', [ApiController::class, 'cekBarang']);
