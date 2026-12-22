<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Tren Target vs Realisasi (Bulanan)</h2>

    <div class="relative h-80">
        <canvas id="chartTren"></canvas>
    </div>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Bulan</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $tren['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t">
                        <td class="px-3 py-2"><?php echo e($label); ?></td>
                        <td class="px-3 py-2 text-right"><?php echo e(number_format($tren['target'][$i], 0, ',', '.')); ?></td>
                        <td class="px-3 py-2 text-right"><?php echo e(number_format($tren['realisasi'][$i], 0, ',', '.')); ?></td>
                        <td class="px-3 py-2 text-right">
                            <?php if($tren['capaian'][$i] !== null): ?>
                                <span class="<?php echo e($tren['capaian'][$i] >= 100 ? 'text-green-700 font-semibold' : 'text-red-600'); ?>">
                                    <?php echo e(number_format($tren['capaian'][$i], 2, ',', '.')); ?>%
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const ctx = document.getElementById('chartTren');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($tren['labels'], 15, 512) ?>,
            datasets: [
                {
                    label: 'Target',
                    data: <?php echo json_encode($tren['target'], 15, 512) ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: '#3b82f6',
                    borderWidth: 1,
                },
                {
                    label: 'Realisasi',
                    data: <?php echo json_encode($tren['realisasi'], 15, 512) ?>,
                    backgroundColor: 'rgba(34, 197, 94, 0.5)',
                    borderColor: '#22c55e',
                    borderWidth: 1,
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
                        label: (c) => c.dataset.label + ': Rp ' + Number(c.parsed.y || 0).toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID') } },
            },
        },
    });
})();
</script>
<?php $__env->stopPush(); ?><?php /**PATH /var/www/bindaud/resources/views/analisis/_tren.blade.php ENDPATH**/ ?>