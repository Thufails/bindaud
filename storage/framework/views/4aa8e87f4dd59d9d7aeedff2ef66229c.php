<?php echo csrf_field(); ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" maxlength="100" required
               value="<?php echo e(old('name', $user->name ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" maxlength="150" required
               value="<?php echo e(old('email', $user->email ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">
            Password
            <?php if(isset($user)): ?>
                <span class="text-xs text-gray-500 font-normal">(kosongkan jika tidak diubah)</span>
            <?php else: ?>
                <span class="text-red-500">*</span>
            <?php endif; ?>
        </label>
        <input type="password" name="password" <?php echo e(isset($user) ? '' : 'required'); ?>

               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Level <span class="text-red-500">*</span></label>
        <select name="level" required class="w-full border rounded px-3 py-2">
            <?php $__currentLoopData = $levelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($lv); ?>"
                    <?php echo e(old('level', $user->level ?? 'user') === $lv ? 'selected' : ''); ?>>
                    <?php echo e($lv); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['level'];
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
        <label class="inline-flex items-center gap-2 mt-2">
            <input type="checkbox" name="aktif" value="1"
                   <?php echo e(old('aktif', $user->aktif ?? true) ? 'checked' : ''); ?>>
            <span>Aktif (bisa login)</span>
        </label>
    </div>
</div>


<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Akses Entitas</label>
    <p class="text-xs text-gray-500 mb-2">
        Kosongkan = semua entitas (untuk level admin/owner/analis). Pilih entitas spesifik untuk level user.
    </p>
    <div class="border rounded max-h-60 overflow-y-auto p-3 grid grid-cols-1 md:grid-cols-2 gap-1">
        <?php $__empty_1 = true; $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="kd_entitas[]" value="<?php echo e($e->kd_entitas); ?>"
                       <?php echo e(in_array($e->kd_entitas, old('kd_entitas', $userEntitas ?? []), true) ? 'checked' : ''); ?>>
                <span><?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?></span>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-gray-500">Belum ada entitas.</p>
        <?php endif; ?>
    </div>
    <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div><?php /**PATH /var/www/bindaud/resources/views/users/_form.blade.php ENDPATH**/ ?>