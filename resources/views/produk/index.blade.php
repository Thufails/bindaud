@extends('layouts.app')
@section('title', 'Manajemen Produk')
@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Produk</h1>
    <a href="{{ route('produk.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Produk
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="kode / nama produk"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="{{ route('produk.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama Produk</th>
                <th class="px-4 py-2 text-right">Harga</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono">{{ $row->kd_produk }}</td>
                    <td class="px-4 py-2">{{ $row->nama_produk }}</td>
                    <td class="px-4 py-2 text-right font-medium">
                        {{ number_format($row->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate"
                        title="{{ $row->keterangan }}">
                        {{ $row->keterangan ?: '—' }}
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('produk.edit', $row) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('produk.destroy', $row) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus produk {{ $row->nama_produk }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection