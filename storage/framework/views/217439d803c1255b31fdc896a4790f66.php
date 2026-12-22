<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Pertumbuhan MoM & YoY</h2>

    
    <div class="relative h-80 mb-6">
        <canvas id="chartMoMYoY"></canvas>
    </div>

    
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Bulan</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-right">MoM</th>
                    <th class="px-3 py-2 text-right">YoY</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $momYoy['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-3 py-2"><?php echo e($label); ?></td>
                        <td class="px-3 py-2 text-right"><?php echo e(number_format($momYoy['target'][$i], 0, ',', '.')); ?></td>
                        <td class="px-3 py-2 text-right"><?php echo e(number_format($momYoy['realisasi'][$i], 0, ',', '.')); ?></td>
                        <td class="px-3 py-2 text-right">
                            <?php if($momYoy['capaian'][$i] !== null): ?>
                                <span class="<?php echo e($momYoy['capaian'][$i] >= 100 ? 'text-green-700' : 'text-red-600'); ?>">
                                    <?php echo e(number_format($momYoy['capaian'][$i], 2, ',', '.')); ?>%
                                </span>
                            <?php else: ?> — <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <?php if($momYoy['mom'][$i] !== null): ?>
                                <span class="<?php echo e($momYoy['mom'][$i] >= 0 ? 'text-green-700' : 'text-red-600'); ?> font-semibold">
                                    <?php echo e($momYoy['mom'][$i] >= 0 ? '+' : ''); ?><?php echo e($momYoy['mom'][$i]); ?>%
                                </span>
                            <?php else: ?> — <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <?php if($momYoy['yoy'][$i] !== null): ?>
                                <span class="<?php echo e($momYoy['yoy'][$i] >= 0 ? 'text-green-700' : 'text-red-600'); ?> font-semibold">
                                    <?php echo e($momYoy['yoy'][$i] >= 0 ? '+' : ''); ?><?php echo e($momYoy['yoy'][$i]); ?>%
                                </span>
                            <?php else: ?> — <?php endif; ?>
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
    const ctx = document.getElementById('chartMoMYoY');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($momYoy['labels'], 15, 512) ?>,
            datasets: [
                {
                    label: 'MoM (%)',
                    data: <?php echo json_encode($momYoy['mom'], 15, 512) ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                },
                {
                    label: 'YoY (%)',
                    data: <?php echo json_encode($momYoy['yoy'], 15, 512) ?>,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.3,
                    fill: true,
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
                        label: (c) => c.dataset.label + ': ' + Number(c.parsed.y || 0).toFixed(2) + '%',
                    },
                },
            },
            scales: {
                y: {
                    ticks: { callback: (v) => v + '%' },
                    grid: { color: (ctx) => ctx.tick.value === 0 ? '#999' : '#e5e7eb' },
                },
            },
        },
    });
})();
</script>
<?php $__env->stopPush(); ?><?php /**PATH /var/www/bindaud/resources/views/analisis/_mom-yoy.blade.php ENDPATH**/ ?>