@extends('layouts.app')
@section('title', 'Laporan Analisis')

@section('content')
<style>
    #btn-simpan-laporan, #btn-export-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        max-width: 100%;
        border: 0;
        border-radius: 0.25rem;
        background-color: #4359e8;
        color: #fff;
        font-size: 0.875rem;
        line-height: 1.25rem;
        cursor: pointer;
    }
    #btn-simpan-laporan:hover:not(:disabled), #btn-export-pdf:hover:not(:disabled) {
        background-color: #3548c7;
    }
    #btn-simpan-laporan:disabled, #btn-export-pdf:disabled {
        background-color: #5663ad;
        opacity: 1;
        cursor: not-allowed;
    }
    #btn-simpan-laporan::before, #btn-export-pdf::before {
        content: '';
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
        background: center / contain no-repeat;
    }
    #btn-simpan-laporan::before {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z'/%3E%3Cpath d='M17 21v-8H7v8M7 3v5h8'/%3E%3C/svg%3E");
    }
    #btn-export-pdf::before {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpath d='M14 2v6h6M8 13h8M8 17h8'/%3E%3C/svg%3E");
    }
</style>
<div class="max-w-7xl mx-auto">

    {{-- ===== HEADER LAPORAN ===== --}}
    <div class="mb-4 flex justify-between items-center flex-wrap gap-2">
        <div>
            <h1 class="text-xl font-bold text-gray-800">📄 Laporan Analisis Grafik</h1>
            <p class="text-xs text-gray-500 mt-1">
                Entitas: <strong>{{ $entitasTerpilih->nama_entitas ?? $kdEntitas }}</strong>
                ({{ $kdEntitas }})
                &nbsp;•&nbsp;
                Periode: <strong>{{ $tanggalAwal }}</strong> s/d <strong>{{ $tanggalAkhir }}</strong>
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.daftar') }}"
               class="text-xs px-3 py-1.5 rounded border border-indigo-300 text-indigo-600 hover:bg-indigo-50">
                📚 Daftar Laporan
            </a>
            <a href="{{ route('dashboard', ['kd_entitas' => $kdEntitas, 'tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}"
               class="text-xs px-3 py-1.5 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- ===== FORM LAPORAN ===== --}}
    <div class="mb-4 bg-white p-4 rounded shadow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Nomor Laporan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nomor-laporan"
                       value="{{ $laporanExisting->nomor_laporan ?? $nomorBaru }}"
                       class="w-full border rounded px-3 py-2 text-sm"
                       placeholder="LAP-20250115-001">
                <p class="text-[10px] text-gray-400 mt-1">Auto-generate, bisa diubah manual.</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Keterangan</label>
                <textarea id="keterangan-laporan" rows="2"
                          class="w-full border rounded px-3 py-2 text-sm"
                          placeholder="Keterangan / catatan laporan...">{{ $laporanExisting->keterangan ?? '' }}</textarea>
            </div>
        </div>

        <div class="mt-3 flex gap-2 items-center flex-wrap">
            <button type="button" id="btn-simpan-laporan"
                    class="bg-emerald-600 text-white px-4 py-2 rounded text-sm hover:bg-emerald-700 disabled:opacity-50">
                Simpan Laporan
            </button>

            <button type="button"
                    id="btn-export-pdf"
                    class="bg-red-600 text-white px-4 py-2 rounded text-sm hover:bg-red-700 inline-flex items-center gap-1
                           {{ $laporanExisting ? '' : 'opacity-50 cursor-not-allowed' }}"
                    data-pdf-url="{{ $laporanExisting ? route('laporan.pdf.post', $laporanExisting) : '' }}"
                    title="{{ $laporanExisting ? 'Download PDF laporan ini' : 'Simpan laporan dulu sebelum export PDF' }}"
                    {{ $laporanExisting ? '' : 'disabled' }}>
                Generate Laporan
            </button>

            <span id="laporan-status" class="text-xs text-gray-500 self-center"></span>
        </div>
    </div>

    {{-- ===== FILTER ===== --}}
    <form method="GET" class="mb-6 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-sm text-gray-700 mb-1">Entitas</label>
            <select name="kd_entitas" class="border rounded px-3 py-2">
                @foreach($entitasList as $e)
                    <option value="{{ $e->kd_entitas }}"
                        {{ $kdEntitas === $e->kd_entitas ? 'selected' : '' }}>
                        {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-700 mb-1">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}"
                   class="border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                   class="border rounded px-3 py-2">
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Tampilkan
        </button>
    </form>

    {{-- ===== RINGKASAN LABA RUGI (sama seperti dashboard) ===== --}}
    @if(isset($laba))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

            {{-- TARGET --}}
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-semibold text-sm text-gray-700 mb-2 border-b pb-1">
                    🎯 Target
                </h3>
                <table class="w-full text-xs">
                    <tbody>
                        @foreach($laba['detailTargetRoot'] as $d)
                            <tr class="border-b last:border-0">
                                <td class="py-1.5 text-gray-700">
                                    <span class="font-mono text-[10px] text-gray-400 mr-1">{{ $d['kd_akun'] ?? '' }}</span>
                                    {{ $d['nama_akun'] ?? '-' }}
                                </td>
                                <td class="py-1.5 text-right text-blue-700 font-medium">
                                     {{ number_format($d['nilai']['target'] ?? $d['nilai'] ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="border-t-2 border-gray-300 font-semibold">
                            <td class="py-2 text-gray-800">Laba Bersih</td>
                            <td class="py-2 text-right {{ ($laba['labaTarget'] ?? 0) >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($laba['labaTarget'] ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- REALISASI --}}
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-semibold text-sm text-gray-700 mb-2 border-b pb-1">
                    📈 Realisasi
                </h3>
                <table class="w-full text-xs">
                    <tbody>
                        @foreach($laba['detailRealisasiRoot'] as $d)
                            <tr class="border-b last:border-0">
                                <td class="py-1.5 text-gray-700">
                                    <span class="font-mono text-[10px] text-gray-400 mr-1">{{ $d['kd_akun'] ?? '' }}</span>
                                    {{ $d['nama_akun'] ?? '-' }}
                                </td>
                                <td class="py-1.5 text-right text-green-700 font-medium">
                                    @php $val = $d['nilai']['realisasi'] ?? $d['nilai'] ?? 0; @endphp
                                    @if($val == 0)
                                        —
                                    @else
                                        {{ number_format($val, 0, ',', '.') }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr class="border-t-2 border-gray-300 font-semibold">
                            <td class="py-2 text-gray-800">Laba Bersih</td>
                            <td class="py-2 text-right {{ ($laba['labaRealisasi'] ?? 0) >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($laba['labaRealisasi'] ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    @endif

    {{-- ===== TABEL RINGKASAN + TEXTAREA ANALISIS AI ===== --}}
    @if(isset($baris) && $baris->count() > 0)
        <div class="bg-white rounded shadow mb-6 overflow-x-auto">
            <div class="px-4 py-3 border-b flex justify-between items-center flex-wrap gap-2">
                <h2 class="font-semibold text-sm text-gray-700">
                    📊 Rincian Target & Realisasi per Akun
                </h2>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">{{ $baris->count() }} akun</span>

                    <button type="button"
                            class="btn-ai-tabel text-[10px] px-2 py-1 rounded border border-purple-300 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed"
                            data-setting-id="tabel"
                            title="Kirim data tabel ke AI untuk dianalisis">
                        🤖 Analisis AI Tabel
                    </button>

                    <button type="button"
                            class="btn-save-analisis-tabel text-[10px] px-2 py-1 rounded border border-emerald-300 text-emerald-600 hover:bg-emerald-50"
                            data-setting-id="tabel"
                            title="Simpan analisis tabel">
                        💾 Simpan
                    </button>
                </div>
            </div>

            <table class="min-w-full text-xs">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Kode</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Nama Akun</th>
                        <th class="px-3 py-2 text-right font-semibold text-gray-600">Target</th>
                        <th class="px-3 py-2 text-right font-semibold text-gray-600">Realisasi</th>
                        <th class="px-3 py-2 text-right font-semibold text-gray-600">Capaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($baris as $b)
                        @php
                            $akun  = $b['akun'];
                            $depth = $b['depth'] ?? 0;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-1.5 font-mono text-[11px] text-gray-500">
                                {{ $akun->kd_akun }}
                            </td>
                            <td class="px-3 py-1.5">
                                <span style="padding-left: {{ $depth * 16 }}px"
                                      class="{{ $depth === 0 ? 'font-semibold text-gray-800' : 'text-gray-700' }}">
                                    {{ $akun->nama_akun }}
                                </span>
                            </td>
                            <td class="px-3 py-1.5 text-right text-blue-700">
                                {{ number_format($b['target'], 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-1.5 text-right text-green-700">
                                {{ number_format($b['realisasi'], 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-1.5 text-right font-semibold
                                {{ $b['capaian'] === null ? 'text-gray-400' : ($b['capaian'] >= 100 ? 'text-green-600' : 'text-red-600') }}">
                                {{ $b['capaian'] !== null ? $b['capaian'] . '%' : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- TEXTAREA ANALISIS TABEL --}}
            <div class="px-4 py-3 border-t">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">📝 Analisis Tabel</label>
                <textarea id="analisis-tabel"
                          data-setting-id="tabel"
                          rows="3"
                          class="analisis-textarea w-full border rounded px-2 py-1.5 text-xs text-gray-700 focus:ring-2 focus:ring-purple-300 focus:border-purple-400 outline-none resize-y"
                          placeholder="Analisis tabel (bisa manual atau AI)...">{{ $analisisMap->get(0)->analisis ?? '' }}</textarea>
                <p class="text-[10px] text-gray-400 mt-1 analisis-status-tabel"></p>
            </div>
        </div>
    @endif

    {{-- ===== GRAFIK + TEXTAREA ANALISIS ===== --}}
    @if($settings->isEmpty())
        <div class="bg-white rounded shadow p-6 text-center text-gray-500 text-sm">
            Belum ada grafik aktif. Aktifkan di menu <strong>Setting Grafik</strong>.
        </div>
    @else
        <div id="grafikContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            @foreach($settings as $s)
                <div class="bg-white rounded shadow p-4 relative">
                    <div class="flex justify-between items-start mb-2 gap-2">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold text-sm text-gray-700 truncate" title="{{ $s->judul }}">
                                {{ $s->judul }}
                            </h3>
                            <p class="text-[10px] text-gray-400 font-mono">{{ $s->kode }}</p>
                        </div>
                        <div class="flex gap-1 shrink-0">
                            <a href="{{ route('setting-grafik.edit', $s) }}"
                               class="text-xs px-2 py-1 rounded border border-amber-300 text-amber-600 hover:bg-amber-50"
                               title="Edit setting grafik">✎</a>
                            <button type="button"
                                    class="btn-expand text-xs px-2 py-1 rounded border border-indigo-300 text-indigo-600 hover:bg-indigo-50"
                                    title="Perbesar grafik"
                                    data-chart-id="chart-{{ $s->id }}"
                                    data-judul="{{ $s->judul }}">⛶</button>
                        </div>
                    </div>

                    <div class="relative" style="height: 280px;">
                        <canvas id="chart-{{ $s->id }}"
                                data-setting-id="{{ $s->id }}"
                                data-api-url="{{ route('setting-grafik.api-data', $s) }}"
                                data-jenis="{{ $s->jenis_grafik }}"
                                data-mode="{{ $s->mode_perbandingan ?? 'single' }}"
                                data-periode="{{ $s->periode }}"></canvas>
                    </div>

                    <p class="text-[10px] text-gray-400 mt-1 preview-status-{{ $s->id }}">Memuat...</p>

                    <div class="mt-3 border-t pt-3">
                        <div class="flex justify-between items-center mb-1.5 gap-2">
                            <label class="text-[11px] font-semibold text-gray-600">📝 Analisis Grafik</label>
                            <div class="flex gap-1 shrink-0">
                                <button type="button"
                                        class="btn-ai text-[10px] px-2 py-1 rounded border border-purple-300 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                        data-setting-id="{{ $s->id }}"
                                        title="Kirim data grafik ke AI untuk dianalisis">🤖 Analisis AI</button>
                                <button type="button"
                                        class="btn-save-analisis text-[10px] px-2 py-1 rounded border border-emerald-300 text-emerald-600 hover:bg-emerald-50"
                                        data-setting-id="{{ $s->id }}"
                                        title="Simpan analisis">💾 Simpan</button>
                            </div>
                        </div>

                        <textarea id="analisis-{{ $s->id }}"
                                  data-setting-id="{{ $s->id }}"
                                  data-get-url="{{ route('grafik-analisis.show', $s) }}"
                                  data-save-url="{{ route('grafik-analisis.save', $s) }}"
                                  data-ai-url="{{ route('grafik-analisis.ai', $s) }}"
                                  rows="4"
                                  class="analisis-textarea w-full border rounded px-2 py-1.5 text-xs text-gray-700 focus:ring-2 focus:ring-purple-300 focus:border-purple-400 outline-none resize-y"
                                  placeholder="Tulis analisis manual atau klik 'Analisis AI' untuk generate otomatis...">{{ $analisisMap->get($s->id)->analisis ?? '' }}</textarea>

                        <p class="text-[10px] text-gray-400 mt-1 analisis-status-{{ $s->id }}"></p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===== SCRIPT ===== --}}
        <script>
        (function () {
            window.__laporanId = {{ $laporanExisting->id ?? 'null' }};

            function waitForChart(cb, tries = 0) {
                if (typeof Chart !== 'undefined') return cb();
                if (tries > 50) { console.error('Chart.js tidak ditemukan setelah 10 detik.'); return; }
                setTimeout(() => waitForChart(cb, tries + 1), 200);
            }

            waitForChart(() => {
                window.__chartDataCache = window.__chartDataCache || {};

                const PIE_COLORS = [
                    '#2563eb', '#16a34a', '#f59e0b', '#ef4444',
                    '#8b5cf6', '#06b6d4', '#ec4899', '#84cc16',
                ];

                function mapChartType(jenis) {
                    switch (jenis) {
                        case 'line':
                        case 'area':     return 'line';
                        case 'bar':      return 'bar';
                        case 'pie':      return 'pie';
                        case 'doughnut': return 'doughnut';
                        default:         return 'line';
                    }
                }

                function renderChart(canvas, data) {
                    const jenis = data.setting?.jenis_grafik || canvas.dataset.jenis || 'line';
                    const type  = mapChartType(jenis);
                    const isPie = (type === 'pie' || type === 'doughnut');
                    const labels   = data.labels   || [];
                    const datasets = data.datasets || [];

                    let chartDatasets;
                    if (isPie) {
                        const dsReal = datasets[1] || datasets[0] || { label: 'Realisasi', data: [] };
                        chartDatasets = [{
                            label: dsReal.label,
                            data: dsReal.data,
                            backgroundColor: labels.map((_, i) => PIE_COLORS[i % PIE_COLORS.length]),
                            borderColor: '#ffffff',
                            borderWidth: 2,
                        }];
                    } else {
                        chartDatasets = datasets.map((ds, i) => {
                            const isTarget = (i === 0);
                            return {
                                label: ds.label,
                                data: ds.data,
                                borderColor: isTarget ? '#2563eb' : '#16a34a',
                                backgroundColor: isTarget ? 'rgba(37,99,235,0.15)' : 'rgba(22,163,74,0.15)',
                                tension: 0.3,
                                fill: (type === 'line'),
                                pointRadius: 3,
                            };
                        });
                    }

                    return new Chart(canvas.getContext('2d'), {
                        type,
                        data: { labels, datasets: chartDatasets },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } },
                                tooltip: {
                                    callbacks: {
                                        label: (c) => {
                                            const val = c.parsed.y !== undefined ? c.parsed.y : c.parsed;
                                            return c.dataset.label + ': Rp ' + Number(val || 0).toLocaleString('id-ID');
                                        },
                                    },
                                },
                            },
                            scales: isPie ? {} : {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'),
                                        font: { size: 10 },
                                    },
                                },
                                x: { ticks: { font: { size: 10 } } },
                            },
                        },
                    });
                }

                async function loadChart(canvas) {
                    const status = document.querySelector('.preview-status-' + canvas.dataset.settingId);
                    if (status) status.textContent = 'Memuat...';

                    const url = new URL(canvas.dataset.apiUrl, window.location.origin);
                    const fAwal  = document.querySelector('input[name="tanggal_awal"]');
                    const fAkhir = document.querySelector('input[name="tanggal_akhir"]');
                    if (fAwal?.value)  url.searchParams.set('tanggal_awal',  fAwal.value);
                    if (fAkhir?.value) url.searchParams.set('tanggal_akhir', fAkhir.value);
                    if (canvas.dataset.mode)    url.searchParams.set('mode',    canvas.dataset.mode);
                    if (canvas.dataset.periode) url.searchParams.set('periode', canvas.dataset.periode);

                    try {
                        const res = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        if (!res.ok) {
                            let msg = 'HTTP ' + res.status;
                            try { const j = await res.json(); if (j.message || j.error) msg = j.message || j.error; } catch (_) {}
                            throw new Error(msg);
                        }
                        const data = await res.json();

                        window.__chartDataCache[canvas.dataset.settingId] = data;

                        const existing = Chart.getChart(canvas);
                        if (existing) existing.destroy();

                        renderChart(canvas, data);

                        if (status) {
                            status.textContent = (data.labels?.length || 0) + ' titik • ' +
                                new Date().toLocaleTimeString('id-ID');
                        }
                    } catch (err) {
                        if (status) status.textContent = '⚠️ ' + err.message;
                        console.error('Chart load error (' + canvas.id + '):', err);
                    }
                }

                document.querySelectorAll('canvas[data-setting-id]').forEach(loadChart);

                window.__reloadDashboardCharts = () => {
                    document.querySelectorAll('canvas[data-setting-id]').forEach((c) => {
                        const ex = Chart.getChart(c);
                        if (ex) ex.destroy();
                        loadChart(c);
                    });
                };

                function getFilterPeriode() {
                    return {
                        tanggal_awal:  document.querySelector('input[name="tanggal_awal"]')?.value  || null,
                        tanggal_akhir: document.querySelector('input[name="tanggal_akhir"]')?.value || null,
                    };
                }

                // ===== SIMPAN analisis grafik =====
                document.querySelectorAll('.btn-save-analisis').forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const settingId = btn.dataset.settingId;
                        const ta = document.getElementById('analisis-' + settingId);
                        if (!ta) return;

                        const periode = getFilterPeriode();
                        btn.disabled = true;
                        const originalText = btn.textContent;
                        btn.textContent = '⏳';

                        try {
                            const res = await fetch(ta.dataset.saveUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                                body: JSON.stringify({
                                    analisis: ta.value,
                                    tanggal_awal:  periode.tanggal_awal,
                                    tanggal_akhir: periode.tanggal_akhir,
                                    laporan_id:    window.__laporanId,
                                }),
                            });

                            const text = await res.text();
                            let json;
                            try { json = JSON.parse(text); } catch (_) {
                                throw new Error('Server return non-JSON (HTTP ' + res.status + '): ' + text.slice(0, 200));
                            }

                            const status = document.querySelector('.analisis-status-' + settingId);
                            if (res.ok && json.ok) {
                                if (status) status.textContent = '✅ Tersimpan • ' + new Date().toLocaleTimeString('id-ID');
                            } else {
                                const msg = json.message || json.error || ('HTTP ' + res.status);
                                if (status) status.textContent = '⚠️ ' + msg;
                            }
                        } catch (e) {
                            const status = document.querySelector('.analisis-status-' + settingId);
                            if (status) status.textContent = '⚠️ ' + e.message;
                        } finally {
                            btn.disabled = false;
                            btn.textContent = originalText;
                        }
                    });
                });

                // ===== AI grafik =====
                document.querySelectorAll('.btn-ai').forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const settingId = btn.dataset.settingId;
                        const ta = document.getElementById('analisis-' + settingId);
                        if (!ta) return;

                        const chartData = window.__chartDataCache?.[settingId];
                        if (!chartData) {
                            const status = document.querySelector('.analisis-status-' + settingId);
                            if (status) status.textContent = '⚠️ Data grafik belum siap';
                            return;
                        }

                        const periode = getFilterPeriode();
                        btn.disabled = true;
                        const originalText = btn.textContent;
                        btn.textContent = '⏳ AI...';

                        const status = document.querySelector('.analisis-status-' + settingId);
                        if (status) status.textContent = '⏳ Mengirim ke AI...';

                        try {
                            const res = await fetch(ta.dataset.aiUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                                body: JSON.stringify({
                                    chart_data: {
                                        labels:   chartData.labels   || [],
                                        datasets: chartData.datasets || [],
                                    },
                                    tanggal_awal:  periode.tanggal_awal,
                                    tanggal_akhir: periode.tanggal_akhir,
                                    laporan_id:    window.__laporanId,
                                }),
                            });

                            const text = await res.text();
                            let json;
                            try { json = JSON.parse(text); } catch (_) {
                                throw new Error('Server return non-JSON (HTTP ' + res.status + '): ' + text.slice(0, 200));
                            }

                            if (res.ok && json.ok) {
                                ta.value = json.analisis;
                                if (status) {
                                    status.textContent = '🤖 AI (' + (json.model || '') + ') • ' +
                                        new Date().toLocaleTimeString('id-ID');
                                }
                            } else {
                                const msg = json.message || json.error || ('HTTP ' + res.status);
                                if (status) status.textContent = '⚠️ ' + msg;
                            }
                        } catch (e) {
                            if (status) status.textContent = '⚠️ ' + e.message;
                        } finally {
                            btn.disabled = false;
                            btn.textContent = originalText;
                        }
                    });
                });

                // ===== SIMPAN analisis TABEL =====
                document.querySelectorAll('.btn-save-analisis-tabel').forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const ta = document.getElementById('analisis-tabel');
                        if (!ta) return;

                        const status = document.querySelector('.analisis-status-tabel');
                        const periode = getFilterPeriode();

                        if (! window.__laporanId) {
                            if (status) status.textContent = '⚠️ Simpan Laporan dulu sebelum simpan analisis';
                            return;
                        }

                        btn.disabled = true;
                        const originalText = btn.textContent;
                        btn.textContent = '⏳';

                        try {
                            const res = await fetch('{{ route('grafik-analisis.save', ['settingGrafik' => 0]) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                                body: JSON.stringify({
                                    analisis: ta.value,
                                    tanggal_awal:  periode.tanggal_awal,
                                    tanggal_akhir: periode.tanggal_akhir,
                                    laporan_id:    window.__laporanId,
                                }),
                            });

                            const text = await res.text();
                            let json;
                            try { json = JSON.parse(text); } catch (_) {
                                throw new Error('Server return non-JSON (HTTP ' + res.status + '): ' + text.slice(0, 200));
                            }

                            if (res.ok && json.ok) {
                                if (status) status.textContent = '✅ Tersimpan • ' + new Date().toLocaleTimeString('id-ID');
                            } else {
                                const msg = json.message || json.error || ('HTTP ' + res.status);
                                if (status) status.textContent = '⚠️ ' + msg;
                            }
                        } catch (e) {
                            if (status) status.textContent = '⚠️ ' + e.message;
                        } finally {
                            btn.disabled = false;
                            btn.textContent = originalText;
                        }
                    });
                });

                // ===== AI TABEL =====
                document.querySelectorAll('.btn-ai-tabel').forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const ta = document.getElementById('analisis-tabel');
                        if (!ta) return;

                        const rows = [];
                        document.querySelectorAll('table.min-w-full tbody tr').forEach(tr => {
                            const cells = tr.querySelectorAll('td');
                            if (cells.length >= 5) {
                                rows.push({
                                    kode: cells[0].textContent.trim(),
                                    nama: cells[1].textContent.trim(),
                                    target: cells[2].textContent.trim(),
                                    realisasi: cells[3].textContent.trim(),
                                    capaian: cells[4].textContent.trim(),
                                });
                            }
                        });

                        if (rows.length === 0) {
                            const status = document.querySelector('.analisis-status-tabel');
                            if (status) status.textContent = '⚠️ Tabel kosong';
                            return;
                        }

                        const periode = getFilterPeriode();
                        btn.disabled = true;
                        const originalText = btn.textContent;
                        btn.textContent = '⏳ AI...';

                        const status = document.querySelector('.analisis-status-tabel');
                        if (status) status.textContent = '⏳ Mengirim ke AI...';

                        try {
                            const res = await fetch('{{ route('grafik-analisis.ai', ['settingGrafik' => 0]) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                                body: JSON.stringify({
                                    chart_data: {
                                        labels:   rows.map(r => r.nama),
                                        datasets: [
                                            { label: 'Target',    data: rows.map(r => parseFloat(r.target.replace(/\./g, '')) || 0) },
                                            { label: 'Realisasi', data: rows.map(r => parseFloat(r.realisasi.replace(/\./g, '')) || 0) },
                                        ],
                                    },
                                    tanggal_awal:  periode.tanggal_awal,
                                    tanggal_akhir: periode.tanggal_akhir,
                                    laporan_id:    window.__laporanId,
                                }),
                            });

                            const text = await res.text();
                            let json;
                            try { json = JSON.parse(text); } catch (_) {
                                throw new Error('Server return non-JSON (HTTP ' + res.status + '): ' + text.slice(0, 200));
                            }

                            if (res.ok && json.ok) {
                                ta.value = json.analisis;
                                if (status) {
                                    status.textContent = '🤖 AI (' + (json.model || '') + ') • ' +
                                        new Date().toLocaleTimeString('id-ID');
                                }
                            } else {
                                const msg = json.message || json.error || ('HTTP ' + res.status);
                                if (status) status.textContent = '⚠️ ' + msg;
                            }
                        } catch (e) {
                            if (status) status.textContent = '⚠️ ' + e.message;
                        } finally {
                            btn.disabled = false;
                            btn.textContent = originalText;
                        }
                    });
                });
            });
        })();

        // ===== SIMPAN LAPORAN =====
        document.getElementById('btn-simpan-laporan')?.addEventListener('click', async function () {
            const nomor  = document.getElementById('nomor-laporan').value.trim();
            const ket    = document.getElementById('keterangan-laporan').value.trim();
            const status = document.getElementById('laporan-status');

            if (!nomor) {
                status.textContent = '⚠️ Nomor laporan wajib diisi';
                return;
            }

            this.disabled = true;
            status.textContent = '⏳ Menyimpan...';

            try {
                const res = await fetch('{{ route('laporan.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({
                        nomor_laporan: nomor,
                        kd_entitas:    '{{ $kdEntitas }}',
                        tanggal_awal:  '{{ $tanggalAwal }}',
                        tanggal_akhir: '{{ $tanggalAkhir }}',
                        keterangan:    ket,
                    }),
                });
                const json = await res.json();
                if (json.ok) {
                    window.__laporanId = json.laporan.id;

                    const pdfBtn = document.getElementById('btn-export-pdf');
                    if (pdfBtn) {
                        pdfBtn.dataset.pdfUrl = '{{ url('/laporan/__ID__/pdf') }}'.replace('__ID__', json.laporan.id);
                        pdfBtn.disabled = false;
                        pdfBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        pdfBtn.title = 'Download PDF laporan ini';
                    }

                    status.textContent = '✅ Laporan ' + json.laporan.nomor_laporan + ' tersimpan • ' +
                        new Date().toLocaleTimeString('id-ID');
                } else {
                    status.textContent = '⚠️ ' + (json.message || 'Gagal menyimpan laporan');
                }
            } catch (e) {
                status.textContent = '⚠️ ' + e.message;
            } finally {
                this.disabled = false;
            }
        });

        // ===== EXPORT PDF =====
        document.getElementById('btn-export-pdf')?.addEventListener('click', async function () {
            if (this.disabled) return;

            const pdfUrl = this.dataset.pdfUrl;
            if (!pdfUrl) {
                alert('Simpan laporan dulu sebelum export PDF.');
                return;
            }

            const btn = this;
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = '⏳ Menyiapkan PDF...';

            try {
                const charts = {};
                document.querySelectorAll('canvas[data-setting-id]').forEach(canvas => {
                    const settingId = canvas.dataset.settingId;
                    try {
                        const chart = Chart.getChart(canvas);
                        const off = document.createElement('canvas');
                        off.width  = canvas.width  || 800;
                        off.height = canvas.height || 400;
                        const ctx = off.getContext('2d');
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, off.width, off.height);

                        if (chart) {
                            const base64 = chart.toBase64Image('image/png', 1);
                            charts[settingId] = base64;
                        } else {
                            ctx.drawImage(canvas, 0, 0);
                            charts[settingId] = off.toDataURL('image/png');
                        }
                    } catch (e) {
                        console.warn('Gagal capture chart ' + settingId, e);
                    }
                });

                const res = await fetch(pdfUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/pdf, application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ charts }),
                });

                if (!res.ok) {
                    let msg = 'HTTP ' + res.status;
                    try {
                        const text = await res.text();
                        msg += ': ' + text.slice(0, 300);
                    } catch (_) {}
                    throw new Error(msg);
                }

                const blob = await res.blob();
                const url  = URL.createObjectURL(blob);

                const cd = res.headers.get('Content-Disposition') || '';
                const m  = cd.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                let filename = 'Laporan.pdf';
                if (m && m[1]) filename = m[1].replace(/['"]/g, '').replace(/^UTF-8''/, '');

                const a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);

                btn.textContent = '✅ PDF ter-download';
                setTimeout(() => { btn.textContent = originalText; }, 2000);
            } catch (e) {
                console.error('Export PDF error:', e);
                alert('Gagal export PDF: ' + e.message);
                btn.textContent = originalText;
            } finally {
                btn.disabled = false;
            }
        });
        </script>
    @endif
</div>
@endsection
