
<?php $__env->startSection('title', 'Dashboard Analisis'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">

    
    <form method="GET" class="mb-6 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-sm text-gray-700 mb-1">Entitas</label>
            <select name="kd_entitas" class="border rounded px-3 py-2">
                <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($e->kd_entitas); ?>"
                        <?php echo e($kdEntitas === $e->kd_entitas ? 'selected' : ''); ?>>
                        <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-700 mb-1">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" value="<?php echo e($tanggalAwal); ?>"
                   class="border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="<?php echo e($tanggalAkhir); ?>"
                   class="border rounded px-3 py-2">
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Tampilkan
        </button>
    </form>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
            <div class="text-sm text-gray-500">Total Target</div>
            <div class="text-2xl font-bold text-blue-700">
                Rp <?php echo e(number_format($ringkasan['total_target'], 0, ',', '.')); ?>

            </div>
            <div class="text-xs text-gray-400 mt-1">
                <?php echo e($ringkasan['jumlah_akun_root']); ?> akun root
            </div>
        </div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
            <div class="text-sm text-gray-500">Total Realisasi</div>
            <div class="text-2xl font-bold text-green-700">
                Rp <?php echo e(number_format($ringkasan['total_realisasi'], 0, ',', '.')); ?>

            </div>
        </div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-yellow-500">
            <div class="text-sm text-gray-500">Capaian</div>
            <div class="text-2xl font-bold text-yellow-700">
                <?php echo e($ringkasan['persen_capaian']); ?>%
            </div>
            <div class="text-xs text-gray-400 mt-1">
                Gap: Rp <?php echo e(number_format($ringkasan['total_gap'], 0, ',', '.')); ?>

            </div>
        </div>
    </div>

    
    <?php $nomorChart = 0; ?>
    <?php $__currentLoopData = $charts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($c['target'] > 0 || $c['realisasi'] > 0 || $c['is_induk']): ?>
            <div class="bg-white rounded shadow mb-6
                        <?php echo e($c['is_induk'] ? 'border-l-4 border-indigo-600' : 'border-l-4 border-gray-300 ml-6'); ?>">

                <div class="px-6 py-3 border-b flex justify-between items-center flex-wrap gap-2">
                    <div>
                        <span class="font-semibold text-gray-800">
                            <?php echo e($c['nama_akun']); ?>

                        </span>
                        <span class="text-xs text-gray-500 ml-2">
                            (<?php echo e($c['kd_akun']); ?>

                            <?php if($c['is_induk']): ?>
                                · INDUK · <?php echo e(count($c['anak'])); ?> anak
                            <?php else: ?>
                                · ANAK
                            <?php endif; ?>)
                        </span>
                    </div>
                    <div class="text-sm">
                        <span class="text-blue-700 font-medium">
                            T: Rp <?php echo e(number_format($c['target'], 0, ',', '.')); ?>

                        </span>
                        <span class="text-green-700 font-medium ml-3">
                            R: Rp <?php echo e(number_format($c['realisasi'], 0, ',', '.')); ?>

                        </span>
                        <span class="ml-3 font-semibold
                            <?php echo e($c['persen_capaian'] >= 100 ? 'text-green-600' : 'text-red-600'); ?>">
                            <?php echo e($c['persen_capaian']); ?>%
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="chart-container" style="height:280px">
                        <canvas id="chart-<?php echo e($nomorChart); ?>"></canvas>
                    </div>
                </div>
            </div>
            <?php $nomorChart++; ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($nomorChart === 0): ?>
        <div class="bg-white p-8 rounded shadow text-center text-gray-500">
            Tidak ada data untuk periode & entitas yang dipilih.
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const CHARTS = <?php echo json_encode($charts, 15, 512) ?>;
const fmtIDR = v => 'Rp ' + Number(v || 0).toLocaleString('id-ID');

// Hitung ulang nomor chart sesuai urutan render (hanya yang lolos filter)
let renderIndex = 0;

CHARTS.forEach((c) => {
    // Lewati akun yang tidak lolos filter (sama dengan kondisi Blade)
    if (!(c.target > 0 || c.realisasi > 0 || c.is_induk)) return;

    const el = document.getElementById('chart-' + renderIndex);
    renderIndex++;
    if (!el) return;

    // Ambil semua tanggal unik dari detail_harian
    const semuaTanggal = Object.keys(c.detail_harian).sort();

    // Jika detail harian kosong, gunakan detail bulanan
    const labels = semuaTanggal.length > 0
        ? semuaTanggal
        : Object.keys(c.detail_bulanan).sort();

    const targets = labels.map(t => {
        const d = c.detail_harian[t] || c.detail_bulanan[t] || {};
        return d.target || 0;
    });
    const realisasis = labels.map(t => {
        const d = c.detail_harian[t] || c.detail_bulanan[t] || {};
        return d.realisasi || 0;
    });

    new Chart(el.getContext('2d'), {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Target',
                    data: targets,
                    borderColor: '#3B82F6',
                    backgroundColor: '#3B82F633',
                    fill: true,
                    tension: 0.3,
                },
                {
                    label: 'Realisasi',
                    data: realisasis,
                    borderColor: '#10B981',
                    backgroundColor: '#10B98133',
                    fill: true,
                    tension: 0.3,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.dataset.label + ': ' + fmtIDR(ctx.parsed.y),
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: v => fmtIDR(v) },
                },
            },
        },
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/dashboard/analisis.blade.php ENDPATH**/ ?>