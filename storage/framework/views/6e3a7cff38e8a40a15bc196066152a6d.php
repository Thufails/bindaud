
<?php $__env->startSection('title', 'Edit Akun Lain'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Edit Akun Lain</h1>
<form action="<?php echo e(route('akun-lain.update', $akunLain)); ?>" method="POST"
      class="bg-white p-6 rounded shadow max-w-2xl">
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('akun-lain._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
        <a href="<?php echo e(route('akun-lain.index')); ?>" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/akun-lain/edit.blade.php ENDPATH**/ ?>