

<?php $__env->startSection('title', 'Input Konversi Satu Bulan Hijriah'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold mb-1">Input Konversi Satu Bulan Hijriah</h1>
    <p class="text-sm text-gray-500 mb-4">
        Pilih <strong>rentang tanggal masehi</strong>, lalu ketik <strong>bulan</strong> dan
        <strong>tahun hijriah</strong> secara manual. Sistem otomatis menetapkan tanggal awal
        sebagai <strong>hari ke-1</strong> dan tanggal akhir sebagai <strong>hari terakhir</strong>
        (maksimal 30 hari).
    </p>

    
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4 text-sm">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>• <?php echo e($err); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('konversi-tanggal.store')); ?>" method="POST"
          class="bg-white p-6 rounded shadow" id="form-bulan">
        <?php echo csrf_field(); ?>

        
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">
                Rentang Tanggal Masehi <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Tanggal Awal (hari ke-1)</label>
                    <input type="date" name="tanggal_awal" id="tanggal_awal" required
                           value="<?php echo e(old('tanggal_awal', now()->toDateString())); ?>"
                           class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Tanggal Akhir (hari terakhir)</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" required
                           value="<?php echo e(old('tanggal_akhir', now()->toDateString())); ?>"
                           class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1" id="info-jumlah-hari">
                Jumlah hari: 1
            </p>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Bulan Hijriah <span class="text-red-500">*</span>
                </label>
                <input type="text" name="bulan_h" id="bulan_h" required
                       value="<?php echo e(old('bulan_h', $defaultBulan ?? '')); ?>"
                       placeholder="Contoh: Sya'ban, Ramadhan, Syawal..."
                       class="w-full border rounded px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">
                    Ketik manual. Contoh: <em>Muharram, Safar, Rabiul Awal, ... Dzulhijjah</em>
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tahun Hijriah <span class="text-red-500">*</span>
                </label>
                <input type="text" name="tahun_h" id="tahun_h" required
                       value="<?php echo e(old('tahun_h', $defaultTahun ?? '1447')); ?>"
                       placeholder="Contoh: 1447"
                       class="w-full border rounded px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">
                    Ketik manual. Contoh: <em>1447</em>
                </p>
            </div>
        </div>

        
        <div id="preview-wrap" class="mb-4 rounded border border-emerald-200 bg-emerald-50 p-3">
            <div class="font-semibold text-emerald-800 text-sm mb-2">
                Preview Konversi
                <span class="text-gray-500 font-normal" id="preview-info"></span>
            </div>

            <div class="overflow-x-auto border rounded bg-white max-h-80 overflow-y-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs sticky top-0">
                        <tr>
                            <th class="px-3 py-2 text-left">Tanggal Masehi</th>
                            <th class="px-3 py-2 text-center">Hari</th>
                            <th class="px-3 py-2 text-left">Bulan Hijriah</th>
                            <th class="px-3 py-2 text-center">Tahun</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-preview">
                        
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500 mt-2">
                ⚠️ Jika ada tanggal yang sudah ada di database, sistem akan menolak seluruh simpan.
                Periksa dulu di <a href="<?php echo e(route('konversi-tanggal.index')); ?>"
                class="text-indigo-600 hover:underline">halaman index</a>.
            </p>
        </div>

        
        <div class="flex gap-3">
            <button type="submit" id="btn-simpan"
                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Simpan Semua
            </button>
            <a href="<?php echo e(route('konversi-tanggal.index')); ?>"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    const elAwal    = document.getElementById('tanggal_awal');
    const elAkhir   = document.getElementById('tanggal_akhir');
    const elBulan   = document.getElementById('bulan_h');
    const elTahun   = document.getElementById('tahun_h');
    const elInfo    = document.getElementById('info-jumlah-hari');
    const tbody     = document.getElementById('tbody-preview');
    const elInfo2   = document.getElementById('preview-info');
    const btnSimpan = document.getElementById('btn-simpan');

    const pad = (n, len = 2) => String(n).padStart(len, '0');

    function hitungHari() {
        if (!elAwal.value || !elAkhir.value) return 0;
        const a = new Date(elAwal.value + 'T00:00:00');
        const b = new Date(elAkhir.value + 'T00:00:00');
        if (isNaN(a) || isNaN(b) || b < a) return 0;
        return Math.floor((b - a) / 86400000) + 1;
    }

    function formatTanggal(date) {
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }

    function render() {
        const jumlah    = hitungHari();
        const bulan     = elBulan.value.trim();
        const tahun     = elTahun.value.trim();
        const tahunAngka = parseInt(tahun, 10);

        // Info jumlah hari
        if (jumlah <= 0) {
            elInfo.textContent = 'Rentang tanggal tidak valid.';
            elInfo.className = 'text-xs text-red-600 mt-1';
            btnSimpan.disabled = true;
            btnSimpan.classList.add('opacity-50', 'cursor-not-allowed');
        } else if (jumlah > 30) {
            elInfo.textContent = `⚠️ Jumlah hari ${jumlah} melebihi 30. Maksimal 30 hari per bulan hijriah.`;
            elInfo.className = 'text-xs text-red-600 mt-1';
            btnSimpan.disabled = true;
            btnSimpan.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            elInfo.textContent = `Jumlah hari: ${jumlah} (valid, maksimal 30).`;
            elInfo.className = 'text-xs text-green-600 mt-1';
            btnSimpan.disabled = false;
            btnSimpan.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        // Render tabel
        tbody.innerHTML = '';

        if (jumlah <= 0 || !bulan || !tahunAngka) {
            elInfo2.textContent = '';
            return;
        }

        elInfo2.textContent = `— ${jumlah} baris akan disimpan`;

        const start = new Date(elAwal.value + 'T00:00:00');
        for (let i = 0; i < jumlah; i++) {
            const tgl = new Date(start);
            tgl.setDate(start.getDate() + i);

            const hari = i + 1;
            const masehiStr = formatTanggal(tgl);

            const tr = document.createElement('tr');
            tr.className = 'border-t ' + (i % 2 === 0 ? 'bg-white' : 'bg-gray-50');
            tr.innerHTML = `
                <td class="px-3 py-1.5 whitespace-nowrap">${masehiStr}</td>
                <td class="px-3 py-1.5 text-center">${hari}</td>
                <td class="px-3 py-1.5">${bulan}</td>
                <td class="px-3 py-1.5 text-center">${tahun}</td>
            `;
            tbody.appendChild(tr);
        }
    }

    [elAwal, elAkhir, elBulan, elTahun].forEach(el => {
        el.addEventListener('input', render);
        el.addEventListener('change', render);
    });

    render();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/konversi-tanggal/create.blade.php ENDPATH**/ ?>