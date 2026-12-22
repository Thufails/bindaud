{{-- resources/views/tugas/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Daftar Tugas')

@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Daftar Tugas</h1>
        <p class="text-sm text-gray-500">Kelola tugas beserta statusnya.</p>
    </div>
    <a href="{{ route('tugas.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Tugas
    </a>
</div>

{{-- Filter --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Status</label>
        <select name="status" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach([0 => 'Open', 1 => 'Proses', 2 => 'Selesai', 3 => 'Batal'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === (string) $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">User</label>
        <select name="kd_user" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($userList as $u)
                <option value="{{ $u->id }}" {{ (string) request('kd_user') === (string) $u->id ? 'selected' : '' }}>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Tahun</label>
        <input type="text" name="tahun" value="{{ request('tahun') }}" placeholder="2026"
               class="border rounded px-3 py-2 w-24">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Bulan</label>
        <input type="text" name="bulan" value="{{ request('bulan') }}" placeholder="Januari"
               class="border rounded px-3 py-2 w-32">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
    <a href="{{ route('tugas.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

{{-- Tabel --}}
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">#</th>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Uraian</th>
                <th class="px-4 py-2 text-left">Bulan</th>
                <th class="px-4 py-2 text-left">Tahun</th>
                <th class="px-4 py-2 text-left">User</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono text-gray-500">{{ $row->kd_tugas }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">{{ $row->tanggal->format('d/m/Y') }}</td>
                    <td class="px-4 py-2 max-w-md truncate" title="{{ $row->uraian }}">{{ $row->uraian }}</td>
                    <td class="px-4 py-2">{{ $row->bulan }}</td>
                    <td class="px-4 py-2">{{ $row->tahun }}</td>
                    <td class="px-4 py-2">{{ $row->user?->name ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $row->status_badge }}">
                            {{ $row->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('tugas.edit', $row) }}" class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('tugas.destroy', $row) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus tugas tanggal {{ $row->tanggal->format('d/m/Y') }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada tugas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection