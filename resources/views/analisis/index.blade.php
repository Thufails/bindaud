@extends('layouts.app')

@section('title', 'Analisis')

@section('content')
<h1 class="text-2xl font-bold mb-4">Analisis Target & Realisasi</h1>

{{-- Filter --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <input type="hidden" name="tab" value="{{ $tab }}">

    <div>
        <label class="block text-sm text-gray-700 mb-1">Entitas</label>
        <select name="kd_entitas" class="border rounded px-3 py-2">
            @foreach($entitasList as $e)
                <option value="{{ $e->kd_entitas }}" {{ $kdEntitas === $e->kd_entitas ? 'selected' : '' }}>
                    {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" value="{{ $tglAwal }}" class="border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="{{ $tglAkhir }}" class="border rounded px-3 py-2" required>
    </div>

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Terapkan</button>
</form>

{{-- ============================================================
     TOMBOL EXPORT — INLINE STYLE (PASTI BERWARNA)
     ============================================================ --}}
<div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
    <a href="{{ route('analisis.export.excel', request()->query()) }}"
       style="display: inline-flex; align-items: center; gap: 6px;
              background-color: #16a34a; color: white;
              padding: 8px 16px; border-radius: 6px;
              text-decoration: none; font-size: 14px; font-weight: 500;
              box-shadow: 0 1px 3px rgba(0,0,0,0.1);
              transition: background-color 0.2s;"
       onmouseover="this.style.backgroundColor='#15803d'"
       onmouseout="this.style.backgroundColor='#16a34a'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Export Excel
    </a>
    <a href="{{ route('analisis.export.pdf', request()->query()) }}"
       style="display: inline-flex; align-items: center; gap: 6px;
              background-color: #dc2626; color: white;
              padding: 8px 16px; border-radius: 6px;
              text-decoration: none; font-size: 14px; font-weight: 500;
              box-shadow: 0 1px 3px rgba(0,0,0,0.1);
              transition: background-color 0.2s;"
       onmouseover="this.style.backgroundColor='#b91c1c'"
       onmouseout="this.style.backgroundColor='#dc2626'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        Export PDF
    </a>
</div>

{{-- ============================================================
     TAB NAVIGATION
     ============================================================ --}}
<div class="mb-4 border-b border-gray-200">
    <nav class="flex flex-wrap gap-1">
        @php
            $tabs = [
                'tren'         => '📈 Tren Bulanan',
                'mom-yoy'      => '📊 MoM & YoY',
                'perbandingan' => '🏢 Perbandingan Entitas',
                'per-akun'     => '📊 Per Akun',
                'drilldown'    => '🔍 Drill-Down',
                'anomali'      => '⚠️ Deteksi Anomali',
                'proyeksi'     => '🔮 Proyeksi',
                'heatmap'      => '🔥 Heatmap',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('analisis.index', array_merge(request()->query(), ['tab' => $key])) }}"
               class="px-4 py-2 rounded-t text-sm font-medium
                      {{ $tab === $key
                          ? 'bg-white border border-b-white -mb-px text-indigo-700'
                          : 'text-gray-600 hover:bg-gray-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>
</div>

{{-- ============================================================
     TAB CONTENT
     ============================================================ --}}
@if($tab === 'tren')
    @include('analisis._tren', ['tren' => $tren])
@elseif($tab === 'mom-yoy')
    @include('analisis._mom-yoy', ['momYoy' => $momYoy])
@elseif($tab === 'perbandingan')
    @include('analisis._perbandingan', ['perbandingan' => $perbandingan])
@elseif($tab === 'per-akun')
    @include('analisis._per-akun', ['perAkun' => $perAkun])
@elseif($tab === 'drilldown')
    @include('analisis._drilldown', ['drilldown' => $drilldown])
@elseif($tab === 'anomali')
    @include('analisis._anomali', ['anomali' => $anomali])
@elseif($tab === 'proyeksi')
    @include('analisis._proyeksi', ['proyeksi' => $proyeksi])
@elseif($tab === 'heatmap')
    @include('analisis._heatmap', ['heatmap' => $heatmap])
@endif

@endsection