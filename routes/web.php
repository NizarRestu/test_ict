<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ini adalah route untuk aplikasi Point of Sales.
| Mengatur navigasi halaman kasir, barang, transaksi.
|
*/

// Redirect root ke kasir
Route::get('/', function () {
    return redirect('/kasir');
});

// Daftar Barang - CRUD
Route::resource('/barang', BarangController::class);

// Daftar Transaksi - hanya index dan detail
Route::resource('/transaksi', TransaksiController::class)->only([
    'index', 'show'
]);

// Kasir
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/kasir/simpan', [KasirController::class, 'store'])->name('kasir.store');
