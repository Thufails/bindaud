

<?php $__env->startSection('title', 'Daftar Tugas'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Daftar Tugas</h1>
        <p class="text-sm text-gray-500">Kelola tugas beserta statusnya.</p>
    </div>
    <a href="<?php echo e(route('tugas.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah Tugas
    </a>
</div>


<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Status</label>
        <select name="status" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <?php $__currentLoopData = [0 => 'Open', 1 => 'Proses', 2 => 'Selesai', 3 => 'Batal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php echo e(request('status') === (string) $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">User</label>
        <select name="kd_user" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <?php $__currentLoopData = $userList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($u->id); ?>" <?php echo e((string) request('kd_user') === (string) $u->id ? 'selected' : ''); ?>>
                    <?php echo e($u->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Tahun</label>
        <input type="text" name="tahun" value="<?php echo e(request('tahun')); ?>" placeholder="2026"
               class="border rounded px-3 py-2 w-24">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Bulan</label>
        <input type="text" name="bulan" value="<?php echo e(request('bulan')); ?>" placeholder="Januari"
               class="border rounded px-3 py-2 w-32">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="<?php echo e(request('tanggal_dari')); ?>"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="<?php echo e(request('tanggal_sampai')); ?>"
               class="border rounded px-3 py-2">
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
    <a href="<?php echo e(route('tugas.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>


<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">#</th>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Uraian</th>
                <th class="px-4 py-2 text-left">Bulan</th>
                <th class="px-4 py-2 text-left">Tahun</th>
                <th class="px-4 py-2 text-left">User</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono text-gray-500"><?php echo e($row->kd_tugas); ?></td>
                    <td class="px-4 py-2 whitespace-nowrap"><?php echo e($row->tanggal->format('d/m/Y')); ?></td>
                    <td class="px-4 py-2 max-w-md truncate" title="<?php echo e($row->uraian); ?>"><?php echo e($row->uraian); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->bulan); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->tahun); ?></td>
                    <td class="px-4 py-2"><?php echo e($row->user?->name ?? '—'); ?></td>
                    <td class="px-4 py-2 text-center">
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-medium <?php echo e($row->status_badge); ?>">
                            <?php echo e($row->status_label); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('tugas.edit', $row)); ?>" class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <form action="<?php echo e(route('tugas.destroy', $row)); ?>" method="POST" class="inline"
                              onsubmit="return confirm('Hapus tugas tanggal <?php echo e($row->tanggal->format('d/m/Y')); ?>?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada tugas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/tugas/index.blade.php ENDPATH**/ ?>