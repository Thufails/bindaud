
<?php $__env->startSection('title', 'Manajemen Akun'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Akun</h1>
    <a href="<?php echo e(route('akun.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Akun
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="kode / nama akun"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="<?php echo e(route('akun.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama Akun</th>
                <th class="px-4 py-2 text-left">Induk</th>
                <th class="px-4 py-2 text-center">Urutan</th>
                <th class="px-4 py-2 text-center">Operasi</th>
                <th class="px-4 py-2 text-left">Group</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $depth = 0;
                    $p = $row->induk;
                    while ($p && $depth < 20) {
                        $parent = \App\Models\Akun::find($p);
                        if (!$parent) break;
                        $depth++;
                        $p = $parent->induk;
                    }
                ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono" style="padding-left: <?php echo e(1 + $depth * 1.5); ?>rem;">
                        <?php echo e($row->kd_akun); ?>

                    </td>
                    <td class="px-4 py-2"><?php echo e($row->nama_akun); ?></td>
                    <td class="px-4 py-2 text-gray-500"><?php echo e($row->induk ?? '—'); ?></td>
                    <td class="px-4 py-2 text-center font-mono text-xs"><?php echo e($row->urutan); ?></td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-2 py-0.5 rounded text-xs <?php echo e($row->operasi === '-' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'); ?>">
                            <?php echo e($row->operasi); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-gray-600"><?php echo e($row->group_akun ?? '—'); ?></td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-2 py-0.5 rounded text-xs <?php echo e($row->aktif === 'Y' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'); ?>">
                            <?php echo e($row->aktif === 'Y' ? 'Aktif' : 'Non-aktif'); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('akun.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada akun.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/akun/index.blade.php ENDPATH**/ ?>