


<?php $__env->startSection('title', 'Setting Grafik'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">

    
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold">Setting Grafik</h1>
            <p class="text-sm text-gray-500">Konfigurasi grafik dinamis dashboard</p>
        </div>
        <a href="<?php echo e(route('setting-grafik.create')); ?>"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
            + Tambah
        </a>
    </div>

    
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                <tr>
                    <th class="px-3 py-2 text-left">Kode</th>
                    <th class="px-3 py-2 text-left">Judul</th>
                    <th class="px-3 py-2 text-left">Jenis</th>
                    
                    <th class="px-3 py-2 text-left">Mode / Periode</th>
                    <th class="px-3 py-2 text-left">Filter</th>
                    <th class="px-3 py-2 text-center">Urut</th>
                    <th class="px-3 py-2 text-center">Aktif</th>
                    <th class="px-3 py-2 text-right sticky right-0 bg-gray-50">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php $__empty_1 = true; $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-mono text-xs whitespace-nowrap">
                            <?php echo e($s->kode); ?>

                        </td>
                        <td class="px-3 py-2 max-w-[220px] truncate" title="<?php echo e($s->judul); ?>">
                            <?php echo e($s->judul); ?>

                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded text-xs bg-indigo-50 text-indigo-700">
                                <?php echo e($s->jenis_grafik); ?>

                            </span>
                        </td>

                        
                        <td class="px-3 py-2 whitespace-nowrap">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-xs text-gray-700">
                                    <?php echo e($s->mode_perbandingan ?? 'single'); ?>

                                </span>
                                <span class="text-[10px] text-gray-500">
                                    <?php echo e($s->periode); ?>

                                </span>
                            </div>
                        </td>

                        
                        <td class="px-3 py-2 text-xs text-gray-600 whitespace-nowrap">
                            <?php if($s->kd_akun): ?>
                                <span class="text-gray-800">Akun <?php echo e($s->kd_akun); ?></span>
                            <?php elseif($s->group_akun): ?>
                                <span class="text-gray-800">Group <?php echo e($s->group_akun); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400">Semua Akun</span>
                            <?php endif; ?>
                            <?php if($s->kd_entitas): ?>
                                <br><span class="text-gray-500">Entitas <?php echo e($s->kd_entitas); ?></span>
                            <?php endif; ?>
                        </td>

                        <td class="px-3 py-2 text-center text-xs">
                            <?php echo e($s->urutan); ?>

                        </td>

                        
                        <td class="px-3 py-2 text-center">
                            <form action="<?php echo e(route('setting-grafik.toggle-aktif', $s)); ?>"
                                  method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                        title="<?php echo e($s->aktif ? 'Nonaktifkan' : 'Aktifkan'); ?>"
                                        class="inline-flex items-center justify-center w-6 h-6 rounded-full
                                               <?php echo e($s->aktif ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400'); ?>">
                                    <?php echo e($s->aktif ? '●' : '○'); ?>

                                </button>
                            </form>
                        </td>

                        
                        <td class="px-3 py-2 text-right whitespace-nowrap sticky right-0 bg-white">
                            <div class="flex items-center justify-end gap-1">
                                
                                <button type="button"
                                        class="btn-preview w-7 h-7 inline-flex items-center justify-center rounded border border-indigo-300 text-indigo-600 hover:bg-indigo-50"
                                        title="Preview"
                                        data-id="<?php echo e($s->id); ?>"
                                        data-kode="<?php echo e($s->kode); ?>"
                                        data-judul="<?php echo e($s->judul); ?>"
                                        data-url="<?php echo e(route('setting-grafik.api-data', $s)); ?>">
                                    👁
                                </button>

                                
                                <a href="<?php echo e(route('setting-grafik.edit', $s)); ?>"
                                   title="Edit"
                                   class="w-7 h-7 inline-flex items-center justify-center rounded border hover:bg-gray-50">
                                    ✏️
                                </a>

                                
                                <form action="<?php echo e(route('setting-grafik.destroy', $s)); ?>" method="POST"
                                      class="inline" onsubmit="return confirm('Hapus setting ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            title="Hapus"
                                            class="w-7 h-7 inline-flex items-center justify-center rounded border border-red-300 text-red-600 hover:bg-red-50">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="px-3 py-8 text-center text-gray-500 text-sm">
                            Belum ada setting grafik.
                            <a href="<?php echo e(route('setting-grafik.create')); ?>"
                               class="text-indigo-600 hover:underline">Tambah sekarang</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if(method_exists($settings, 'links')): ?>
        <div class="mt-3"><?php echo e($settings->links()); ?></div>
    <?php endif; ?>
</div>


<div id="modalPreview"
     class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded shadow-lg w-full max-w-4xl">
        <div class="flex justify-between items-center px-4 py-3 border-b">
            <div>
                <h3 class="font-semibold" id="modalPreviewJudul">Preview</h3>
                <p class="text-xs text-gray-500" id="modalPreviewKode"></p>
            </div>
            <button type="button" id="btnClosePreview"
                    class="text-gray-500 hover:text-gray-800 text-xl leading-none">&times;</button>
        </div>

        
        <div class="px-4 py-3 border-b bg-gray-50 flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Awal</label>
                <input type="date" id="previewTglAwal" class="border rounded px-2 py-1 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Akhir</label>
                <input type="date" id="previewTglAkhir" class="border rounded px-2 py-1 text-sm">
            </div>
            <button type="button" id="btnTerapkanTanggal"
                    class="px-3 py-1.5 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700">
                Terapkan
            </button>
            <button type="button" id="btnResetTanggal"
                    class="px-3 py-1.5 rounded border text-sm hover:bg-gray-100">
                Bulan Ini
            </button>
        </div>

        <div class="p-4">
            <div class="relative" style="height: 380px;">
                <canvas id="chartPreviewIndex"></canvas>
            </div>
            <p id="previewStatusIndex" class="text-xs text-gray-500 mt-2"></p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const modal    = document.getElementById('modalPreview');
    const elJudul  = document.getElementById('modalPreviewJudul');
    const elKode   = document.getElementById('modalPreviewKode');
    const elCanvas = document.getElementById('chartPreviewIndex');
    const elStatus = document.getElementById('previewStatusIndex');
    const btnClose = document.getElementById('btnClosePreview');

    const elTglAwal   = document.getElementById('previewTglAwal');
    const elTglAkhir  = document.getElementById('previewTglAkhir');
    const btnTerapkan = document.getElementById('btnTerapkanTanggal');
    const btnReset    = document.getElementById('btnResetTanggal');

    let currentPreviewUrl = null;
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

    const PIE_COLORS = [
        '#2563eb', '#16a34a', '#f59e0b', '#ef4444',
        '#8b5cf6', '#06b6d4', '#ec4899', '#84cc16',
    ];

    async function loadPreview(url) {
        currentPreviewUrl = url;
        destroyChart();
        elStatus.textContent = 'Memuat...';

        if (!elTglAwal.value)  setDefaultTanggal();
        if (!elTglAkhir.value) elTglAkhir.value = fmtISO(new Date());

        if (elTglAwal.value > elTglAkhir.value) {
            elStatus.textContent = '⚠️ Tanggal awal harus ≤ tanggal akhir.';
            return;
        }

        const u = new URL(url, window.location.origin);
        u.searchParams.set('tanggal_awal',  elTglAwal.value);
        u.searchParams.set('tanggal_akhir', elTglAkhir.value);

        try {
            const res = await fetch(u, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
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
            renderChart(data);

            const jml = (data.labels ? data.labels.length : 0);
            elStatus.textContent =
                'Periode ' + elTglAwal.value + ' → ' + elTglAkhir.value +
                ' • ' + jml + ' titik data • ' +
                new Date().toLocaleTimeString('id-ID');
        } catch (err) {
            elStatus.textContent = '⚠️ Gagal: ' + err.message;
            destroyChart();
        }
    }

    async function bukaPreview(url, judul, kode) {
        elJudul.textContent = judul || 'Preview';
        elKode.textContent  = kode ? ('Kode: ' + kode) : '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setDefaultTanggal();
        await loadPreview(url);
    }

    function renderChart(data) {
        destroyChart();
        const ctx   = elCanvas.getContext('2d');
        const jenis = data.setting?.jenis_grafik || 'line';
        const type  = mapChartType(jenis);
        const isPie = (type === 'pie' || type === 'doughnut');

        const labels   = data.labels || [];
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
                const color    = isTarget ? '#2563eb' : '#16a34a';
                const bgColor  = isTarget
                    ? 'rgba(37,99,235,0.15)'
                    : 'rgba(22,163,74,0.15)';
                return {
                    label: ds.label,
                    data: ds.data,
                    borderColor: color,
                    backgroundColor: (type === 'line') ? bgColor : color,
                    tension: 0.3,
                    fill: (type === 'line'),
                    pointRadius: 3,
                };
            });
        }

        chartInstance = new Chart(ctx, {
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
                                return c.dataset.label + ': Rp ' +
                                    Number(val || 0).toLocaleString('id-ID');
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

    document.querySelectorAll('.btn-preview').forEach((btn) => {
        btn.addEventListener('click', () => {
            bukaPreview(btn.dataset.url, btn.dataset.judul, btn.dataset.kode);
        });
    });

    btnTerapkan.addEventListener('click', () => {
        if (currentPreviewUrl) loadPreview(currentPreviewUrl);
    });

    btnReset.addEventListener('click', () => {
        setDefaultTanggal();
        if (currentPreviewUrl) loadPreview(currentPreviewUrl);
    });

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        destroyChart();
        currentPreviewUrl = null;
    }
    btnClose.addEventListener('click', tutupModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) tutupModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutupModal();
    });
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/setting/grafik/index.blade.php ENDPATH**/ ?>