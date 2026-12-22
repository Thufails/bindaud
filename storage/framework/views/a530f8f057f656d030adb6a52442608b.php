<?php echo csrf_field(); ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Kode Akun <span class="text-red-500">*</span></label>
        <input type="text" name="kd_akun" maxlength="10" required
               value="<?php echo e(old('kd_akun', $akun->kd_akun ?? '')); ?>"
               <?php echo e(isset($akun) ? 'readonly' : ''); ?>

               class="w-full border rounded px-3 py-2 <?php echo e(isset($akun) ? 'bg-gray-100' : ''); ?>">
        <?php if(isset($akun)): ?>
            <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
        <?php endif; ?>
        <?php $__errorArgs = ['kd_akun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Akun <span class="text-red-500">*</span></label>
        <input type="text" name="nama_akun" maxlength="100" required
               value="<?php echo e(old('nama_akun', $akun->nama_akun ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['nama_akun'];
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
        <label class="block text-sm font-medium mb-1">Induk</label>
        <select name="induk" class="w-full border rounded px-3 py-2">
            <option value="">— Root (tidak ada induk) —</option>
            <?php $__currentLoopData = $parentList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p->kd_akun); ?>"
                    <?php echo e(old('induk', $akun->induk ?? '') === $p->kd_akun ? 'selected' : ''); ?>>
                    <?php echo e($p->kd_akun); ?> — <?php echo e($p->nama_akun); ?>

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
        <label class="block text-sm font-medium mb-1">Urutan <span class="text-red-500">*</span></label>
        <input type="text" name="urutan" required placeholder="contoh: 1,1 atau 9,8"
               value="<?php echo e(old('urutan', $akun->urutan ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Angka dipisah koma, untuk pengurutan hierarkis.</p>
        <?php $__errorArgs = ['urutan'];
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
        <label class="block text-sm font-medium mb-1">Operasi <span class="text-red-500">*</span></label>
        <div class="flex gap-4 mt-2">
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="operasi" value="+"
                       <?php echo e(old('operasi', $akun->operasi ?? '+') === '+' ? 'checked' : ''); ?>>
                <span><strong>+</strong> (menambah)</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="operasi" value="-"
                       <?php echo e(old('operasi', $akun->operasi ?? '') === '-' ? 'checked' : ''); ?>>
                <span><strong>−</strong> (mengurangi)</span>
            </label>
        </div>
        <?php $__errorArgs = ['operasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Group Akun</label>
        <input type="text" name="group_akun" maxlength="50"
               value="<?php echo e(old('group_akun', $akun->group_akun ?? '')); ?>"
               placeholder="OMZET / HPP / BIAYA / kosongkan"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="aktif" class="w-full border rounded px-3 py-2">
            <option value="Y" <?php echo e(old('aktif', $akun->aktif ?? 'Y') === 'Y' ? 'selected' : ''); ?>>Aktif</option>
            <option value="N" <?php echo e(old('aktif', $akun->aktif ?? 'Y') === 'N' ? 'selected' : ''); ?>>Non-aktif</option>
        </select>
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="2" maxlength="255"
              class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan', $akun->keterangan ?? '')); ?></textarea>
</div><?php /**PATH /var/www/bindaud/resources/views/akun/_form.blade.php ENDPATH**/ ?>