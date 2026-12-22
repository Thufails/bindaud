<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Heatmap Capaian (Entitas × Bulan)</h2>
    <p class="text-sm text-gray-500 mb-3">
        🟢 Capaian ≥ 100% · 🟡 Capaian 80–99% · 🔴 Capaian < 80% · ⚪ Tidak ada data
    </p>

    <?php if(empty($heatmap['entitas'])): ?>
        <p class="text-center text-gray-500 py-8">Tidak ada data.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2 text-left sticky left-0 bg-gray-50 z-10">Entitas</th>
                        <?php $__currentLoopData = $heatmap['bulan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="px-3 py-2 text-center whitespace-nowrap"><?php echo e($bulan); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $heatmap['entitas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t">
                            <td class="px-3 py-2 font-mono text-xs whitespace-nowrap sticky left-0 bg-white z-10">
                                <?php echo e($e['kd_entitas']); ?> — <?php echo e($e['nama_entitas']); ?>

                            </td>
                            <?php $__currentLoopData = $heatmap['bulan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $cell = $e['bulan'][$bulan];
                                    $capaian = $cell['capaian'];
                                    $bg = $capaian === null
                                        ? 'bg-gray-100 text-gray-400'
                                        : ($capaian >= 100 ? 'bg-green-500 text-white'
                                        : ($capaian >= 80 ? 'bg-yellow-400 text-yellow-900'
                                        : 'bg-red-500 text-white'));
                                ?>
                                <td class="px-2 py-1 text-center <?php echo e($bg); ?> text-xs font-semibold"
                                    title="Target: Rp <?php echo e(number_format($cell['target'], 0, ',', '.')); ?>&#10;Realisasi: Rp <?php echo e(number_format($cell['realisasi'], 0, ',', '.')); ?>&#10;Capaian: <?php echo e($capaian !== null ? $capaian . '%' : '—'); ?>">
                                    <?php echo e($capaian !== null ? $capaian . '%' : '—'); ?>

                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div><?php /**PATH /var/www/bindaud/resources/views/analisis/_heatmap.blade.php ENDPATH**/ ?>