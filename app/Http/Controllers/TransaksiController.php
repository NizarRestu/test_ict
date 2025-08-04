<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar semua transaksi
     */
    public function index()
    {
        $transaksis = Transaksi::with('detailTransaksis.barang')->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Tampilkan detail dari transaksi tertentu
     */
    public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksis.barang')->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    // Fungsi lainnya seperti create/store/edit/update/delete tidak digunakan
}
