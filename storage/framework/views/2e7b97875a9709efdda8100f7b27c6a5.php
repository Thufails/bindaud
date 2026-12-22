<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($judul); ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .info { font-size: 10px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #f3f4f6; padding: 6px; text-align: left; border: 1px solid #ddd; font-size: 10px; }
        td { padding: 5px; border: 1px solid #ddd; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 0; font-size: 8px; color: #999; }
    </style>
</head>
<body>
    <h1><?php echo e($judul); ?></h1>
    <div class="info">
        Entitas: <strong><?php echo e($kdEntitas); ?></strong> |
        Periode: <strong><?php echo e($tglAwal); ?></strong> s/d <strong><?php echo e($tglAkhir); ?></strong> |
        Dicetak: <?php echo e(now()->format('d/m/Y H:i')); ?>

    </div>

    <table>
        <thead>
            <tr>
                <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($h); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="<?php echo e($i > 1 ? 'text-right' : ''); ?>">
                            <?php if(is_numeric($cell)): ?>
                                <?php echo e(number_format($cell, 0, ',', '.')); ?>

                            <?php else: ?>
                                <?php echo e($cell); ?>

                            <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="footer">
        Monitoring Target & Realisasi — Dicetak dari Sistem
    </div>
</body>
</html><?php /**PATH /var/www/bindaud/resources/views/analisis/pdf.blade.php ENDPATH**/ ?>