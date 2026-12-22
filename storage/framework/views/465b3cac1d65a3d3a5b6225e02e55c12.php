
<?php $__env->startSection('title', 'Manajemen Produk'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Produk</h1>
    <a href="<?php echo e(route('produk.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Produk
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="kode / nama produk"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="<?php echo e(route('produk.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama Produk</th>
                <th class="px-4 py-2 text-right">Harga</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono"><?php echo e($row->kd_produk); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->nama_produk); ?></td>
                    <td class="px-4 py-2 text-right font-medium">
                        <?php echo e(number_format($row->harga, 0, ',', '.')); ?>

                    </td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate"
                        title="<?php echo e($row->keterangan); ?>">
                        <?php echo e($row->keterangan ?: '—'); ?>

                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('produk.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="<?php echo e(route('produk.destroy', $row)); ?>" method="POST" class="inline"
                              onsubmit="return confirm('Hapus produk <?php echo e($row->nama_produk); ?>?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada produk.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/produk/index.blade.php ENDPATH**/ ?>