@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6 text-center text-gray-900">Daftar Transaksi</h1>

    @foreach ($transaksis as $transaksi)
    <div class="bg-white p-6 rounded-lg shadow mb-6 border border-gray-200">
        <dl class="divide-y divide-gray-200">
            <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-900">Tanggal</dt>
                <dd class="mt-1 text-sm text-gray-700 sm:col-span-2 sm:mt-0">{{ $transaksi->tanggal }}</dd>
            </div>
            <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-900">Total Barang</dt>
                <dd class="mt-1 text-sm text-gray-700 sm:col-span-2 sm:mt-0">{{ $transaksi->total_barang }}</dd>
            </div>
            <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-900">Total Harga</dt>
                <dd class="mt-1 text-sm text-gray-700 sm:col-span-2 sm:mt-0">Rp{{ number_format($transaksi->total_harga) }}</dd>
            </div>
            <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-900">Detail Barang</dt>
                <dd class="mt-1 text-sm text-gray-700 sm:col-span-2 sm:mt-0">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($transaksi->detailTransaksis as $detail)
                            <li>
                                {{ $detail->barang->nama_barang }} - {{ $detail->jumlah }} x Rp{{ number_format($detail->harga) }}
                                = <strong>Rp{{ number_format($detail->jumlah * $detail->harga) }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </dd>
            </div>
        </dl>
    </div>
    @endforeach

</div>
@endsection
