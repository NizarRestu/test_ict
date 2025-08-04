@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Barang</h1>
        <a href="{{ route('barang.create') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded">
            + Tambah Barang
        </a>
    </div>

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="text-red-500 font-semibold mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="text-red-500 mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/kasir/simpan') }}" method="POST">
        @csrf
        <div class="overflow-x-auto">
            <table class="min-w-full text-center text-sm border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Kode</th>
                        <th class="px-4 py-2 border">Nama Barang</th>
                        <th class="px-4 py-2 border">Harga</th>
                        <th class="px-4 py-2 border">Tanggal Buat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $index => $barang)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $barang->kode_barang }}</td>
                            <td class="px-4 py-2 border">{{ $barang->nama_barang }}</td>
                            <td class="px-4 py-2 border">Rp{{ number_format($barang->harga) }}</td>
                            <td class="px-4 py-2 border">{{ $barang->created_at->format('d-m-Y') }}</td>
    
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada barang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>
@endsection
