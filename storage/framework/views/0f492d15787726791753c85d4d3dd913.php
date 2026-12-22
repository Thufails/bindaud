

<?php $__env->startSection('title', 'Edit Data Target/Realisasi'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Edit Data Target / Realisasi</h1>

<form action="<?php echo e(route('target-realisasi.update', $targetRealisasi->id)); ?>" method="POST"
      class="bg-white p-6 rounded shadow max-w-2xl">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
        <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Entitas —</option>
            <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($e->kd_entitas); ?>"
                    <?php echo e(old('kd_entitas', $targetRealisasi->kd_entitas) === $e->kd_entitas ? 'selected' : ''); ?>>
                    <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Akun <span class="text-red-500">*</span></label>
        <select name="kd_akun" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Akun —</option>
            <?php $__currentLoopData = $akunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($a->kd_akun); ?>"
                    <?php echo e(old('kd_akun', $targetRealisasi->kd_akun) === $a->kd_akun ? 'selected' : ''); ?>>
                    <?php echo e($a->kd_akun); ?> — <?php echo e($a->nama_akun); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal" id="tanggal"
               value="<?php echo e(old('tanggal', \Carbon\Carbon::parse($targetRealisasi->tanggal)->format('Y-m-d'))); ?>"
               required class="w-full border rounded px-3 py-2">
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

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nilai Target</label>
        <input type="number" step="0.01" min="0" name="nilai_target"
               value="<?php echo e(old('nilai_target', $targetRealisasi->nilai_target)); ?>"
               placeholder="Kosongkan jika tidak ada target"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini hanya berisi realisasi.</p>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nilai Realisasi</label>
        <input type="number" step="0.01" min="0" name="nilai_realisasi"
               value="<?php echo e(old('nilai_realisasi', $targetRealisasi->nilai_realisasi)); ?>"
               placeholder="Kosongkan jika belum ada realisasi"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini hanya berisi target.</p>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-1">Keterangan</label>
        <textarea name="keterangan" rows="2"
                  class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan', $targetRealisasi->keterangan)); ?></textarea>
    </div>

    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
        <a href="<?php echo e(route('target-realisasi.index')); ?>"
           class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>

<?php if($adaHijriah ?? false): ?>
<script>
(function () {
    const inputTanggal  = document.getElementById('tanggal');
    const inputHijriah  = document.getElementById('tanggal_hijriah');
    const URL_KONVERSI  = "<?php echo e(route('konversi.ajax')); ?>";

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi/edit.blade.php ENDPATH**/ ?>