

<?php $__env->startSection('title', 'Preview: ' . $setting->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-xl font-bold"><?php echo e($setting->judul); ?></h1>
            <p class="text-xs text-gray-500">Kode: <?php echo e($setting->kode); ?></p>
        </div>
        <a href="<?php echo e(route('setting-grafik.index')); ?>"
           class="px-3 py-1.5 rounded border text-sm hover:bg-gray-50">&larr; Kembali</a>
    </div>

    
    <div class="bg-white p-4 rounded shadow mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Awal</label>
            <input type="date" id="tglAwal" class="border rounded px-2 py-1 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Akhir</label>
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

    <div class="bg-white p-4 rounded shadow">
        <div class="relative" style="height: 420px;">
            <canvas id="chartPreview"></canvas>
        </div>
        <p id="previewStatus" class="text-xs text-gray-500 mt-2"></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const apiUrl      = "<?php echo e(route('setting-grafik.api-data', $setting)); ?>";
    const elCanvas    = document.getElementById('chartPreview');
    const elStatus    = document.getElementById('previewStatus');
    const elTglAwal   = document.getElementById('tglAwal');
    const elTglAkhir  = document.getElementById('tglAkhir');
    const btnTerapkan = document.getElementById('btnTerapkan');
    const btnReset    = document.getElementById('btnReset');

    let chartInstance = null;

    const fmtISO = (d) => d.toISOString().slice(0, 10);

    function setDefaultTanggal() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        elTglAwal.value  = fmtISO(firstDay);
        elTglAkhir.value = fmtISO(today);
    }

    function destroyChart() {
        if (chartInstance) {
            try { chartInstance.destroy(); } catch (e) {}
            chartInstance = null;
        }
    }

    async function loadPreview() {
        destroyChart();
        elStatus.textContent = 'Memuat...';

        if (!elTglAwal.value)  setDefaultTanggal();
        if (!elTglAkhir.value) elTglAkhir.value = fmtISO(new Date());

        if (elTglAwal.value > elTglAkhir.value) {
            elStatus.textContent = '⚠️ Tanggal awal harus ≤ tanggal akhir.';
            return;
        }

        const u = new URL(apiUrl, window.location.origin);
        u.searchParams.set('tanggal_awal',  elTglAwal.value);
        u.searchParams.set('tanggal_akhir', elTglAkhir.value);

        try {
            const res = await fetch(u, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                let msg = 'HTTP ' + res.status;
                try { const j = await res.json(); if (j.message || j.error) msg = j.message || j.error; } catch (_) {}
                throw new Error(msg);
            }
            const data = await res.json();
            renderChart(data);
            elStatus.textContent = 'Periode ' + elTglAwal.value + ' → ' + elTglAkhir.value +
                ' • ' + (data.labels ? data.labels.length : 0) + ' titik data';
        } catch (err) {
            elStatus.textContent = '⚠️ Gagal: ' + err.message;
        }
    }

    function renderChart(data) {
        destroyChart();
        const jenis = data.setting?.jenis_grafik || 'line';
        const type  = ['line','area','bar','pie','doughnut'].includes(jenis)
            ? (jenis === 'area' ? 'line' : jenis) : 'line';
        const isPie = (type === 'pie' || type === 'doughnut');

        const labels = data.labels || [];
        const datasets = data.datasets || [];
        const PIE_COLORS = ['#2563eb','#16a34a','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];

        let chartDatasets;
        if (isPie) {
            const dsReal = datasets[1] || datasets[0] || { label: 'Realisasi', data: [] };
            chartDatasets = [{
                label: dsReal.label, data: dsReal.data,
                backgroundColor: labels.map((_, i) => PIE_COLORS[i % PIE_COLORS.length]),
                borderColor: '#ffffff', borderWidth: 2,
            }];
        } else {
            chartDatasets = datasets.map((ds, i) => ({
                label: ds.label, data: ds.data,
                borderColor: i === 0 ? '#2563eb' : '#16a34a',
                backgroundColor: i === 0 ? 'rgba(37,99,235,0.15)' : 'rgba(22,163,74,0.15)',
                tension: 0.3, fill: (type === 'line'), pointRadius: 3,
            }));
        }

        chartInstance = new Chart(elCanvas.getContext('2d'), {
            type,
            data: { labels, datasets: chartDatasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: isPie ? {} : {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID') },
                    },
                },
            },
        });
    }

    btnTerapkan.addEventListener('click', loadPreview);
    btnReset.addEventListener('click', () => { setDefaultTanggal(); loadPreview(); });

    setDefaultTanggal();
    loadPreview();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/setting/grafik/preview.blade.php ENDPATH**/ ?>