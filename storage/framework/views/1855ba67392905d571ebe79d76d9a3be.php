
<?php $__env->startSection('title', 'Edit Komplain'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">Edit Komplain</h1>

    <form action="<?php echo e(route('komplain.update', $komplain)); ?>" method="POST" class="bg-white p-6 rounded shadow">
        <?php echo $__env->make('komplain._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="flex gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
            <a href="<?php echo e(route('komplain.index')); ?>" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/komplain/edit.blade.php ENDPATH**/ ?>