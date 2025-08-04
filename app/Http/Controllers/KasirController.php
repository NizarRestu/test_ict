<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class KasirController extends Controller
{
    /**
     * Tampilkan form kasir dan daftar barang
     */
    public function index()
    {
        $barangs = Barang::all();
        return view('kasir.index', compact('barangs'));
    }

    /**
     * Simpan transaksi dari kasir
     */
    public function store(Request $request)
{
    $items = $request->input('items');
    
    if (!$items || !is_array($items)) {
        return back()->with('error', 'Input tidak valid.');
    }

    $validItems = array_filter($items, function ($item) {
        return isset($item['barang_id']) && isset($item['jumlah']) && $item['jumlah'] > 0;
    });

    if (count($validItems) === 0) {
        return back()->with('error', 'Harap masukkan jumlah untuk minimal satu barang.');
    }

    $totalBarang = 0;
    $totalHarga = 0;

    $transaksi = Transaksi::create([
        'tanggal' => now(),
        'total_barang' => 0,
        'total_harga' => 0,
    ]);

    foreach ($validItems as $item) {
        $barang = Barang::find($item['barang_id']);
        if (!$barang) continue;

        $jumlah = (int) $item['jumlah'];
        $subtotal = $barang->harga * $jumlah;

        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'barang_id' => $barang->id,
            'harga' => $barang->harga,
            'jumlah' => $jumlah,
        ]);

        $totalBarang += $jumlah;
        $totalHarga += $subtotal;
    }

    $transaksi->update([
        'total_barang' => $totalBarang,
        'total_harga' => $totalHarga,
    ]);

    return redirect('/transaksi')->with('success', 'Transaksi berhasil.');
}
}
