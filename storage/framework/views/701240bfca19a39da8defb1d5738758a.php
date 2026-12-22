

<?php $__env->startSection('title', 'Setting Grafik Dinamik'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Setting Grafik Dinamik</h1>


<div class="bg-white p-6 rounded shadow max-w-4xl mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Entitas</label>
            <select id="filterEntitas" class="w-full border rounded px-3 py-2">
                <option value="">— Semua —</option>
                <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($e->kd_entitas); ?>"><?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Akun</label>
            <select id="filterAkun" class="w-full border rounded px-3 py-2">
                <option value="">— Semua —</option>
                <?php $__currentLoopData = $akunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($a->kd_akun); ?>"><?php echo e($a->kd_akun); ?> — <?php echo e($a->nama_akun); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Awal</label>
            <input type="date" id="filterTglAwal" value="<?php echo e(now()->startOfMonth()->toDateString()); ?>"
                   class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Akhir</label>
            <input type="date" id="filterTglAkhir" value="<?php echo e(now()->toDateString()); ?>"
                   class="w-full border rounded px-3 py-2">
        </div>
    </div>
    <div class="mt-4 flex gap-3">
        <button type="button" id="btnTerapkan"
                class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Terapkan Filter
        </button>
        <button type="button" id="btnAuto"
                class="px-4 py-2 rounded border hover:bg-gray-50">
            <span id="autoLabel">Auto-refresh: OFF</span>
        </button>
    </div>
</div>


<div class="bg-white p-6 rounded shadow max-w-6xl">
    <div class="flex justify-between items-center mb-3">
        <h2 class="font-semibold text-gray-700">Grafik Target vs Realisasi</h2>
        <span id="chartStatus" class="text-xs text-gray-500"></span>
    </div>
    <div class="relative h-96">
        <canvas id="grafikDinamik"></canvas>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const elEntitas  = document.getElementById('filterEntitas');
    const elAkun     = document.getElementById('filterAkun');
    const elTglAwal  = document.getElementById('filterTglAwal');
    const elTglAkhir = document.getElementById('filterTglAkhir');
    const elStatus   = document.getElementById('chartStatus');
    const elBtnAuto  = document.getElementById('btnAuto');
    const elAutoLbl  = document.getElementById('autoLabel');

    let chart = null;
    let autoTimer = null;

    const fmt = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 0, maximumFractionDigits: 0
    });

    async function muatData() {
        elStatus.textContent = 'Memuat...';

        const url = new URL(`<?php echo e(route('setting-grafik.api-data')); ?>`, window.location.origin);
        if (elEntitas.value)  url.searchParams.set('kd_entitas', elEntitas.value);
        if (elAkun.value)     url.searchParams.set('kd_akun', elAkun.value);
        url.searchParams.set('tanggal_awal', elTglAwal.value);
        url.searchParams.set('tanggal_akhir', elTglAkhir.value);

        try {
            const res = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            renderChart(data);
            elStatus.textContent = 'Terakhir dimuat: ' + new Date().toLocaleTimeString('id-ID');
        } catch (err) {
            elStatus.textContent = 'Gagal: ' + err.message;
        }
    }

    function renderChart(data) {
        const ctx = document.getElementById('grafikDinamik').getContext('2d');
        const cfg = {
            type: 'line',
            data: {
                labels: data.labels || [],
                datasets: [
                    {
                        label: 'Target',
                        data: data.target || [],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.1)',
                        tension: 0.3,
                        fill: true,
                    },
                    {
                        label: 'Realisasi',
                        data: data.realisasi || [],
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.1)',
                        tension: 0.3,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: (c) => c.dataset.label + ': ' + fmt(c.parsed.y),
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => fmt(v) },
                    },
                },
            },
        };

        if (chart) chart.destroy();
        chart = new Chart(ctx, cfg);
    }

    // Tombol terapkan
    document.getElementById('btnTerapkan').addEventListener('click', muatData);

    // Auto-refresh toggle
    elBtnAuto.addEventListener('click', () => {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
            elAutoLbl.textContent = 'Auto-refresh: OFF';
        } else {
            autoTimer = setInterval(muatData, 30000); // 30 detik
            elAutoLbl.textContent = 'Auto-refresh: ON (30s)';
            muatData();
        }
    });

    // Load awal
    muatData();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/setting-grafik/index.blade.php ENDPATH**/ ?>