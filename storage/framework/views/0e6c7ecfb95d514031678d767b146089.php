
<?php $__env->startSection('title', 'Penjualan'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Penjualan</h1>
    <a href="<?php echo e(route('penjualan.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Penjualan
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="no transaksi / produk"
               class="border rounded px-3 py-2">
    </div>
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
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="<?php echo e(request('tanggal_dari')); ?>" class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="<?php echo e(request('tanggal_sampai')); ?>" class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Filter</button>
    <a href="<?php echo e(route('penjualan.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">No Transaksi</th>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Entitas</th>
                <th class="px-4 py-2 text-left">Produk</th>
                <th class="px-4 py-2 text-right">Qty</th>
                <th class="px-4 py-2 text-right">Harga</th>
                <th class="px-4 py-2 text-right">Total</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono text-xs"><?php echo e($row->no_transaksi); ?></td>
                    <td class="px-4 py-2 whitespace-nowrap"><?php echo e($row->tanggal->format('Y-m-d')); ?></td>
                    <td class="px-4 py-2">
                        <?php echo e($row->kd_entitas); ?>

                        <span class="text-gray-500">— <?php echo e($row->entitas->nama_entitas ?? '-'); ?></span>
                    </td>
                    <td class="px-4 py-2"><?php echo e($row->produk->nama_produk ?? '-'); ?></td>
                    <td class="px-4 py-2 text-right"><?php echo e(number_format($row->qty, 2, ',', '.')); ?></td>
                    <td class="px-4 py-2 text-right"><?php echo e(number_format($row->harga_satuan, 0, ',', '.')); ?></td>
                    <td class="px-4 py-2 text-right font-semibold text-green-700">
                        <?php echo e(number_format($row->total, 0, ',', '.')); ?>

                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('penjualan.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="<?php echo e(route('penjualan.destroy', $row)); ?>" method="POST" class="inline"
                              onsubmit="return confirm('Hapus transaksi <?php echo e($row->no_transaksi); ?>?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada penjualan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/penjualan/index.blade.php ENDPATH**/ ?>