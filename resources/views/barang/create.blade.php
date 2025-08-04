@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 p-6 bg-white rounded-lg shadow">

   

    <h1 class="text-2xl font-bold mb-4 text-center">Tambah Barang</h1>

    {{-- Validasi Error --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium text-gray-700">Kode Barang</label>
            <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block font-medium text-gray-700">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block font-medium text-gray-700">Harga</label>
            <input type="number" name="harga" value="{{ old('harga') }}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="text-center">
        <a href="{{ route('barang.index') }}"
           class="inline-block bg-red-700 hover:bg-red-800 text-white font-semibold py-2 px-4 rounded">
            ← Kembali
        </a>
            <button type="submit"
                class=" ml-8 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-md">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
@section('scripts')
@if (session('success'))
<script>
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
    });
</script>
@endif
@endsection

