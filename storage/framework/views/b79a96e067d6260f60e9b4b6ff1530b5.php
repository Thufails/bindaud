
<?php $__env->startSection('title', 'Manajemen Users'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <h1 class="text-2xl font-bold">Manajemen Users</h1>
    <a href="<?php echo e(route('users.create')); ?>"
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + Tambah User
    </a>
</div>

<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="nama / email"
               class="border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">Level</label>
        <select name="level" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            <?php $__currentLoopData = $levelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($lv); ?>" <?php echo e(request('level') === $lv ? 'selected' : ''); ?>><?php echo e($lv); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Cari</button>
    <a href="<?php echo e(route('users.index')); ?>" class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Level</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-left">Dibuat</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <?php echo e($row->name); ?>

                        <?php if(auth()->id() === $row->id): ?>
                            <span class="text-xs text-gray-500">(Anda)</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-gray-600"><?php echo e($row->email); ?></td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-0.5 rounded text-xs
                            <?php echo e($row->level === 'super admin' ? 'bg-purple-100 text-purple-700' :
                               ($row->level === 'admin' ? 'bg-indigo-100 text-indigo-700' :
                               ($row->level === 'owner' ? 'bg-yellow-100 text-yellow-700' :
                               ($row->level === 'analis' ? 'bg-blue-100 text-blue-700' :
                               'bg-gray-100 text-gray-700')))); ?>">
                            <?php echo e($row->level); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-2 py-0.5 rounded text-xs <?php echo e($row->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'); ?>">
                            <?php echo e($row->aktif ? 'Aktif' : 'Non-aktif'); ?>

                        </span>
                    </td>
                    <td class="px-4 py-2 text-gray-500 text-xs">
                        <?php echo e($row->created_at?->format('Y-m-d') ?? '—'); ?>

                    </td>
                    <td class="px-4 py-2 text-center whitespace-nowrap">
                        <a href="<?php echo e(route('users.edit', $row)); ?>"
                           class="text-indigo-600 hover:underline mr-2">Edit</a>
                        <?php if(auth()->id() !== $row->id): ?>
                            <form action="<?php echo e(route('users.destroy', $row)); ?>" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus user <?php echo e($row->name); ?>?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada user.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($data->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/users/index.blade.php ENDPATH**/ ?>