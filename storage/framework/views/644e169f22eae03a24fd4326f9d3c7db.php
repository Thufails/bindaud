
<?php $__env->startSection('title', 'Manajemen Entitas'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Entitas</h1>
    <a href="<?php echo e(route('entitas.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Entitas
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="kode / nama"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="<?php echo e(route('entitas.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-left">Induk</th>
                <th class="px-4 py-2 text-center">Cabang</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono"><?php echo e($row->kd_entitas); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->nama_entitas); ?></td>
                    <td class="px-4 py-2">
                        <?php if($row->induk): ?>
                            <?php echo e($row->induk); ?>

                            <span class="text-gray-500">— <?php echo e($row->parent->nama_entitas ?? '-'); ?></span>
                        <?php else: ?>
                            <span class="text-gray-400">— (group)</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-center"><?php echo e($row->children_count); ?></td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-2 py-0.5 rounded text-xs <?php echo e($row->aktif === 'Y' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'); ?>">
                            <?php echo e($row->aktif === 'Y' ? 'Aktif' : 'Non-aktif'); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('entitas.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada entitas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/entitas/index.blade.php ENDPATH**/ ?>