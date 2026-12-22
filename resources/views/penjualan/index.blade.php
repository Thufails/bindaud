@extends('layouts.app')
@section('title', 'Penjualan')
@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Penjualan</h1>
    <a href="{{ route('penjualan.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Penjualan
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="no transaksi / produk"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Entitas</label>
        <select name="kd_entitas" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($entitasList as $e)
                <option value="{{ $e->kd_entitas }}" {{ request('kd_entitas') === $e->kd_entitas ? 'selected' : '' }}>
                    {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Filter</button>
    <a href="{{ route('penjualan.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">No Transaksi</th>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Entitas</th>
                <th class="px-4 py-2 text-left">Produk</th>
                <th class="px-4 py-2 text-right">Qty</th>
                <th class="px-4 py-2 text-right">Harga</th>
                <th class="px-4 py-2 text-right">Total</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono text-xs">{{ $row->no_transaksi }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">{{ $row->tanggal->format('Y-m-d') }}</td>
                    <td class="px-4 py-2">
                        {{ $row->kd_entitas }}
                        <span class="text-gray-500">— {{ $row->entitas->nama_entitas ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-2">{{ $row->produk->nama_produk ?? '-' }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($row->qty, 2, ',', '.') }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 text-right font-semibold text-green-700">
                        {{ number_format($row->total, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('penjualan.edit', $row) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('penjualan.destroy', $row) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus transaksi {{ $row->no_transaksi }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada penjualan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection