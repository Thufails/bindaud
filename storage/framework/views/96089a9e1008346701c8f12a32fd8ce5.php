
<?php $__env->startSection('title', 'Target & Realisasi Akun Lain'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Target & Realisasi Akun Lain</h1>
        <p class="text-sm text-gray-500">Satu baris per tanggal — kolom Target dan Realisasi terpisah.</p>
    </div>
    <div class="flex gap-2">
        <a href="<?php echo e(route('target-akun-lain.create')); ?>"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Input Target</a>
        <a href="<?php echo e(route('realisasi-akun-lain.create')); ?>"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Input Realisasi</a>
    </div>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Entitas</label>
        <select name="kd_entitas" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($e->kd_entitas); ?>" <?php echo e(request('kd_entitas') === $e->kd_entitas ? 'selected' : ''); ?>>
                    <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Akun Lain</label>
        <select name="kd_akun_lain" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <?php $__currentLoopData = $akunLainList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($a->kd_akun_lain); ?>" <?php echo e(request('kd_akun_lain') === $a->kd_akun_lain ? 'selected' : ''); ?>>
                    <?php echo e($a->kd_akun_lain); ?> — <?php echo e($a->nama_akun_lain); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="<?php echo e(request('tanggal_dari')); ?>" class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="<?php echo e(request('tanggal_sampai')); ?>" class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
    <a href="<?php echo e(route('target-realisasi-akun-lain.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>


<?php
    $jumlahBaris     = $data->total();
    $jumlahHalaman   = $data->lastPage();
    $totalTarget     = $ringkasan['total_target']    ?? 0;
    $totalRealisasi  = $ringkasan['total_realisasi'] ?? 0;
    $capaian         = $totalTarget > 0
        ? round(($totalRealisasi / $totalTarget) * 100, 2)
        : null;

    $adaFilter = request()->hasAny(['kd_entitas', 'kd_akun_lain', 'tanggal_dari', 'tanggal_sampai']);
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
    
    <div class="bg-white p-4 rounded shadow border-l-4 border-indigo-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Jumlah Baris</div>
        <div class="text-2xl font-bold text-indigo-700 mt-1">
            <?php echo e(number_format($jumlahBaris, 0, ',', '.')); ?>

        </div>
        <div class="text-xs text-gray-500 mt-1">
            <?php if($adaFilter): ?>
                <span class="text-amber-600 font-medium">Terfilter</span>
                <?php if($jumlahHalaman > 0): ?>
                    · <?php echo e($jumlahHalaman); ?> halaman
                <?php endif; ?>
            <?php else: ?>
                Total seluruh data
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Total Target</div>
        <div class="text-2xl font-bold text-blue-700 mt-1">
            <?php echo e(number_format($totalTarget, 0, ',', '.')); ?>

        </div>
        <div class="text-xs text-gray-500 mt-1">
            <?php echo e($adaFilter ? 'Sesuai filter' : 'Seluruh data'); ?>

        </div>
    </div>

    
    <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Total Realisasi</div>
        <div class="text-2xl font-bold text-green-700 mt-1">
            <?php echo e(number_format($totalRealisasi, 0, ',', '.')); ?>

        </div>
        <div class="text-xs text-gray-500 mt-1">
            <?php echo e($adaFilter ? 'Sesuai filter' : 'Seluruh data'); ?>

        </div>
    </div>

    
    <div class="bg-white p-4 rounded shadow border-l-4
        <?php echo e($capaian === null ? 'border-gray-400' : ($capaian >= 100 ? 'border-green-500' : 'border-red-500')); ?>">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Capaian</div>
        <div class="text-2xl font-bold mt-1
            <?php echo e($capaian === null ? 'text-gray-500' : ($capaian >= 100 ? 'text-green-700' : 'text-red-600')); ?>">
            <?php if($capaian !== null): ?>
                <?php echo e(number_format($capaian, 2, ',', '.')); ?>%
            <?php else: ?>
                —
            <?php endif; ?>
        </div>
        <div class="text-xs text-gray-500 mt-1">
            Realisasi / Target
        </div>
    </div>
</div>


<div class="mb-2 text-sm text-gray-600">
    Menampilkan <?php echo e($data->count()); ?> dari <?php echo e($data->total()); ?> baris
    <?php if($data->total() > 0): ?>
        (halaman <?php echo e($data->currentPage()); ?> / <?php echo e($data->lastPage()); ?>)
    <?php endif; ?>
    <?php if($adaFilter): ?>
        · <span class="text-amber-600 font-medium">Filter aktif</span>
    <?php endif; ?>
</div>


<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Tanggal</th>

                
                <?php if($adaHijriah ?? false): ?>
                    <th class="px-4 py-2 text-left">Tanggal Hijriah</th>
                <?php endif; ?>

                <th class="px-4 py-2 text-left">Entitas</th>
                <th class="px-4 py-2 text-left">Akun Lain</th>
                <th class="px-4 py-2 text-right">Nilai Target</th>
                <th class="px-4 py-2 text-right">Nilai Realisasi</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 whitespace-nowrap">
                        <?php echo e(\Carbon\Carbon::parse($row->tanggal)->format('Y-m-d')); ?>

                    </td>

                    <?php if($adaHijriah ?? false): ?>
                        <td class="px-4 py-2 whitespace-nowrap">
                            <?php if(!empty($row->tanggal_h)): ?>
                                <div class="font-medium text-emerald-700">
                                    <?php echo e($row->hari_h); ?> <?php echo e($row->bulan_h); ?> <?php echo e($row->tahun_h); ?> H
                                </div>
                                <div class="text-xs text-gray-500"><?php echo e($row->tanggal_h); ?></div>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>

                    <td class="px-4 py-2">
                        <?php echo e($row->kd_entitas); ?>

                        <span class="text-gray-500">— <?php echo e($row->nama_entitas ?? '-'); ?></span>
                    </td>
                    <td class="px-4 py-2">
                        <?php echo e($row->kd_akun_lain); ?>

                        <span class="text-gray-500">— <?php echo e($row->nama_akun_lain ?? '-'); ?></span>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <?php if(!is_null($row->nilai_target)): ?>
                            <span class="text-blue-700 font-medium"><?php echo e(number_format($row->nilai_target, 0, ',', '.')); ?></span>
                        <?php else: ?>
                            <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <?php if(!is_null($row->nilai_realisasi)): ?>
                            <span class="text-green-700 font-medium"><?php echo e(number_format($row->nilai_realisasi, 0, ',', '.')); ?></span>
                        <?php else: ?>
                            <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate" title="<?php echo e($row->keterangan); ?>">
                        <?php echo e($row->keterangan ?: '—'); ?>

                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('target-realisasi-akun-lain.edit', $row->id)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="<?php echo e(route('target-realisasi-akun-lain.destroy', $row->id)); ?>" method="POST" class="inline"
                              onsubmit="return confirm('Hapus data tanggal <?php echo e(\Carbon\Carbon::parse($row->tanggal)->format('Y-m-d')); ?>?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e(($adaHijriah ?? false) ? 8 : 7); ?>" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi-akun-lain/index.blade.php ENDPATH**/ ?>