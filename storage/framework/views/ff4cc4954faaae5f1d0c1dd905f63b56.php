


<?php if($settings->isEmpty()): ?>
    <div class="bg-white rounded shadow p-6 text-center text-gray-500 text-sm">
        Belum ada grafik aktif. Aktifkan di menu <strong>Setting Grafik</strong>.
    </div>
<?php else: ?>
    <div id="grafikContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded shadow p-4 relative">
                
                <div class="flex justify-between items-start mb-2 gap-2">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-semibold text-sm text-gray-700 truncate" title="<?php echo e($s->judul); ?>">
                            <?php echo e($s->judul); ?>

                        </h3>
                        <p class="text-[10px] text-gray-400 font-mono"><?php echo e($s->kode); ?></p>
                    </div>

                    
                    <div class="flex gap-1 shrink-0">
                        
                        <a href="<?php echo e(route('setting-grafik.edit', $s)); ?>"
                           class="text-xs px-2 py-1 rounded border border-amber-300 text-amber-600 hover:bg-amber-50"
                           title="Edit setting grafik">
                            ✎
                        </a>

                        
                        <button type="button"
                                class="btn-expand text-xs px-2 py-1 rounded border border-indigo-300 text-indigo-600 hover:bg-indigo-50"
                                title="Perbesar grafik"
                                data-chart-id="chart-<?php echo e($s->id); ?>"
                                data-judul="<?php echo e($s->judul); ?>">
                            ⛶
                        </button>
                    </div>
                </div>

                
                <div class="relative" style="height: 280px;">
                    <canvas id="chart-<?php echo e($s->id); ?>"
                            data-setting-id="<?php echo e($s->id); ?>"
                            data-api-url="<?php echo e(route('setting-grafik.api-data', $s)); ?>"
                            data-jenis="<?php echo e($s->jenis_grafik); ?>"
                            data-mode="<?php echo e($s->mode_perbandingan ?? 'single'); ?>"
                            data-periode="<?php echo e($s->periode); ?>"></canvas>
                </div>

                <p class="text-[10px] text-gray-400 mt-1 preview-status-<?php echo e($s->id); ?>">
                    Memuat...
                </p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <script>
    (function () {
        function waitForChart(cb, tries = 0) {
            if (typeof Chart !== 'undefined') return cb();
            if (tries > 50) { console.error('Chart.js tidak ditemukan setelah 10 detik.'); return; }
            setTimeout(() => waitForChart(cb, tries + 1), 200);
        }

        waitForChart(() => {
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
                const jenis = data.setting?.jenis_grafik
                           || canvas.dataset.jenis
                           || 'line';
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
        });
    })();
    </script>
<?php endif; ?><?php /**PATH /var/www/bindaud/resources/views/dashboard/_grafik.blade.php ENDPATH**/ ?>