

<?php $__env->startSection('title', 'Lihat Grafik'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold">Lihat Grafik</h1>
            <p class="text-sm text-gray-500">Semua grafik aktif dari setting</p>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo e(route('setting-grafik.index')); ?>"
               class="px-3 py-1.5 rounded border text-sm hover:bg-gray-50">
                ⚙ Kelola Setting
            </a>
        </div>
    </div>

    <?php if($settings->isEmpty()): ?>
        <div class="bg-white p-8 rounded shadow text-center text-gray-500">
            Belum ada grafik aktif.
            <a href="<?php echo e(route('setting-grafik.create')); ?>" class="text-indigo-600 hover:underline">
                Buat setting grafik
            </a>
        </div>
    <?php else: ?>
        
        <div class="bg-white p-3 rounded shadow mb-4 flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Tanggal Awal</label>
                <input type="date" id="tglAwal" class="border rounded px-2 py-1 text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Tanggal Akhir</label>
                <input type="date" id="tglAkhir" class="border rounded px-2 py-1 text-sm">
            </div>
            <button type="button" id="btnTerapkan"
                    class="px-3 py-1.5 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700">
                Terapkan
            </button>
            <button type="button" id="btnReset"
                    class="px-3 py-1.5 rounded border text-sm hover:bg-gray-100">
                Bulan Ini
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white p-4 rounded shadow">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-sm"><?php echo e($s->judul); ?></h3>
                            <p class="text-[10px] text-gray-500">
                                <?php echo e($s->jenis_grafik); ?> • <?php echo e($s->periode); ?>

                            </p>
                        </div>
                        <a href="<?php echo e(route('setting-grafik.edit', $s)); ?>"
                           class="text-gray-400 hover:text-indigo-600 text-xs" title="Edit">✏️</a>
                    </div>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chart-<?php echo e($s->id); ?>"></canvas>
                    </div>
                    <p id="status-<?php echo e($s->id); ?>" class="text-[10px] text-gray-400 mt-1">Memuat...</p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const settings = <?php echo json_encode($settings->map(fn($s) => [
        'id'  => $s->id, 'url' => route('setting-grafik.api-data', $s)) ?>;

    const elAwal   = document.getElementById('tglAwal');
    const elAkhir  = document.getElementById('tglAkhir');
    const btnTerap = document.getElementById('btnTerapkan');
    const btnReset = document.getElementById('btnReset');

    if (!elAwal) return; // tidak ada setting aktif

    const PIE_COLORS = ['#2563eb','#16a34a','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];
    const charts = new Map();
    const fmtISO = (d) => d.toISOString().slice(0, 10);

    function setDefaultTanggal() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        elAwal.value  = fmtISO(firstDay);
        elAkhir.value = fmtISO(today);
    }

    function destroyChart(id) {
        if (charts.has(id)) {
            try { charts.get(id).destroy(); } catch (e) {}
            charts.delete(id);
        }
    }

    function mapType(jenis) {
        return ['line','bar','pie','doughnut'].includes(jenis)
            ? (jenis === 'area' ? 'line' : jenis)
            : 'line';
    }

    async function loadChart({ id, url }) {
        const canvas = document.getElementById('chart-' + id);
        const status = document.getElementById('status-' + id);
        if (!canvas) return;

        destroyChart(id);
        status.textContent = 'Memuat...';

        const u = new URL(url, window.location.origin);
        u.searchParams.set('tanggal_awal',  elAwal.value);
        u.searchParams.set('tanggal_akhir', elAkhir.value);

        try {
            const res = await fetch(u, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) {
                let msg = 'HTTP ' + res.status;
                try {
                    const j = await res.json();
                    if (j && (j.message || j.error)) msg = j.message || j.error;
                } catch (_) {}
                throw new Error(msg);
            }
            const data = await res.json();
            const jenis = data.setting?.jenis_grafik || 'line';
            const type  = mapType(jenis);
            const isPie = (type === 'pie' || type === 'doughnut');
            const labels   = data.labels || [];
            const datasets = data.datasets || [];

            let chartDatasets;
            if (isPie) {
                const dsReal = datasets[1] || datasets[0] || { label: 'Realisasi', data: [] };
                chartDatasets = [{
                    label: dsReal.label, data: dsReal.data,
                    backgroundColor: labels.map((_, i) => PIE_COLORS[i % PIE_COLORS.length]),
                    borderColor: '#fff', borderWidth: 2,
                }];
            } else {
                chartDatasets = datasets.map((ds, i) => ({
                    label: ds.label, data: ds.data,
                    borderColor: i === 0 ? '#2563eb' : '#16a34a',
                    backgroundColor: i === 0 ? 'rgba(37,99,235,0.15)' : 'rgba(22,163,74,0.15)',
                    tension: 0.3, fill: (type === 'line'), pointRadius: 2,
                }));
            }

            const chart = new Chart(canvas.getContext('2d'), {
                type,
                data: { labels, datasets: chartDatasets },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } },
                        tooltip: {
                            callbacks: {
                                label: (c) => {
                                    const v = c.parsed.y !== undefined ? c.parsed.y : c.parsed;
                                    return c.dataset.label + ': Rp ' + Number(v || 0).toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                    scales: isPie ? {} : {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'),
                                font: { size: 9 },
                            },
                        },
                        x: { ticks: { font: { size: 9 } } },
                    },
                },
            });

            charts.set(id, chart);
            status.textContent = labels.length + ' titik data';
        } catch (err) {
            status.textContent = '⚠️ ' + err.message;
        }
    }

    function loadAll() { settings.forEach(loadChart); }

    btnTerap.addEventListener('click', loadAll);
    btnReset.addEventListener('click', () => { setDefaultTanggal(); loadAll(); });

    setDefaultTanggal();
    loadAll();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/grafik/index.blade.php ENDPATH**/ ?>