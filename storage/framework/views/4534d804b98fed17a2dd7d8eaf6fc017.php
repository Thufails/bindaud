<?php
    $statusColors = [
        'on_track' => ['bg-green-50', 'border-green-500', 'text-green-700'],
        'warning'  => ['bg-yellow-50', 'border-yellow-500', 'text-yellow-700'],
        'critical' => ['bg-red-50', 'border-red-500', 'text-red-700'],
        'unknown'  => ['bg-gray-50', 'border-gray-500', 'text-gray-700'],
    ];
    [$bg, $border, $text] = $statusColors[$proyeksi['status']] ?? $statusColors['unknown'];
?>

<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-4">Proyeksi Akhir Bulan</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="<?php echo e($bg); ?> border-l-4 <?php echo e($border); ?> p-4 rounded">
            <div class="text-sm text-gray-600">Target</div>
            <div class="text-2xl font-bold <?php echo e($text); ?>"><?php echo e(number_format($proyeksi['target'], 0, ',', '.')); ?></div>
        </div>
        <div class="<?php echo e($bg); ?> border-l-4 <?php echo e($border); ?> p-4 rounded">
            <div class="text-sm text-gray-600">Realisasi Saat Ini</div>
            <div class="text-2xl font-bold <?php echo e($text); ?>"><?php echo e(number_format($proyeksi['realisasi'], 0, ',', '.')); ?></div>
        </div>
        <div class="<?php echo e($bg); ?> border-l-4 <?php echo e($border); ?> p-4 rounded">
            <div class="text-sm text-gray-600">Proyeksi Akhir Bulan</div>
            <div class="text-2xl font-bold <?php echo e($text); ?>"><?php echo e(number_format($proyeksi['proyeksi'], 0, ',', '.')); ?></div>
            <div class="text-xs text-gray-600 mt-1">
                Capaian: <strong><?php echo e($proyeksi['capaian'] !== null ? $proyeksi['capaian'] . '%' : '—'); ?></strong>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gray-50 p-4 rounded">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Kecepatan Realisasi</h3>
            <table class="text-sm">
                <tr><td class="pr-4 py-1">Hari berjalan</td><td class="font-semibold"><?php echo e($proyeksi['hari_berjalan']); ?> hari</td></tr>
                <tr><td class="pr-4 py-1">Sisa hari</td><td class="font-semibold"><?php echo e($proyeksi['sisa_hari']); ?> hari</td></tr>
                <tr><td class="pr-4 py-1">Rata-rata harian</td><td class="font-semibold">Rp <?php echo e(number_format($proyeksi['rata_harian'], 0, ',', '.')); ?></td></tr>
            </table>
        </div>
        <div class="bg-gray-50 p-4 rounded">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Rekomendasi</h3>
            <?php if($proyeksi['status'] === 'on_track'): ?>
                <p class="text-green-700 font-semibold">✅ Target akan tercapai. Pertahankan performa!</p>
            <?php elseif($proyeksi['status'] === 'warning'): ?>
                <p class="text-yellow-700">⚠️ Target berisiko. Perlu realisasi <strong>Rp <?php echo e(number_format($proyeksi['perlu_per_hari'], 0, ',', '.')); ?>/hari</strong> untuk capai target.</p>
            <?php elseif($proyeksi['status'] === 'critical'): ?>
                <p class="text-red-700 font-semibold">🔴 Target tidak akan tercapai dengan kecepatan saat ini.</p>
                <p class="text-red-700 text-sm mt-1">Perlu realisasi <strong>Rp <?php echo e(number_format($proyeksi['perlu_per_hari'], 0, ',', '.')); ?>/hari</strong> untuk capai target.</p>
            <?php else: ?>
                <p class="text-gray-500">Data belum cukup.</p>
            <?php endif; ?>
        </div>
    </div>
</div><?php /**PATH /var/www/bindaud/resources/views/analisis/_proyeksi.blade.php ENDPATH**/ ?>