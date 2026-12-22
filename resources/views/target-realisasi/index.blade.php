@extends('layouts.app')

@section('title', 'Data Target & Realisasi')

@section('content')
{{-- Header + tombol aksi --}}
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Data Target & Realisasi</h1>
        <p class="text-sm text-gray-500">
            Satu baris per tanggal — kolom Target dan Realisasi terpisah.
        </p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('target.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            + Input Target
        </a>
        <a href="{{ route('realisasi.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Input Realisasi
        </a>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Entitas</label>
        <select name="kd_entitas" class="border rounded px-3 py-2">
            <option value="">— Semua Entitas —</option>
            @foreach($entitasList as $e)
                <option value="{{ $e->kd_entitas }}"
                    {{ request('kd_entitas') === $e->kd_entitas ? 'selected' : '' }}>
                    {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Akun</label>
        <select name="kd_akun" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($akunList as $a)
                <option value="{{ $a->kd_akun }}"
                    {{ request('kd_akun') === $a->kd_akun ? 'selected' : '' }}>
                    {{ $a->kd_akun }} — {{ $a->nama_akun }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tipe</label>
        <select name="tipe" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <option value="target"    {{ request('tipe') === 'target' ? 'selected' : '' }}>Target</option>
            <option value="realisasi" {{ request('tipe') === 'realisasi' ? 'selected' : '' }}>Realisasi</option>
        </select>
    </div>

    {{-- Filter sumber hanya tampil jika kolom sumber ada; skip jika error --}}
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

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Filter</button>
    <a href="{{ route('target-realisasi.index') }}"
       class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

{{-- ============================================================
     CARD STATISTIK — sesuai filter
     ============================================================ --}}
@php
    // Hitung dari data yang sedang tampil di halaman ini
    // (bisa ganti ke seluruh hasil filter dengan mengirim dari controller)
    $jumlahBaris     = $data->total();               // total baris hasil filter
    $jumlahHalaman   = $data->lastPage();
    $totalTarget     = $ringkasan['total_target']    ?? 0;
    $totalRealisasi  = $ringkasan['total_realisasi'] ?? 0;
    $capaian         = $totalTarget > 0
        ? round(($totalRealisasi / $totalTarget) * 100, 2)
        : null;

    $adaFilter = request()->hasAny(['kd_entitas', 'kd_akun', 'tipe', 'tanggal_dari', 'tanggal_sampai']);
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
                dari {{ number_format($data->total() > 0 ? $data->total() : 0, 0, ',', '.') }} baris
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
                @if($adaHijriah)
                    <th class="px-4 py-2 text-left">Tanggal Hijriah</th>
                @endif

                <th class="px-4 py-2 text-left">Entitas</th>
                <th class="px-4 py-2 text-left">Akun</th>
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

                    @if($adaHijriah)
                        <td class="px-4 py-2 whitespace-nowrap">
                            @if(!empty($row->tanggal_h))
                                <div class="font-medium text-emerald-700">
                                    {{ $row->hari_h }} {{ $row->bulan_h }} {{ $row->tahun_h }} H
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $row->tanggal_h }}
                                </div>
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
                        {{ $row->kd_akun }}
                        <span class="text-gray-500">— {{ $row->nama_akun ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap">
                        @if(!is_null($row->nilai_target))
                            <span class="text-blue-700 font-medium">
                                {{ number_format($row->nilai_target, 2, ',', '.') }}
                            </span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap">
                        @if(!is_null($row->nilai_realisasi))
                            <span class="text-green-700 font-medium">
                                {{ number_format($row->nilai_realisasi, 2, ',', '.') }}
                            </span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate"
                        title="{{ $row->keterangan }}">
                        {{ $row->keterangan ?: '—' }}
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('target-realisasi.edit', $row->id) }}"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('target-realisasi.destroy', $row->id) }}" method="POST"
                              class="inline"
                              onsubmit="return confirm('Hapus data tanggal {{ \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d') }}? Target: {{ is_null($row->nilai_target) ? '-' : number_format($row->nilai_target, 2, ',', '.') }}, Realisasi: {{ is_null($row->nilai_realisasi) ? '-' : number_format($row->nilai_realisasi, 2, ',', '.') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $adaHijriah ? 8 : 7 }}" class="px-4 py-6 text-center text-gray-500">
                        Belum ada data.
                        <a href="{{ route('target.create') }}" class="text-indigo-600 hover:underline">Input Target</a>
                        atau
                        <a href="{{ route('realisasi.create') }}" class="text-green-600 hover:underline">Input Realisasi</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $data->withQueryString()->links() }}
</div>
@endsection