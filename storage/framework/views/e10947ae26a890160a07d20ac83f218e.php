
<?php $__env->startSection('title', 'Input Target Akun Lain'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-1">Input Target Akun Lain</h1>
    <p class="text-sm text-gray-500 mb-4">Target diinput untuk rentang tanggal sekaligus.</p>

    <form action="<?php echo e(route('target-akun-lain.store')); ?>" method="POST" class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
            <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
                <option value="">— Pilih Entitas —</option>
                <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($e->kd_entitas); ?>" <?php echo e(old('kd_entitas') === $e->kd_entitas ? 'selected' : ''); ?>>
                        <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Akun Lain <span class="text-red-500">*</span></label>
            <select name="kd_akun_lain" required class="w-full border rounded px-3 py-2">
                <option value="">— Pilih Akun Lain —</option>
                <?php $__currentLoopData = $akunLainList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($a->kd_akun_lain); ?>" <?php echo e(old('kd_akun_lain') === $a->kd_akun_lain ? 'selected' : ''); ?>>
                        <?php echo e($a->kd_akun_lain); ?> — <?php echo e($a->nama_akun_lain); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Awal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_awal" value="<?php echo e(old('tanggal_awal', now()->startOfMonth()->toDateString())); ?>"
                       required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Akhir <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_akhir" value="<?php echo e(old('tanggal_akhir', now()->endOfMonth()->toDateString())); ?>"
                       required class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Mode Distribusi <span class="text-red-500">*</span></label>
            <div class="flex gap-4 mt-1">
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="bulanan" <?php echo e(old('mode', 'bulanan') === 'bulanan' ? 'checked' : ''); ?>>
                    <span>Bulanan (dibagi jumlah hari)</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="harian" <?php echo e(old('mode') === 'harian' ? 'checked' : ''); ?>>
                    <span>Harian (nilai sama tiap hari)</span>
                </label>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nilai Target <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" min="0" name="nilai_target" value="<?php echo e(old('nilai_target')); ?>"
                   required class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="2" class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan')); ?></textarea>
        </div>

        <div class="flex gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan Target</button>
            <a href="<?php echo e(route('target-realisasi-akun-lain.index')); ?>" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi-akun-lain/create-target.blade.php ENDPATH**/ ?>