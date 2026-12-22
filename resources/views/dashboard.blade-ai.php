@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard Laba Rugi</h1>

{{-- ============================================================
     FILTER: Entitas + Rentang Tanggal
     ============================================================ --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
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
        <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}"
               class="border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
               class="border rounded px-3 py-2" required>
    </div>

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Tampilkan</button>

    <a href="{{ route('dashboard', ['kd_entitas' => $kdEntitas]) }}"
       class="px-3 py-2 rounded border text-sm hover:bg-gray-50">
        Bulan Ini
    </a>
</form>

{{-- ============================================================
     TOMBOL ANALISIS AI
     ============================================================ --}}
<div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
    <button type="button" id="btnAnalisisAi"
            style="display: inline-flex; align-items: center; gap: 6px;
                   background-color: #7c3aed; color: white;
                   padding: 8px 16px; border-radius: 6px;
                   border: none; cursor: pointer;
                   font-size: 14px; font-weight: 500;
                   box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                   transition: background-color 0.2s;"
            onmouseover="this.style.backgroundColor='#6d28d9'"
            onmouseout="this.style.backgroundColor='#7c3aed'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
            <path d="M2 17l10 5 10-5"/>
            <path d="M2 12l10 5 10-5"/>
        </svg>
        🤖 Analisis AI
    </button>
</div>

<div class="mb-3 text-xs text-gray-600">
    Periode: <span class="font-semibold">{{ $tanggalAwal }}</span>
    s/d <span class="font-semibold">{{ $tanggalAkhir }}</span>
</div>

{{-- ============================================================
     HELPER FORMAT & WARNA
     ============================================================ --}}
@php
    $fmtAbs = fn($nilai, $dec = 0) => number_format(abs((float) $nilai), $dec, ',', '.');
    $isMinus = fn($nilai) => ((float) $nilai) < 0;

    $warnaAngka = function ($nilai, $operasi, $tipe = 'target') use ($isMinus) {
        $nilai = (float) $nilai;
        if ($nilai == 0) return 'text-gray-400';
        if ($isMinus($nilai) || ($operasi ?? '+') === '-') return 'text-red-600';
        return $tipe === 'target' ? 'text-blue-700' : 'text-green-700';
    };
@endphp

{{-- ============================================================
     RINGKASAN LABA
     ============================================================ --}}
@php
    $tLaba = $labaTarget['laba_bersih']    ?? 0;
    $rLaba = $labaRealisasi['laba_bersih'] ?? 0;
    $tNpm  = $labaTarget['npm']            ?? 0;
    $rNpm  = $labaRealisasi['npm']         ?? 0;
    $capaianLaba = $tLaba != 0 ? round(($rLaba / $tLaba) * 100, 2) : null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
        <div class="text-sm text-gray-500">Laba Bersih Target</div>
        <div class="text-2xl font-bold {{ $tLaba < 0 ? 'text-red-600' : 'text-blue-700' }}">
            {{ $fmtAbs($tLaba) }}
        </div>
        <div class="text-xs text-gray-500 mt-1">NPM: {{ number_format($tNpm, 2, ',', '.') }}%</div>
    </div>
    <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
        <div class="text-sm text-gray-500">Laba Bersih Realisasi</div>
        <div class="text-2xl font-bold {{ $rLaba < 0 ? 'text-red-600' : 'text-green-700' }}">
            {{ $fmtAbs($rLaba) }}
        </div>
        <div class="text-xs text-gray-500 mt-1">NPM: {{ number_format($rNpm, 2, ',', '.') }}%</div>
    </div>
    <div class="bg-white p-4 rounded shadow border-l-4
        {{ $capaianLaba === null ? 'border-gray-400' : ($capaianLaba >= 100 ? 'border-green-500' : 'border-red-500') }}">
        <div class="text-sm text-gray-500">Capaian Laba</div>
        <div class="text-2xl font-bold
            {{ $capaianLaba === null ? 'text-gray-500' : ($capaianLaba >= 100 ? 'text-green-700' : 'text-red-600') }}">
            @if($capaianLaba !== null)
                {{ number_format($capaianLaba, 2, ',', '.') }}%
            @else
                —
            @endif
        </div>
    </div>
</div>

{{-- ============================================================
     DETAIL PER GROUP — HANYA AKUN INDUK (ROOT)
     ============================================================ --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    {{-- Target --}}
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="bg-blue-50 px-4 py-2 font-semibold text-blue-800 border-b border-blue-200">Target</div>
        <table class="min-w-full text-sm">
            <tbody>
                @forelse($detailTargetRoot as $d)
                    @php
                        $nilai   = $d['nilai'] ?? 0;
                        $operasi = $d['operasi'] ?? '+';
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <span class="font-mono text-xs text-gray-500">{{ $d['kd_akun'] }}</span>
                            {{ $d['nama_akun'] }}
                        </td>
                        <td class="px-4 py-2 text-right font-mono {{ $warnaAngka($nilai, $operasi, 'target') }}">
                            @if($nilai != 0) {{ $fmtAbs($nilai) }} @else — @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
                <tr class="border-t bg-gray-50 font-semibold">
                    <td class="px-4 py-2">Laba Bersih</td>
                    <td class="px-4 py-2 text-right font-mono {{ $tLaba < 0 ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $fmtAbs($tLaba) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Realisasi --}}
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="bg-green-50 px-4 py-2 font-semibold text-green-800 border-b border-green-200">Realisasi</div>
        <table class="min-w-full text-sm">
            <tbody>
                @forelse($detailRealisasiRoot as $d)
                    @php
                        $nilai   = $d['nilai'] ?? 0;
                        $operasi = $d['operasi'] ?? '+';
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <span class="font-mono text-xs text-gray-500">{{ $d['kd_akun'] }}</span>
                            {{ $d['nama_akun'] }}
                        </td>
                        <td class="px-4 py-2 text-right font-mono {{ $warnaAngka($nilai, $operasi, 'realisasi') }}">
                            @if($nilai != 0) {{ $fmtAbs($nilai) }} @else — @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
                <tr class="border-t bg-gray-50 font-semibold">
                    <td class="px-4 py-2">Laba Bersih</td>
                    <td class="px-4 py-2 text-right font-mono {{ $rLaba < 0 ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $fmtAbs($rLaba) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ============================================================
     TABEL PER AKUN — DENGAN INDENTASI HIERARKI
     ============================================================ --}}
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode Akun</th>
                <th class="px-4 py-2 text-left">Nama Akun</th>
                <th class="px-4 py-2 text-right">Target</th>
                <th class="px-4 py-2 text-right">Realisasi</th>
                <th class="px-4 py-2 text-right">Capaian</th>
            </tr>
        </thead>
        <tbody>
            @forelse($baris as $row)
                @php
                    $akun       = $row['akun'];
                    $operasi    = $akun->operasi ?? '+';
                    $isKode00   = $akun->kd_akun === '00';
                    $depth      = $row['depth'] ?? 0;
                    $paddingPx  = $depth * 16;
                @endphp
                <tr class="border-t hover:bg-gray-50
                    {{ $isKode00 ? 'bg-purple-50 font-semibold' : '' }}">
                    <td class="px-4 py-2 font-mono" style="padding-left: {{ 16 + $paddingPx }}px;">
                        {{ $akun->kd_akun }}
                    </td>
                    <td class="px-4 py-2">
                        <span style="padding-left: {{ $paddingPx }}px; display: inline-block;">
                            {{ $akun->nama_akun }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap font-mono {{ $warnaAngka($row['target'], $operasi, 'target') }}">
                        @if($row['target'] != 0) {{ $fmtAbs($row['target']) }} @else — @endif
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap font-mono {{ $warnaAngka($row['realisasi'], $operasi, 'realisasi') }}">
                        @if($row['realisasi'] != 0) {{ $fmtAbs($row['realisasi']) }} @else — @endif
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap">
                        @if($row['capaian'] !== null)
                            <span class="{{ $row['capaian'] >= 100 ? 'text-green-700 font-semibold' : 'text-red-600' }}">
                                {{ $row['capaian'] }}%
                            </span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<br>
{{-- GRAFIK DI BAWAH TABEL --}}
@include('dashboard._grafik')

{{-- ============================================================
     MODAL FULLSCREEN GRAFIK
     ============================================================ --}}
<div id="modalExpandChart"
     class="fixed inset-0 bg-black/70 z-[999] hidden items-center justify-center p-4">
    <div class="bg-white rounded shadow-xl w-full max-w-7xl"
         style="height: 90vh; display: flex; flex-direction: column;">
        <div class="flex justify-between items-center px-4 py-3 border-b shrink-0">
            <div>
                <h3 class="font-semibold text-lg" id="modalExpandJudul">Grafik</h3>
                <p class="text-xs text-gray-500">Tekan ESC untuk menutup</p>
            </div>
            <div class="flex gap-2 items-center">
                <select id="modalJenisSelect" class="text-xs border rounded px-2 py-1">
                    <option value="">— Jenis —</option>
                    <option value="line">Line</option>
                    <option value="bar">Bar</option>
                    <option value="pie">Pie</option>
                    <option value="doughnut">Doughnut</option>
                </select>
                <button type="button" id="btnDownloadChart"
                        class="text-xs px-3 py-1.5 rounded border hover:bg-gray-50">⬇ Unduh PNG</button>
                <button type="button" id="btnCloseExpand"
                        class="text-gray-500 hover:text-gray-800 text-2xl leading-none px-2">×</button>
            </div>
        </div>
        <div class="flex-1 p-4 min-h-0">
            <div class="relative w-full h-full">
                <canvas id="chartExpandCanvas"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     MODAL ANALISIS AI — DENGAN PREVIEW DATA & PROMPT
     ============================================================ --}}
<div id="modalAiAnalisis"
     style="display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,0.5); padding: 16px; overflow-y: auto;">
    <div style="background: white; border-radius: 8px; max-width: 900px;
                margin: 40px auto; max-height: 90vh; display: flex;
                flex-direction: column; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">

        {{-- Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center;
                    padding: 16px 20px; border-bottom: 1px solid #e5e7eb; flex-shrink: 0;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: #1f2937;">
                🤖 Analisis AI
            </h3>
            <button type="button" id="btnCloseAi"
                    style="background: none; border: none; font-size: 24px;
                           cursor: pointer; color: #6b7280; line-height: 1;">
                ×
            </button>
        </div>

        {{-- Body --}}
        <div style="padding: 20px; overflow-y: auto; flex: 1;">

            {{-- Info konteks --}}
            <div style="background: #f3f4f6; padding: 12px; border-radius: 6px;
                        margin-bottom: 16px; font-size: 13px; color: #374151;">
                <div><strong>Entitas:</strong> <span id="aiInfoEntitas">-</span></div>
                <div><strong>Periode:</strong> <span id="aiInfoPeriode">-</span></div>
                <div><strong>Jumlah grafik:</strong> <span id="aiInfoCount">0</span></div>
            </div>

            {{-- Prompt --}}
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 500;
                              color: #374151; margin-bottom: 6px;">
                    Prompt / Pertanyaan untuk AI
                </label>
                <textarea id="aiPrompt" rows="3"
                          placeholder="Contoh: Berikan analisis tentang tren capaian. Apa yang perlu diperhatikan? Beri rekomendasi actionable."
                          style="width: 100%; padding: 10px; border: 1px solid #d1d5db;
                                 border-radius: 6px; font-size: 14px;
                                 font-family: inherit; resize: vertical;
                                 box-sizing: border-box;"></textarea>
            </div>

            {{-- Preview Data Grafik --}}
            <div style="margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center;
                            margin-bottom: 6px;">
                    <label style="font-size: 14px; font-weight: 500; color: #374151;">
                        📊 Preview Data Grafik
                    </label>
                    <button type="button" id="btnToggleData"
                            style="font-size: 12px; background: none; border: 1px solid #d1d5db;
                                   padding: 4px 10px; border-radius: 4px; cursor: pointer;
                                   color: #6b7280;">
                        Sembunyikan
                    </button>
                </div>
                <div id="aiDataPreview"
                     style="background: #f9fafb; border: 1px solid #e5e7eb;
                            border-radius: 6px; padding: 12px; font-size: 12px;
                            font-family: 'Courier New', monospace; color: #374151;
                            max-height: 250px; overflow: auto; white-space: pre;">
                </div>
            </div>

            {{-- Preview Prompt Final --}}
            <div style="margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center;
                            margin-bottom: 6px;">
                    <label style="font-size: 14px; font-weight: 500; color: #374151;">
                        📝 Preview Prompt Final (yang akan dikirim ke AI)
                    </label>
                    <button type="button" id="btnTogglePrompt"
                            style="font-size: 12px; background: none; border: 1px solid #d1d5db;
                                   padding: 4px 10px; border-radius: 4px; cursor: pointer;
                                   color: #6b7280;">
                        Sembunyikan
                    </button>
                </div>
                <div id="aiPromptPreview"
                     style="background: #f9fafb; border: 1px solid #e5e7eb;
                            border-radius: 6px; padding: 12px; font-size: 12px;
                            font-family: 'Courier New', monospace; color: #374151;
                            max-height: 300px; overflow: auto; white-space: pre-wrap;">
                </div>
            </div>

            {{-- Tombol Proses --}}
            <button type="button" id="btnProsesAi"
                    style="background: #7c3aed; color: white; padding: 10px 20px;
                           border-radius: 6px; border: none; cursor: pointer;
                           font-size: 14px; font-weight: 500;
                           display: inline-flex; align-items: center; gap: 6px;">
                <span id="aiLoadingSpinner" style="display: none;">⏳</span>
                <span id="aiBtnLabel">Kirim ke AI</span>
            </button>

            {{-- Hasil AI --}}
            <div id="aiHasil" style="display: none; margin-top: 16px;">
                <h4 style="font-size: 14px; font-weight: 600; color: #1f2937;
                           margin-bottom: 8px;">
                    📝 Hasil Analisis AI
                </h4>
                <div id="aiHasilTeks"
                     style="background: #f9fafb; padding: 16px; border-radius: 6px;
                            border: 1px solid #e5e7eb; font-size: 14px;
                            line-height: 1.6; white-space: pre-wrap; color: #1f2937;">
                </div>
            </div>

            {{-- Error --}}
            <div id="aiError" style="display: none; margin-top: 16px;
                                     background: #fef2f2; padding: 12px;
                                     border-radius: 6px; border: 1px solid #fecaca;
                                     color: #991b1b; font-size: 14px; white-space: pre-wrap;">
            </div>

        </div>
    </div>
</div>

<script>
// ============================================================
// GRAFIK EXPAND
// ============================================================
(function () {
    const modal       = document.getElementById('modalExpandChart');
    const elJudul     = document.getElementById('modalExpandJudul');
    const elCanvas    = document.getElementById('chartExpandCanvas');
    const btnClose    = document.getElementById('btnCloseExpand');
    const btnDownload = document.getElementById('btnDownloadChart');
    const elJenisSel  = document.getElementById('modalJenisSelect');

    let expandedChart = null;

    function destroyExpanded() {
        if (expandedChart) {
            try { expandedChart.destroy(); } catch (e) {}
            expandedChart = null;
        }
    }

    function bukaExpand(sourceCanvasId, judul) {
        const sourceCanvas = document.getElementById(sourceCanvasId);
        if (!sourceCanvas) return;
        const sourceChart = Chart.getChart(sourceCanvas);
        if (!sourceChart) { alert('Grafik belum siap.'); return; }

        elJudul.textContent = judul || 'Grafik';
        elJenisSel.value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        destroyExpanded();

        const clonedData = JSON.parse(JSON.stringify(sourceChart.config.data));
        const clonedType = sourceChart.config.type;
        elJenisSel.value = ['line','bar','pie','doughnut'].includes(clonedType) ? clonedType : 'line';
        const isPie = (clonedType === 'pie' || clonedType === 'doughnut');

        expandedChart = new Chart(elCanvas.getContext('2d'), {
            type: clonedType,
            data: clonedData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 14, font: { size: 14 } } },
                    tooltip: {
                        titleFont: { size: 14 }, bodyFont: { size: 13 },
                        callbacks: {
                            label: (c) => {
                                const val = c.parsed.y !== undefined ? c.parsed.y : c.parsed;
                                return c.dataset.label + ': Rp ' + Number(val || 0).toLocaleString('id-ID');
                            },
                        },
                    },
                },
                scales: isPie ? {} : {
                    y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'), font: { size: 13 } } },
                    x: { ticks: { font: { size: 12 } } },
                },
            },
        });
    }

    document.querySelectorAll('.btn-expand').forEach((btn) => {
        btn.addEventListener('click', () => bukaExpand(btn.dataset.chartId, btn.dataset.judul));
    });

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        destroyExpanded();
    }
    btnClose.addEventListener('click', tutupModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) tutupModal(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutupModal();
    });

    btnDownload.addEventListener('click', () => {
        if (!expandedChart) return;
        const a = document.createElement('a');
        a.href = expandedChart.toBase64Image();
        a.download = (elJudul.textContent || 'grafik').replace(/\s+/g, '_') + '.png';
        a.click();
    });

    elJenisSel.addEventListener('change', (e) => {
        if (!expandedChart || !e.target.value) return;
        expandedChart.config.type = e.target.value;
        const isPie = ['pie','doughnut'].includes(e.target.value);
        expandedChart.options.scales = isPie ? {} : {
            y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'), font: { size: 13 } } },
            x: { ticks: { font: { size: 12 } } },
        };
        expandedChart.update();
    });
})();

// ============================================================
// ANALISIS AI — DENGAN PREVIEW DATA & PROMPT
// ============================================================
(function () {
    function kumpulkanDataGrafik() {
        const charts = [];
        document.querySelectorAll('canvas').forEach(canvas => {
            if (canvas.id === 'chartExpandCanvas') return;
            if (typeof Chart !== 'undefined' && Chart.getChart(canvas)) {
                const chart = Chart.getChart(canvas);
                const config = chart.config;
                const labels = config.data.labels || [];
                const datasets = (config.data.datasets || []).map(ds => ({
                    label: ds.label || 'Dataset',
                    data: ds.data || [],
                }));
                if (labels.length === 0 || datasets.length === 0) return;

                let judul = 'Grafik';
                const parent = canvas.closest('.bg-white, .card, div');
                if (parent) {
                    const heading = parent.querySelector('h2, h3, .font-semibold');
                    if (heading) judul = heading.textContent.trim();
                }
                charts.push({ judul, labels, datasets });
            }
        });

        const elEntitas = document.querySelector('select[name="kd_entitas"]');
        const elTglAwal = document.querySelector('input[name="tanggal_awal"]');
        const elTglAkhir = document.querySelector('input[name="tanggal_akhir"]');

        const kdEntitas = elEntitas ? elEntitas.value : '-';
        const tglAwal = elTglAwal ? elTglAwal.value : '-';
        const tglAkhir = elTglAkhir ? elTglAkhir.value : '-';

        let dataGrafik = null;
        if (charts.length === 1) {
            dataGrafik = {
                judul: charts[0].judul,
                kd_entitas: kdEntitas,
                periode: tglAwal + ' s/d ' + tglAkhir,
                labels: charts[0].labels,
                datasets: charts[0].datasets,
            };
        } else if (charts.length > 1) {
            const allLabels = charts[0].labels;
            const allDatasets = [];
            charts.forEach(c => {
                c.datasets.forEach(ds => {
                    allDatasets.push({ label: c.judul + ' — ' + ds.label, data: ds.data });
                });
            });
            dataGrafik = {
                judul: 'Semua Grafik Dashboard',
                kd_entitas: kdEntitas,
                periode: tglAwal + ' s/d ' + tglAkhir,
                labels: allLabels,
                datasets: allDatasets,
            };
        }

        return { data_grafik: dataGrafik, kdEntitas, tglAwal, tglAkhir, jumlahChart: charts.length };
    }

    function fmt(n) { return Number(n || 0).toLocaleString('id-ID'); }
    function padRight(str, len) { str = String(str); return str.length >= len ? str : str + ' '.repeat(len - str.length); }
    function padLeft(str, len) { str = String(str); return str.length >= len ? str : ' '.repeat(len - str.length) + str; }

    function buatPreviewData(dataGrafik) {
        if (!dataGrafik) return '(Tidak ada data)';
        const lines = [];
        lines.push('Judul    : ' + (dataGrafik.judul || '-'));
        lines.push('Entitas  : ' + (dataGrafik.kd_entitas || '-'));
        lines.push('Periode  : ' + (dataGrafik.periode || '-'));
        lines.push('');
        lines.push('DATA:');

        const labels = dataGrafik.labels || [];
        const datasets = dataGrafik.datasets || [];
        if (labels.length === 0 || datasets.length === 0) {
            lines.push('(Tidak ada data)');
            return lines.join('\n');
        }

        const colWidths = [24];
        datasets.forEach(ds => { colWidths.push(Math.max((ds.label || '').length, 14)); });

        let header = padRight('Label', colWidths[0]);
        datasets.forEach((ds, i) => { header += ' | ' + padRight(ds.label || '-', colWidths[i + 1]); });
        lines.push(header);
        lines.push('-'.repeat(header.length));

        labels.forEach((label, idx) => {
            let row = padRight(String(label), colWidths[0]);
            datasets.forEach((ds, i) => {
                row += ' | ' + padLeft(fmt(ds.data[idx]), colWidths[i + 1]);
            });
            lines.push(row);
        });
        return lines.join('\n');
    }

    function buatPreviewPrompt(dataGrafik, promptUser, konteks) {
        const dataText = buatPreviewData(dataGrafik);
        return `Anda adalah analis keuangan yang membantu menganalisis data target dan realisasi.

${konteks || ''}

DATA GRAFIK:
${dataText}

PERTANYAAN / INSTRUKSI USER:
${promptUser || '(belum diisi)'}

Jawab dalam bahasa Indonesia, ringkas, dan berikan insight yang actionable.`;
    }

    const modal = document.getElementById('modalAiAnalisis');
    const btnOpen = document.getElementById('btnAnalisisAi');
    const btnClose = document.getElementById('btnCloseAi');
    const btnProses = document.getElementById('btnProsesAi');
    const elPrompt = document.getElementById('aiPrompt');
    const elHasil = document.getElementById('aiHasil');
    const elHasilTeks = document.getElementById('aiHasilTeks');
    const elError = document.getElementById('aiError');
    const elInfoEntitas = document.getElementById('aiInfoEntitas');
    const elInfoPeriode = document.getElementById('aiInfoPeriode');
    const elInfoCount = document.getElementById('aiInfoCount');
    const elDataPreview = document.getElementById('aiDataPreview');
    const elPromptPreview = document.getElementById('aiPromptPreview');
    const elSpinner = document.getElementById('aiLoadingSpinner');
    const elBtnLabel = document.getElementById('aiBtnLabel');
    const btnToggleData = document.getElementById('btnToggleData');
    const btnTogglePrompt = document.getElementById('btnTogglePrompt');

    let dataGrafikCache = null;

    function updatePreview() {
        if (!dataGrafikCache || !dataGrafikCache.data_grafik) return;
        const promptUser = elPrompt.value.trim();
        const konteks = `Entitas: ${dataGrafikCache.kdEntitas}, Periode: ${dataGrafikCache.tglAwal} s/d ${dataGrafikCache.tglAkhir}`;
        elDataPreview.textContent = buatPreviewData(dataGrafikCache.data_grafik);
        elPromptPreview.textContent = buatPreviewPrompt(dataGrafikCache.data_grafik, promptUser, konteks);
    }

    let dataVisible = true;
    btnToggleData.addEventListener('click', () => {
        dataVisible = !dataVisible;
        elDataPreview.style.display = dataVisible ? 'block' : 'none';
        btnToggleData.textContent = dataVisible ? 'Sembunyikan' : 'Tampilkan';
    });

    let promptVisible = true;
    btnTogglePrompt.addEventListener('click', () => {
        promptVisible = !promptVisible;
        elPromptPreview.style.display = promptVisible ? 'block' : 'none';
        btnTogglePrompt.textContent = promptVisible ? 'Sembunyikan' : 'Tampilkan';
    });

    btnOpen.addEventListener('click', () => {
        const info = kumpulkanDataGrafik();
        if (!info.data_grafik) {
            alert('Tidak ada data grafik di dashboard. Pastikan grafik sudah tampil.');
            return;
        }
        dataGrafikCache = info;
        elInfoEntitas.textContent = info.kdEntitas;
        elInfoPeriode.textContent = info.tglAwal + ' s/d ' + info.tglAkhir;
        elInfoCount.textContent = info.jumlahChart;

        elHasil.style.display = 'none';
        elError.style.display = 'none';
        elHasilTeks.textContent = '';
        elError.textContent = '';

        updatePreview();
        modal.style.display = 'block';
    });

    elPrompt.addEventListener('input', updatePreview);

    btnClose.addEventListener('click', () => { modal.style.display = 'none'; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.style.display === 'block') modal.style.display = 'none';
    });

    btnProses.addEventListener('click', async () => {
        const prompt = elPrompt.value.trim();
        if (!prompt) { alert('Prompt wajib diisi.'); return; }
        if (!dataGrafikCache || !dataGrafikCache.data_grafik) { alert('Data grafik tidak tersedia.'); return; }

        btnProses.disabled = true;
        btnProses.style.opacity = '0.6';
        elSpinner.style.display = 'inline';
        elBtnLabel.textContent = 'Memproses...';
        elHasil.style.display = 'none';
        elError.style.display = 'none';

        try {
            const response = await fetch('{{ route("ai.analisis") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    prompt: prompt,
                    konteks: `Entitas: ${dataGrafikCache.kdEntitas}, Periode: ${dataGrafikCache.tglAwal} s/d ${dataGrafikCache.tglAkhir}`,
                    data_grafik: dataGrafikCache.data_grafik,
                }),
            });

            // 🔽 Cek apakah respons JSON atau HTML
            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                const html = await response.text();
                let pesan = 'Server mengembalikan HTML (status ' + response.status + ')';
                const matchH1 = html.match(/<h1[^>]*>([^<]+)<\/h1>/i);
                const matchTitle = html.match(/<title[^>]*>([^<]+)<\/title>/i);
                if (matchH1) pesan = matchH1[1].trim();
                else if (matchTitle) pesan = matchTitle[1].trim();

                throw new Error(
                    'Status ' + response.status + ': ' + pesan +
                    '\n\nBuka F12 → Network → Response untuk detail lengkap.'
                );
            }

            const json = await response.json();

            if (json.success) {
                elHasil.style.display = 'block';
                elHasilTeks.textContent = json.teks;
            } else {
                elError.style.display = 'block';
                elError.textContent = '❌ ' + (json.error || 'Gagal memproses AI.');
            }
        } catch (err) {
            elError.style.display = 'block';
            elError.textContent = '❌ ' + err.message;
        } finally {
            btnProses.disabled = false;
            btnProses.style.opacity = '1';
            elSpinner.style.display = 'none';
            elBtnLabel.textContent = 'Kirim ke AI';
        }
    });
})();
</script>

@endsection