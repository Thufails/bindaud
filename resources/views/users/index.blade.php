@extends('layouts.app')
@section('title', 'Manajemen Users')
@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Users</h1>
    <a href="{{ route('users.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah User
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="nama / email"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Level</label>
        <select name="level" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($levelList as $lv)
                <option value="{{ $lv }}" {{ request('level') === $lv ? 'selected' : '' }}>{{ $lv }}</option>
            @endforeach
        </select>
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="{{ route('users.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Level</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-left">Dibuat</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">
                        {{ $row->name }}
                        @if(auth()->id() === $row->id)
                            <span class="text-xs text-gray-500">(Anda)</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-gray-600">{{ $row->email }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-0.5 rounded text-xs
                            {{ $row->level === 'super admin' ? 'bg-purple-100 text-purple-700' :
                               ($row->level === 'admin' ? 'bg-indigo-100 text-indigo-700' :
                               ($row->level === 'owner' ? 'bg-yellow-100 text-yellow-700' :
                               ($row->level === 'analis' ? 'bg-blue-100 text-blue-700' :
                               'bg-gray-100 text-gray-700'))) }}">
                            {{ $row->level }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-2 py-0.5 rounded text-xs {{ $row->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                            {{ $row->aktif ? 'Aktif' : 'Non-aktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-gray-500 text-xs">
                        {{ $row->created_at?->format('Y-m-d') ?? '—' }}
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('users.edit', $row) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        @if(auth()->id() !== $row->id)
                            <form action="{{ route('users.destroy', $row) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus user {{ $row->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection