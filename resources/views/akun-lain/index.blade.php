@extends('layouts.app')
@section('title', 'Master Akun Lainnya')
@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Master Akun Lainnya</h1>
        <p class="text-sm text-gray-500">Daftar akun lain (di luar akun utama).</p>
    </div>
    <a href="{{ route('akun-lain.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Akun Lain
    </a>
</div>


{{-- Filter --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="kode / nama akun"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Status</label>
        <select name="aktif" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <option value="Y" {{ request('aktif') === 'Y' ? 'selected' : '' }}>Aktif</option>
            <option value="N" {{ request('aktif') === 'N' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="{{ route('akun-lain.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

{{-- Ringkasan --}}
<div class="mb-2 text-sm text-gray-600">
    Menampilkan {{ $data->count() }} dari {{ $data->total() }} akun lain
</div>

{{-- Tabel --}}
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama Akun Lain</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono">{{ $row->kd_akun_lain }}</td>
                    <td class="px-4 py-2">{{ $row->nama_akun_lain }}</td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate" title="{{ $row->keterangan }}">
                        {{ $row->keterangan ?: '—' }}
                    </td>
                    <td class="px-4 py-2 text-center">
                        @if(($row->aktif ?? 'Y') === 'Y')
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">
                                Aktif
                            </span>
                        @else
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('akun-lain.edit', $row) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        {{-- <form action="{{ route('akun-lain.destroy', $row) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus akun {{ $row->nama_akun_lain }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form> --}}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Belum ada akun lain.
                        <a href="{{ route('akun-lain.create') }}" class="text-indigo-600 hover:underline">
                            Tambah Akun Lain
                        </a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection