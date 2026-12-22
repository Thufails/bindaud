<?php echo csrf_field(); ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Kode Produk <span class="text-red-500">*</span></label>
        <input type="text" name="kd_produk" maxlength="20" required
               value="<?php echo e(old('kd_produk', $produk->kd_produk ?? '')); ?>"
               <?php echo e(isset($produk) ? 'readonly' : ''); ?>

               class="w-full border rounded px-3 py-2 <?php echo e(isset($produk) ? 'bg-gray-100' : ''); ?>">
        <?php if(isset($produk)): ?>
            <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
        <?php endif; ?>
        <?php $__errorArgs = ['kd_produk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Produk <span class="text-red-500">*</span></label>
        <input type="text" name="nama_produk" maxlength="150" required
               value="<?php echo e(old('nama_produk', $produk->nama_produk ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['nama_produk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Harga <span class="text-red-500">*</span></label>
    <input type="number" name="harga" step="0.01" min="0" required
           value="<?php echo e(old('harga', $produk->harga ?? '')); ?>"
           class="w-full border rounded px-3 py-2">
    <?php $__errorArgs = ['harga'];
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
              class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan', $produk->keterangan ?? '')); ?></textarea>
</div><?php /**PATH /var/www/bindaud/resources/views/produk/_form.blade.php ENDPATH**/ ?>