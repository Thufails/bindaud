<?php echo csrf_field(); ?>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Kode Akun Lain <span class="text-red-500">*</span></label>
    <input type="text" name="kd_akun_lain" maxlength="20" required
           value="<?php echo e(old('kd_akun_lain', $akunLain->kd_akun_lain ?? '')); ?>"
           <?php echo e(isset($akunLain) ? 'readonly' : ''); ?>

           class="w-full border rounded px-3 py-2 <?php echo e(isset($akunLain) ? 'bg-gray-100' : ''); ?>">
    <?php if(isset($akunLain)): ?>
        <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
    <?php endif; ?>
    <?php $__errorArgs = ['kd_akun_lain'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Nama Akun Lain <span class="text-red-500">*</span></label>
    <input type="text" name="nama_akun_lain" maxlength="150" required
           value="<?php echo e(old('nama_akun_lain', $akunLain->nama_akun_lain ?? '')); ?>"
           class="w-full border rounded px-3 py-2">
    <?php $__errorArgs = ['nama_akun_lain'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="3" maxlength="500"
              class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan', $akunLain->keterangan ?? '')); ?></textarea>
    <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>


<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
    <select name="aktif" required
            class="w-full border rounded px-3 py-2">
        <option value="Y" <?php echo e(old('aktif', $akunLain->aktif ?? 'Y') === 'Y' ? 'selected' : ''); ?>>
            Aktif
        </option>
        <option value="N" <?php echo e(old('aktif', $akunLain->aktif ?? '') === 'N' ? 'selected' : ''); ?>>
            Nonaktif
        </option>
    </select>
    <p class="text-xs text-gray-500 mt-1">
        Akun nonaktif tidak akan muncul di form input target/realisasi,
        tetapi data historisnya tetap ada.
    </p>
    <?php $__errorArgs = ['aktif'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div><?php /**PATH /var/www/bindaud/resources/views/akun-lain/_form.blade.php ENDPATH**/ ?>