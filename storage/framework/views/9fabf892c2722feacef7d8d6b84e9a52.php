<?php echo csrf_field(); ?>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Kode Entitas <span class="text-red-500">*</span></label>
    <input type="text" name="kd_entitas" maxlength="10" required
           value="<?php echo e(old('kd_entitas', $entitas->kd_entitas ?? '')); ?>"
           <?php echo e(isset($entitas) ? 'readonly' : ''); ?>

           class="w-full border rounded px-3 py-2 <?php echo e(isset($entitas) ? 'bg-gray-100' : ''); ?>">
    <?php if(isset($entitas)): ?>
        <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
    <?php endif; ?>
    <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Nama Entitas <span class="text-red-500">*</span></label>
    <input type="text" name="nama_entitas" maxlength="100" required
           value="<?php echo e(old('nama_entitas', $entitas->nama_entitas ?? '')); ?>"
           class="w-full border rounded px-3 py-2">
    <?php $__errorArgs = ['nama_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Induk</label>
    <select name="induk" class="w-full border rounded px-3 py-2">
        <option value="">— Group (tidak ada induk) —</option>
        <?php $__currentLoopData = $parentList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($p->kd_entitas); ?>"
                <?php echo e(old('induk', $entitas->induk ?? '') === $p->kd_entitas ? 'selected' : ''); ?>>
                <?php echo e($p->kd_entitas); ?> — <?php echo e($p->nama_entitas); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['induk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Status</label>
    <select name="aktif" class="w-full border rounded px-3 py-2">
        <option value="Y" <?php echo e(old('aktif', $entitas->aktif ?? 'Y') === 'Y' ? 'selected' : ''); ?>>Aktif</option>
        <option value="N" <?php echo e(old('aktif', $entitas->aktif ?? 'Y') === 'N' ? 'selected' : ''); ?>>Non-aktif</option>
    </select>
</div><?php /**PATH /var/www/bindaud/resources/views/entitas/_form.blade.php ENDPATH**/ ?>