<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Drill-Down Per Akun (Hierarki)</h2>
    <p class="text-xs text-gray-500 mb-3">
        Klik untuk expand/collapse. Angka = nilai rollup (target & realisasi).
    </p>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Akun</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-right">Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $drilldown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t hover:bg-gray-50 drilldown-row"
                        data-level="<?php echo e($a['level']); ?>"
                        data-kd="<?php echo e($a['kd_akun']); ?>"
                        data-parent="<?php echo e($a['induk'] ?? ''); ?>">
                        <td class="px-3 py-2" style="padding-left: <?php echo e(12 + ($a['level'] * 20)); ?>px">
                            <?php if(($a['level'] ?? 0) > 0): ?>
                                <span class="text-gray-400 mr-1">└</span>
                            <?php endif; ?>
                            <span class="font-mono text-xs text-gray-500"><?php echo e($a['kd_akun']); ?></span>
                            <span class="<?php echo e($a['is_root'] ? 'font-semibold' : ''); ?>">
                                <?php echo e($a['nama_akun']); ?>

                            </span>
                            <?php if($a['operasi'] === '-'): ?>
                                <span class="text-red-500 text-xs font-semibold">(−)</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            <?php if($a['target'] != 0): ?>
                                <span class="text-blue-700"><?php echo e(number_format($a['target'], 0, ',', '.')); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            <?php if($a['realisasi'] != 0): ?>
                                <span class="text-green-700"><?php echo e(number_format($a['realisasi'], 0, ',', '.')); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            <?php if($a['capaian'] !== null): ?>
                                <span class="<?php echo e($a['capaian'] >= 100 ? 'text-green-700' : 'text-red-600'); ?>">
                                    <?php echo e(number_format($a['capaian'], 2, ',', '.')); ?>%
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            <?php if($a['kontribusi'] !== null): ?>
                                <div class="inline-flex items-center gap-1">
                                    <div class="w-16 h-2 bg-gray-200 rounded overflow-hidden">
                                        <div class="h-full bg-indigo-500"
                                             style="width: <?php echo e(min($a['kontribusi'], 100)); ?>%"></div>
                                    </div>
                                    <span class="text-xs"><?php echo e($a['kontribusi']); ?>%</span>
                                </div>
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


<div class="mt-3 text-xs text-gray-500">
    <strong>Keterangan:</strong>
    <span class="text-blue-700">■ Target</span> ·
    <span class="text-green-700">■ Realisasi</span> ·
    <span class="text-red-500">(−) pengurang</span> ·
    Kontribusi = persentase terhadap total root
</div><?php /**PATH /var/www/bindaud/resources/views/analisis/_drilldown.blade.php ENDPATH**/ ?>