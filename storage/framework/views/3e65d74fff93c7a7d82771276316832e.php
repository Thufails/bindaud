
<?php $__env->startSection('title', 'Master Akun Lainnya'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Master Akun Lainnya</h1>
        <p class="text-sm text-gray-500">Daftar akun lain (di luar akun utama).</p>
    </div>
    <a href="<?php echo e(route('akun-lain.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Akun Lain
    </a>
</div>



<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="kode / nama akun"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Status</label>
        <select name="aktif" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <option value="Y" <?php echo e(request('aktif') === 'Y' ? 'selected' : ''); ?>>Aktif</option>
            <option value="N" <?php echo e(request('aktif') === 'N' ? 'selected' : ''); ?>>Nonaktif</option>
        </select>
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="<?php echo e(route('akun-lain.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>


<div class="mb-2 text-sm text-gray-600">
    Menampilkan <?php echo e($data->count()); ?> dari <?php echo e($data->total()); ?> akun lain
</div>


<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama Akun Lain</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono"><?php echo e($row->kd_akun_lain); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->nama_akun_lain); ?></td>
                    <td class="px-4 py-2 text-gray-600 max-w-xs truncate" title="<?php echo e($row->keterangan); ?>">
                        <?php echo e($row->keterangan ?: '—'); ?>

                    </td>
                    <td class="px-4 py-2 text-center">
                        <?php if(($row->aktif ?? 'Y') === 'Y'): ?>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">
                                Aktif
                            </span>
                        <?php else: ?>
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('akun-lain.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Belum ada akun lain.
                        <a href="<?php echo e(route('akun-lain.create')); ?>" class="text-indigo-600 hover:underline">
                            Tambah Akun Lain
                        </a>.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/akun-lain/index.blade.php ENDPATH**/ ?>