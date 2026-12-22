
<?php echo csrf_field(); ?>
<?php if(isset($komplain)): ?>
    <?php echo method_field('PUT'); ?>
<?php endif; ?>


<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
    <input type="date" name="tanggal"
           value="<?php echo e(old('tanggal', isset($komplain) ? $komplain->tanggal->format('Y-m-d') : now()->toDateString())); ?>"
           required
           class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
    <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <p class="text-xs text-gray-500 mt-1">Bulan & tahun akan terisi otomatis dari tanggal.</p>
</div>


<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Uraian <span class="text-red-500">*</span></label>
    <textarea name="uraian" rows="3" maxlength="225" required
              class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['uraian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('uraian', $komplain->uraian ?? '')); ?></textarea>
    <?php $__errorArgs = ['uraian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>


<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="kategori" required class="w-full border rounded px-3 py-2">
            <?php $__currentLoopData = ['Produk','Layanan','Pengiriman','Pembayaran','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($opt); ?>"
                    <?php echo e(old('kategori', $komplain->kategori ?? '') === $opt ? 'selected' : ''); ?>>
                    <?php echo e($opt); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Prioritas <span class="text-red-500">*</span></label>
        <select name="prioritas" required class="w-full border rounded px-3 py-2">
            <?php $__currentLoopData = ['Rendah','Sedang','Tinggi','Kritis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($opt); ?>"
                    <?php echo e(old('prioritas', $komplain->prioritas ?? '') === $opt ? 'selected' : ''); ?>>
                    <?php echo e($opt); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['prioritas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>


<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium mb-1">Sumber <span class="text-red-500">*</span></label>
        <select name="sumber" required class="w-full border rounded px-3 py-2">
            <?php $__currentLoopData = ['Email','Telepon','WhatsApp','Media Sosial','Tatap Muka','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($opt); ?>"
                    <?php echo e(old('sumber', $komplain->sumber ?? '') === $opt ? 'selected' : ''); ?>>
                    <?php echo e($opt); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['sumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
        <select name="status" required class="w-full border rounded px-3 py-2">
            <?php $__currentLoopData = [0 => 'Open', 1 => 'Proses', 2 => 'Selesai', 3 => 'Batal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>"
                    <?php echo e((string) old('status', $komplain->status ?? 0) === (string) $val ? 'selected' : ''); ?>>
                    <?php echo e($label); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<?php if(auth()->guard()->check()): ?>
    <div class="mb-4 text-xs text-gray-500">
        Dicatat oleh: <strong><?php echo e(auth()->user()->name); ?></strong>
    </div>
<?php endif; ?><?php /**PATH /var/www/bindaud/resources/views/komplain/_form.blade.php ENDPATH**/ ?>