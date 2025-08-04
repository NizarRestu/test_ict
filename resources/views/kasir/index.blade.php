@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h1 class="text-2xl text-center font-bold mb-4">Kasir</h1>

    {{-- Tampilkan error jika ada --}}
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
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-left px-4 py-2 border-b">Barang</th>
                        <th class="text-left px-4 py-2 border-b">Harga</th>
                        <th class="text-left px-4 py-2 border-b">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangs as $index => $barang)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border-b">{{ $barang->nama_barang }}</td>
                            <td class="px-4 py-2 border-b">Rp{{ number_format($barang->harga) }}</td>
                            <td class="px-4 py-2 border-b">
                                <input type="hidden" name="items[{{ $index }}][barang_id]" value="{{ $barang->id }}">
                                <input type="number" name="items[{{ $index }}][jumlah]" value="0" min="0"
                                    class="border border-gray-300 rounded px-2 py-1 w-24">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 text-end">
            <button type="submit"
                class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-2 rounded">
                Bayar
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


