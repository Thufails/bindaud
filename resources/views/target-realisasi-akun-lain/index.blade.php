@extends('layouts.app')
@section('title', 'Target & Realisasi Akun Lain')
@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Target & Realisasi Akun Lain</h1>
        <p class="text-sm text-gray-500">Satu baris per tanggal — kolom Target dan Realisasi terpisah.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('target-akun-lain.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Input Target</a>
        <a href="{{ route('realisasi-akun-lain.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Input Realisasi</a>
    </div>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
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
        <label class="block text-sm text-gray-700 mb-1">Akun Lain</label>
        <select name="kd_akun_lain" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($akunLainList as $a)
                <option value="{{ $a->kd_akun_lain }}" {{ request('kd_akun_lain') === $a->kd_akun_lain ? 'selected' : '' }}>
                    {{ $a->kd_akun_lain }} — {{ $a->nama_akun_lain }}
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
    <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
    <a href="{{ route('target-realisasi-akun-lain.index') }}" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

{{-- ============================================================
     CARD STATISTIK — sesuai filter
     ============================================================ --}}
@php
    $jumlahBaris     = $data->total();
    $jumlahHalaman   = $data->lastPage();
    $totalTarget     = $ringkasan['total_target']    ?? 0;
    $totalRealisasi  = $ringkasan['total_realisasi'] ?? 0;
    $capaian         = $totalTarget > 0
        ? round(($totalRealisasi / $totalTarget) * 100, 2)
        : null;

    $adaFilter = request()->hasAny(['kd_entitas', 'kd_akun_lain', 'tanggal_dari', 'tanggal_sampai']);
@endphp

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
    {{-- Card 1: Jumlah Baris --}}
    <div class="bg-white p-4 rounded shadow border-l-4 border-indigo-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Jumlah Baris</div>
        <div class="text-2xl font-bold text-indigo-700 mt-1">
            {{ number_format($jumlahBaris, 0, ',', '.') }}
        </div>
        <div class="text-xs text-gray-500 mt-1">
            @if($adaFilter)
                <span class="text-amber-600 font-medium">Terfilter</span>
                @if($jumlahHalaman > 0)
                    · {{ $jumlahHalaman }} halaman
                @endif
            @else
                Total seluruh data
            @endif
        </div>
    </div>

    {{-- Card 2: Total Target --}}
    <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Total Target</div>
        <div class="text-2xl font-bold text-blue-700 mt-1">
            {{ number_format($totalTarget, 0, ',', '.') }}
        </div>
        <div class="text-xs text-gray-500 mt-1">
            {{ $adaFilter ? 'Sesuai filter' : 'Seluruh data' }}
        </div>
    </div>

    {{-- Card 3: Total Realisasi --}}
    <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Total Realisasi</div>
        <div class="text-2xl font-bold text-green-700 mt-1">
            {{ number_format($totalRealisasi, 0, ',', '.') }}
        </div>
        <div class="text-xs text-gray-500 mt-1">
            {{ $adaFilter ? 'Sesuai filter' : 'Seluruh data' }}
        </div>
    </div>

    {{-- Card 4: Capaian --}}
    <div class="bg-white p-4 rounded shadow border-l-4
        {{ $capaian === null ? 'border-gray-400' : ($capaian >= 100 ? 'border-green-500' : 'border-red-500') }}">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Capaian</div>
        <div class="text-2xl font-bold mt-1
            {{ $capaian === null ? 'text-gray-500' : ($capaian >= 100 ? 'text-green-700' : 'text-red-600') }}">
            @if($capaian !== null)
                {{ number_format($capaian, 2, ',', '.') }}%
            @else
                —
            @endif
        </div>
        <div class="text-xs text-gray-500 mt-1">
            Realisasi / Target
        </div>
    </div>
</div>

{{-- Ringkasan halaman --}}
<div class="mb-2 text-sm text-gray-600">
    Menampilkan {{ $data->count() }} dari {{ $data->total() }} baris
    @if($data->total() > 0)
        (halaman {{ $data->currentPage() }} / {{ $data->lastPage() }})
    @endif
    @if($adaFilter)
        · <span class="text-amber-600 font-medium">Filter aktif</span>
    @endif
</div>

{{-- Tabel --}}
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Tanggal</th>

                {{-- KOLOM HIJRIAH: hanya tampil jika $adaHijriah --}}
                @if($adaHijriah ?? false)
                    <th class="px-4 py-2 text-left">Tanggal Hijriah</th>
                @endif

                <th class="px-4 py-2 text-left">Entitas</th>
                <th class="px-4 py-2 text-left">Akun Lain</th>
                <th class="px-4 py-2 text-right">Nilai Target</th>
                <th class="px-4 py-2 text-right">Nilai Realisasi</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d') }}
                    </td>

                    @if($adaHijriah ?? false)
                        <td class="px-4 py-2 whitespace-nowrap">
                            @if(!empty($row->tanggal_h))
                                <div class="font-medium text-emerald-700">
                                    {{ $row->hari_h }} {{ $row->bulan_h }} {{ $row->tahun_h }} H
                                </div>
                                <div class="text-xs text-gray-500">{{ $row->tanggal_h }}</div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                    @endif

                    <td class="px-4 py-2">
                        {{ $row->kd_entitas }}
                        <span class="text-gray-500">— {{ $row->nama_entitas ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-2">
                        {{ $row->kd_akun_lain }}
                        <span class="text-gray-500">— {{ $row->nama_akun_lain ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-2 text-right">
                        @if(!is_null($row->nilai_target))
                            <span class="text-blue-700 font-medium">{{ number_format($row->nilai_target, 0, ',', '.') }}</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right">
                        @if(!is_null($row->nilai_realisasi))
                            <span class="text-green-700 font-medium">{{ number_format($row->nilai_realisasi, 0, ',', '.') }}</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate" title="{{ $row->keterangan }}">
                        {{ $row->keterangan ?: '—' }}
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('target-realisasi-akun-lain.edit', $row->id) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('target-realisasi-akun-lain.destroy', $row->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus data tanggal {{ \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d') }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ ($adaHijriah ?? false) ? 8 : 7 }}" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $data->withQueryString()->links() }}</div>
@endsection