

<?php $__env->startSection('title', 'Edit Target/Realisasi Akun Lain'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl">
    <h1 class="text-2xl font-bold mb-1">Edit Target / Realisasi Akun Lain</h1>
    <p class="text-sm text-gray-500 mb-4">
        Satu baris = satu kombinasi entitas + akun lain + tanggal.
        Kosongkan salah satu nilai jika baris hanya berisi target atau realisasi.
    </p>

    <form action="<?php echo e(route('target-realisasi-akun-lain.update', $targetRealisasiAkunLain)); ?>"
          method="POST" class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
                <select name="kd_entitas" required
                        class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">— Pilih Entitas —</option>
                    <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($e->kd_entitas); ?>"
                            <?php echo e(old('kd_entitas', $targetRealisasiAkunLain->kd_entitas) === $e->kd_entitas ? 'selected' : ''); ?>>
                            <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Akun Lain <span class="text-red-500">*</span></label>
                <select name="kd_akun_lain" required
                        class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['kd_akun_lain'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">— Pilih Akun Lain —</option>
                    <?php $__currentLoopData = $akunLainList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($a->kd_akun_lain); ?>"
                            <?php echo e(old('kd_akun_lain', $targetRealisasiAkunLain->kd_akun_lain) === $a->kd_akun_lain ? 'selected' : ''); ?>>
                            <?php echo e($a->kd_akun_lain); ?> — <?php echo e($a->nama_akun_lain); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['kd_akun_lain'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal" id="tanggal"
                   value="<?php echo e(old('tanggal', $targetRealisasiAkunLain->tanggal->format('Y-m-d'))); ?>" required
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
        </div>

        
        <?php if($adaHijriah ?? false): ?>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">
                    Tanggal Hijriah <span class="text-gray-400 font-normal">(otomatis)</span>
                </label>
                <input type="text" id="tanggal_hijriah" readonly
                       value="<?php echo e($hijriahLengkap ?? ''); ?>"
                       placeholder="Akan terisi otomatis saat tanggal dipilih"
                       class="w-full border rounded px-3 py-2 bg-gray-50 text-emerald-700">
            </div>
        <?php endif; ?>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nilai Target</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
                    <input type="number" step="0.01" min="0" name="nilai_target"
                           value="<?php echo e(old('nilai_target', $targetRealisasiAkunLain->nilai_target)); ?>"
                           placeholder="0.00"
                           class="w-full border rounded pl-12 pr-3 py-2 text-right <?php $__errorArgs = ['nilai_target'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                </div>
                <?php $__errorArgs = ['nilai_target'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini tidak punya target.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nilai Realisasi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
                    <input type="number" step="0.01" min="0" name="nilai_realisasi"
                           value="<?php echo e(old('nilai_realisasi', $targetRealisasiAkunLain->nilai_realisasi)); ?>"
                           placeholder="0.00"
                           class="w-full border rounded pl-12 pr-3 py-2 text-right <?php $__errorArgs = ['nilai_realisasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                </div>
                <?php $__errorArgs = ['nilai_realisasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini belum ada realisasi.</p>
            </div>
        </div>

        
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="2"
                      class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('keterangan', $targetRealisasiAkunLain->keterangan)); ?></textarea>
            <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="flex gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
            <a href="<?php echo e(route('target-realisasi-akun-lain.index')); ?>"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<?php if($adaHijriah ?? false): ?>
<script>
(function () {
    const inputTanggal = document.getElementById('tanggal');
    const inputHijriah = document.getElementById('tanggal_hijriah');
    const URL_KONVERSI = "<?php echo e(route('konversi.ajax')); ?>";

    if (!inputTanggal || !inputHijriah) return;

    inputTanggal.addEventListener('change', function () {
        const tgl = this.value;
        if (!tgl) { inputHijriah.value = ''; return; }
        inputHijriah.value = 'Memuat...';
        fetch(`${URL_KONVERSI}?tanggal=${encodeURIComponent(tgl)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            inputHijriah.value = (res && res.lengkap)
                ? res.lengkap + ' (' + res.tanggal_h + ')'
                : 'Tidak ditemukan di tabel konversi';
        })
        .catch(() => { inputHijriah.value = 'Gagal memuat data hijriah'; });
    });
})();
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi-akun-lain/edit.blade.php ENDPATH**/ ?>