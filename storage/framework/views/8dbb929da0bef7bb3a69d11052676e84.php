

<?php $__env->startSection('title', 'Input Target'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-1">Input Target</h1>
    <p class="text-sm text-gray-500 mb-4">
        Target diinput untuk <strong>rentang tanggal</strong> sekaligus.
        Nilai akan didistribusikan ke setiap hari sesuai mode yang dipilih.
    </p>

    <form action="<?php echo e(route('target.store')); ?>" method="POST"
          class="bg-white p-6 rounded shadow" id="form-target">
        <?php echo csrf_field(); ?>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
            <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
                <option value="">— Pilih Entitas —</option>
                <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($e->kd_entitas); ?>"
                        <?php echo e(old('kd_entitas') === $e->kd_entitas ? 'selected' : ''); ?>>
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
                        <?php echo e(old('kd_akun') === $a->kd_akun ? 'selected' : ''); ?>>
                        <?php echo e($a->kd_akun); ?> — <?php echo e($a->nama_akun); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Awal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_awal" id="tanggal_awal"
                       value="<?php echo e(old('tanggal_awal', now()->startOfMonth()->toDateString())); ?>"
                       required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Akhir <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                       value="<?php echo e(old('tanggal_akhir', now()->endOfMonth()->toDateString())); ?>"
                       required class="w-full border rounded px-3 py-2">
            </div>
        </div>

        
        <?php if($adaHijriah ?? false): ?>
            <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 p-3">
                <div class="font-semibold text-emerald-800 text-sm mb-1">
                    Rentang Tanggal Hijriah <span class="text-gray-500 font-normal">(otomatis)</span>
                </div>
                <div id="hijriah-rentang" class="text-sm text-gray-700">
                    <span class="text-gray-400">Pilih rentang tanggal untuk melihat konversi hijriah.</span>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Mode Distribusi <span class="text-red-500">*</span></label>
            <div class="flex gap-4 mt-1">
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="bulanan" id="mode_bulanan"
                           <?php echo e(old('mode', 'bulanan') === 'bulanan' ? 'checked' : ''); ?>>
                    <span><strong>Bulanan</strong> — nilai dibagi jumlah hari</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="harian" id="mode_harian"
                           <?php echo e(old('mode') === 'harian' ? 'checked' : ''); ?>>
                    <span><strong>Harian</strong> — nilai sama tiap hari</span>
                </label>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nilai Target <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" min="0" name="nilai_target" id="nilai"
                   value="<?php echo e(old('nilai_target')); ?>" required
                   class="w-full border rounded px-3 py-2">
            <p class="text-xs text-gray-500 mt-1">
                Untuk mode <strong>bulanan</strong>, ini adalah nilai total periode.
                Untuk mode <strong>harian</strong>, ini adalah nilai per hari.
            </p>
        </div>

        <div id="preview" class="hidden mb-4 rounded border border-indigo-200 bg-indigo-50 p-4 text-sm">
            <div class="font-semibold text-indigo-800 mb-2">Preview Distribusi</div>
            <div id="preview-info" class="text-gray-700"></div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="2"
                      class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan')); ?></textarea>
        </div>

        <div class="flex gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan Target</button>
            <a href="<?php echo e(route('target-realisasi.index')); ?>"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    const DECIMALS = <?php echo e(\App\Services\AkunTreeService::DECIMALS); ?>;
    const ADA_HIJRIAH = <?php echo e(($adaHijriah ?? false) ? 'true' : 'false'); ?>;
    const URL_KONVERSI = "<?php echo e(route('konversi.ajax')); ?>";

    const awal   = document.getElementById('tanggal_awal');
    const akhir  = document.getElementById('tanggal_akhir');
    const nilai  = document.getElementById('nilai');
    const preview      = document.getElementById('preview');
    const previewInfo  = document.getElementById('preview-info');
    const modeBulanan  = document.getElementById('mode_bulanan');
    const modeHarian   = document.getElementById('mode_harian');

    const bulatkan = (n) => Math.round((n + Number.EPSILON) * Math.pow(10, DECIMALS)) / Math.pow(10, DECIMALS);

    function hitungHari() {
        if (!awal.value || !akhir.value) return 0;
        const a = new Date(awal.value + 'T00:00:00');
        const b = new Date(akhir.value + 'T00:00:00');
        if (isNaN(a) || isNaN(b) || b < a) return 0;
        return Math.floor((b - a) / 86400000) + 1;
    }

    const fmt = (n) => new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: DECIMALS,
        maximumFractionDigits: DECIMALS,
    }).format(n);

    async function fetchHijriahRentang() {
        if (!ADA_HIJRIAH) return;
        const el = document.getElementById('hijriah-rentang');
        if (!el) return;

        const a = awal.value, b = akhir.value;
        if (!a || !b || b < a) {
            el.innerHTML = '<span class="text-gray-400">Pilih rentang tanggal yang valid.</span>';
            return;
        }
        el.innerHTML = '<span class="text-gray-500">Memuat...</span>';

        try {
            const [resA, resB] = await Promise.all([
                fetch(`${URL_KONVERSI}?tanggal=${encodeURIComponent(a)}`).then(r => r.json()),
                fetch(`${URL_KONVERSI}?tanggal=${encodeURIComponent(b)}`).then(r => r.json()),
            ]);

            const fmtA = resA.lengkap
                ? `${resA.lengkap} <span class="text-gray-500">(${resA.tanggal_h})</span>`
                : '<span class="text-red-500">tidak ditemukan</span>';
            const fmtB = resB.lengkap
                ? `${resB.lengkap} <span class="text-gray-500">(${resB.tanggal_h})</span>`
                : '<span class="text-red-500">tidak ditemukan</span>';

            el.innerHTML =
                `<div><strong>Awal:</strong> ${fmtA}</div>` +
                `<div><strong>Akhir:</strong> ${fmtB}</div>`;
        } catch (e) {
            el.innerHTML = '<span class="text-red-500">Gagal memuat data hijriah.</span>';
        }
    }

    function render() {
        const hari  = hitungHari();
        const total = parseFloat(nilai.value) || 0;
        if (hari <= 0 || total <= 0) {
            preview.classList.add('hidden');
            return;
        }
        preview.classList.remove('hidden');

        const totalBulat = bulatkan(total);

        if (modeBulanan.checked) {
            const perHari  = bulatkan(totalBulat / hari);
            const subtotal = bulatkan(perHari * (hari - 1));
            const sisa     = bulatkan(totalBulat - subtotal);

            previewInfo.innerHTML =
                `Jumlah hari: <strong>${hari}</strong><br>` +
                `Total nilai (dibulatkan): <strong>${fmt(totalBulat)}</strong><br>` +
                `Nilai per hari: <strong>${fmt(perHari)}</strong><br>` +
                `Hari terakhir disesuaikan: <strong>${fmt(sisa)}</strong> ` +
                `<span class="text-gray-500">(agar total pas)</span><br>` +
                `<span class="text-gray-500">Total terverifikasi: ${fmt(bulatkan(perHari * (hari - 1) + sisa))}</span>`;
        } else {
            const perHari = totalBulat;
            const grand   = bulatkan(perHari * hari);
            previewInfo.innerHTML =
                `Jumlah hari: <strong>${hari}</strong><br>` +
                `Nilai per hari (dibulatkan): <strong>${fmt(perHari)}</strong><br>` +
                `Total keseluruhan: <strong>${fmt(grand)}</strong>`;
        }
    }

    [awal, akhir, nilai].forEach(el => el.addEventListener('input', render));
    [modeBulanan, modeHarian].forEach(el => el.addEventListener('change', render));

    if (ADA_HIJRIAH) {
        [awal, akhir].forEach(el => el.addEventListener('change', fetchHijriahRentang));
        if (awal.value && akhir.value) fetchHijriahRentang();
    }

    render();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi/create-target.blade.php ENDPATH**/ ?>