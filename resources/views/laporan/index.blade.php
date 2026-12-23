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
        opacity: 0.5;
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

    {{-- ===== FORM LAPORAN: NOMOR + KETERANGAN ===== --}}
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

            {{-- 🔽 TOMBOL EXPORT PDF: capture canvas → POST base64 → download blob --}}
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

    {{-- ===== GRAFIK + TEXTAREA ANALISIS ===== --}}
    @if($settings->isEmpty())
        <div class="bg-white rounded shadow p-6 text-center text-gray-500 text-sm">
            Belum ada grafik aktif. Aktifkan di menu <strong>Setting Grafik</strong>.
        </div>
    @else
        <div id="grafikContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            @foreach($settings as $s)
                <div class="bg-white rounded shadow p-4 relative">
                    {{-- HEADER CARD --}}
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

                    {{-- CANVAS --}}
                    <div class="relative" style="height: 280px;">
                        <canvas id="chart-{{ $s->id }}"
                                data-setting-id="{{ $s->id }}"
                                data-api-url="{{ route('setting-grafik.api-data', $s) }}"
                                data-jenis="{{ $s->jenis_grafik }}"
                                data-mode="{{ $s->mode_perbandingan ?? 'single' }}"
                                data-periode="{{ $s->periode }}"></canvas>
                    </div>

                    <p class="text-[10px] text-gray-400 mt-1 preview-status-{{ $s->id }}">Memuat...</p>

                    {{-- TEXTAREA ANALISIS + TOMBOL AI --}}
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
                                  placeholder="Tulis analisis manual atau klik 'Analisis AI' untuk generate otomatis..."></textarea>

                        <p class="text-[10px] text-gray-400 mt-1 analisis-status-{{ $s->id }}"></p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===== SCRIPT RENDER CHART + ANALISIS + SIMPAN LAPORAN + EXPORT PDF ===== --}}
        <script>
        (function () {
            // ID laporan yang sedang aktif (null jika belum disimpan)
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

                // ===== ANALISIS: load, save, AI =====
                function getFilterPeriode() {
                    return {
                        tanggal_awal:  document.querySelector('input[name="tanggal_awal"]')?.value  || null,
                        tanggal_akhir: document.querySelector('input[name="tanggal_akhir"]')?.value || null,
                    };
                }

                async function loadAnalisis(textarea) {
                    const url = new URL(textarea.dataset.getUrl, window.location.origin);
                    const periode = getFilterPeriode();
                    if (periode.tanggal_awal)  url.searchParams.set('tanggal_awal',  periode.tanggal_awal);
                    if (periode.tanggal_akhir) url.searchParams.set('tanggal_akhir', periode.tanggal_akhir);

                    try {
                        const res = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        if (!res.ok) return;
                        const json = await res.json();
                        if (json.analisis) {
                            textarea.value = json.analisis;
                            const status = document.querySelector('.analisis-status-' + textarea.dataset.settingId);
                            if (status && json.ai_generated_at) {
                                status.textContent = 'AI: ' + new Date(json.ai_generated_at).toLocaleString('id-ID');
                            }
                        }
                    } catch (e) { console.error('loadAnalisis error:', e); }
                }

                document.querySelectorAll('.analisis-textarea').forEach(loadAnalisis);

                // Tombol SIMPAN analisis per grafik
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
                            const json = await res.json();
                            const status = document.querySelector('.analisis-status-' + settingId);
                            if (json.ok) {
                                if (status) status.textContent = '✅ Tersimpan • ' + new Date().toLocaleTimeString('id-ID');
                            } else {
                                if (status) status.textContent = '⚠️ Gagal menyimpan';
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

                // Tombol AI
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

                            const json = await res.json();
                            if (json.ok) {
                                ta.value = json.analisis;
                                if (status) {
                                    status.textContent = '🤖 AI (' + (json.model || '') + ') • ' +
                                        new Date().toLocaleTimeString('id-ID');
                                }
                            } else {
                                if (status) status.textContent = '⚠️ ' + (json.message || 'AI gagal');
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

        // ===== SIMPAN LAPORAN (header: nomor + keterangan) =====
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

                    // Aktifkan tombol PDF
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

        // ===== EXPORT PDF: capture canvas → kirim base64 ke server → download blob =====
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
                // Kumpulkan semua canvas yang sudah ter-render
                const charts = {};
                document.querySelectorAll('canvas[data-setting-id]').forEach(canvas => {
                    const settingId = canvas.dataset.settingId;
                    try {
                        const chart = Chart.getChart(canvas);
                        const off = document.createElement('canvas');
                        off.width  = canvas.width  || 800;
                        off.height = canvas.height || 400;
                        const ctx = off.getContext('2d');

                        // Background putih agar tidak transparan di PDF
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, off.width, off.height);

                        // Gambar ulang canvas ke offscreen
                        if (chart) {
                            // Chart.js v3/v4: gunakan toBase64Image untuk hasil bersih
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

                // Kirim ke server via POST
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

                // Terima blob PDF → download
                const blob = await res.blob();
                const url  = URL.createObjectURL(blob);

                // Ambil nama file dari Content-Disposition jika ada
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
