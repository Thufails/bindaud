

<?php $__env->startSection('title', 'Input Realisasi Akun Lain'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Input Realisasi — Akun Lain</h1>

<form action="<?php echo e(route('realisasi-akun-lain.store')); ?>" method="POST" id="formRealisasi"
      class="bg-white p-6 rounded shadow max-w-5xl mb-6">
    <?php echo csrf_field(); ?>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
            <select name="kd_entitas" id="kd_entitas" required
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
                        <?php echo e(old('kd_entitas') === $e->kd_entitas ? 'selected' : ''); ?>>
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
            <select name="kd_akun_lain" id="kd_akun_lain" required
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
                        <?php echo e(old('kd_akun_lain') === $a->kd_akun_lain ? 'selected' : ''); ?>>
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

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Awal <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_awal" id="tanggal_awal"
                   value="<?php echo e(old('tanggal_awal', now()->toDateString())); ?>" required
                   class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['tanggal_awal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['tanggal_awal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Akhir <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                   value="<?php echo e(old('tanggal_akhir', now()->toDateString())); ?>" required
                   class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['tanggal_akhir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['tanggal_akhir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Mode Distribusi <span class="text-red-500">*</span></label>
            <select name="mode" id="mode" required
                    class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['mode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <option value="harian"  <?php echo e(old('mode', 'harian') === 'harian'  ? 'selected' : ''); ?>>Harian (nilai sama tiap hari)</option>
                <option value="bulanan" <?php echo e(old('mode') === 'bulanan' ? 'selected' : ''); ?>>Bulanan (dibagi rata)</option>
            </select>
            <?php $__errorArgs = ['mode'];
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
        <label class="block text-sm font-medium mb-1">Nilai Total Realisasi <span class="text-red-500">*</span></label>
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
            <input type="number" step="0.01" min="0" name="nilai_realisasi" id="nilai_realisasi"
                   value="<?php echo e(old('nilai_realisasi')); ?>" required placeholder="0.00"
                   class="w-full border rounded pl-12 pr-3 py-2 text-right <?php $__errorArgs = ['nilai_realisasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        </div>
        <p class="text-xs text-gray-500 mt-1">
            Mode harian: nilai per hari. Mode bulanan: nilai total periode.
            <strong>Nilai default di tabel bisa diubah manual.</strong>
        </p>
        <?php $__errorArgs = ['nilai_realisasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Keterangan</label>
        <textarea name="keterangan" rows="2"
                  class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('keterangan')); ?></textarea>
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
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Simpan Realisasi
        </button>
        <a href="<?php echo e(route('target-realisasi-akun-lain.index')); ?>"
           class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>


<div id="wrapperPreview" class="hidden bg-white p-6 rounded shadow max-w-5xl">
    <h2 class="font-semibold text-gray-700 mb-2">
        Preview: <span id="previewAkun" class="text-indigo-700">—</span>
    </h2>
    <p class="text-xs text-gray-500 mb-3" id="previewInfo"></p>

    <div class="overflow-x-auto border rounded">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Tanggal</th>

                    
                    <?php if($adaHijriah ?? false): ?>
                        <th class="px-3 py-2 text-left">Tanggal Hijriah</th>
                    <?php endif; ?>

                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi (bisa diubah)</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody id="tbodyPreview">
                <tr><td colspan="<?php echo e(($adaHijriah ?? false) ? 6 : 5); ?>" class="px-3 py-4 text-center text-gray-500">Memuat...</td></tr>
            </tbody>
            <tfoot class="bg-gray-100 font-semibold">
                <tr>
                    <td class="px-3 py-2">TOTAL</td>
                    <?php if($adaHijriah ?? false): ?>
                        <td></td>
                    <?php endif; ?>
                    <td class="px-3 py-2 text-right" id="totalTarget">0,00</td>
                    <td class="px-3 py-2 text-right" id="totalRealisasi">0,00</td>
                    <td class="px-3 py-2 text-right" id="totalCapaian">—</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script>
(function () {
    const ADA_HIJRIAH  = <?php echo e(($adaHijriah ?? false) ? 'true' : 'false'); ?>;
    const elEntitas     = document.getElementById('kd_entitas');
    const elAkun        = document.getElementById('kd_akun_lain');
    const elTglAwal     = document.getElementById('tanggal_awal');
    const elTglAkhir    = document.getElementById('tanggal_akhir');
    const elNilaiTotal  = document.getElementById('nilai_realisasi');
    const elMode        = document.getElementById('mode');
    const elWrapper     = document.getElementById('wrapperPreview');
    const elTbody       = document.getElementById('tbodyPreview');
    const elPreviewAkun = document.getElementById('previewAkun');
    const elPreviewInfo = document.getElementById('previewInfo');
    const elTotalTarget    = document.getElementById('totalTarget');
    const elTotalRealisasi = document.getElementById('totalRealisasi');
    const elTotalCapaian   = document.getElementById('totalCapaian');

    const fmt = (n) => new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    }).format(n);

    const f = Math.pow(10, 2);
    function bulatkan(n) {
        return Math.round((n + Number.EPSILON) * f) / f;
    }

    let serverRows = [];

    async function muatPreview() {
        const kdEntitas = elEntitas.value;
        const kdAkun    = elAkun.value;
        const tglAwal   = elTglAwal.value;
        const tglAkhir  = elTglAkhir.value;

        if (!kdEntitas || !kdAkun || !tglAwal || !tglAkhir || tglAkhir < tglAwal) {
            serverRows = [];
            elWrapper.classList.add('hidden');
            return;
        }

        elWrapper.classList.remove('hidden');
        elTbody.innerHTML = `<tr><td colspan="${ADA_HIJRIAH ? 6 : 5}" class="px-3 py-4 text-center text-gray-500">Memuat...</td></tr>`;

        const url = new URL(`<?php echo e(route('api.target-realisasi-akun-lain-range')); ?>`, window.location.origin);
        url.searchParams.set('kd_entitas', kdEntitas);
        url.searchParams.set('kd_akun_lain', kdAkun);
        url.searchParams.set('tanggal_awal', tglAwal);
        url.searchParams.set('tanggal_akhir', tglAkhir);

        try {
            const res = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            serverRows = data.rows || [];
            elPreviewAkun.textContent = data.akun.kd_akun_lain + ' — ' + data.akun.nama_akun_lain;
            renderPreview(data.jumlah_hari);
        } catch (err) {
            elTbody.innerHTML = `<tr><td colspan="${ADA_HIJRIAH ? 6 : 5}" class="px-3 py-4 text-center text-red-600">Gagal memuat: ${err.message}</td></tr>`;
        }
    }

    function renderPreview(jumlahHari) {
        const nilaiTotal = parseFloat(elNilaiTotal.value) || 0;
        const isBulanan = elMode.value === 'bulanan';

        if (serverRows.length === 0 || nilaiTotal <= 0) {
            elTbody.innerHTML = `<tr><td colspan="${ADA_HIJRIAH ? 6 : 5}" class="px-3 py-4 text-center text-gray-500">Isi nilai realisasi total untuk melihat distribusi.</td></tr>`;
            elTotalTarget.textContent = '0,00';
            elTotalRealisasi.textContent = '0,00';
            elTotalCapaian.textContent = '—';
            return;
        }

        const nilaiBulat = bulatkan(nilaiTotal);
        let perHariArr = [];

        if (isBulanan) {
            const perHari = bulatkan(nilaiBulat / jumlahHari);
            const subtotal = bulatkan(perHari * (jumlahHari - 1));
            const sisa = bulatkan(nilaiBulat - subtotal);
            for (let i = 0; i < jumlahHari; i++) {
                perHariArr.push(i === jumlahHari - 1 ? sisa : perHari);
            }
        } else {
            for (let i = 0; i < jumlahHari; i++) perHariArr.push(nilaiBulat);
        }

        elTbody.innerHTML = '';
        serverRows.forEach((row, idx) => {
            const tgl = row.tanggal;
            const target = row.target || 0;
            const sudahAdaRealisasi = row.sudah_ada_realisasi === true;
            const belumAdaTarget = row.belum_ada_target === true;
            const nilaiAwal = sudahAdaRealisasi
                ? (row.realisasi || 0)
                : (belumAdaTarget ? 0 : perHariArr[idx]);

            // 🔽 Hijriah dari API
            let hijriahHtml = '<span class="text-gray-400">—</span>';
            if (ADA_HIJRIAH) {
                const h = row.hijriah;
                if (h && h.lengkap) {
                    hijriahHtml =
                        `<div class="font-medium text-emerald-700">${h.lengkap}</div>` +
                        `<div class="text-xs text-gray-500">${h.tanggal_h}</div>`;
                }
            }
            const hijriahTd = ADA_HIJRIAH
                ? `<td class="px-3 py-2 whitespace-nowrap">${hijriahHtml}</td>`
                : '';

            let statusHtml;
            if (belumAdaTarget) {
                statusHtml = '<span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">belum ada target</span>';
            } else if (sudahAdaRealisasi) {
                statusHtml = '<span class="text-xs bg-yellow-200 text-yellow-800 px-2 py-0.5 rounded">sudah ada — edit jika perlu</span>';
            } else {
                statusHtml = '<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">baru</span>';
            }

            const tr = document.createElement('tr');
            tr.className = 'border-t ' + (sudahAdaRealisasi || belumAdaTarget ? 'bg-gray-50' : 'hover:bg-gray-50');
            tr.innerHTML = `
                <td class="px-3 py-2 font-mono whitespace-nowrap">${tgl}</td>
                ${hijriahTd}
                <td class="px-3 py-2 text-right whitespace-nowrap ${target > 0 ? 'text-blue-700 font-medium' : 'text-gray-400'}">
                    ${target > 0 ? fmt(target) : '—'}
                </td>
                <td class="px-3 py-2 text-right">
                    <input type="number" step="0.01" min="0"
                           name="nilai_per_tanggal[${tgl}]"
                           value="${nilaiAwal}"
                           data-tanggal="${tgl}"
                           data-target="${target}"
                           data-existing="${sudahAdaRealisasi ? 1 : 0}"
                           ${belumAdaTarget ? 'disabled' : ''}
                           class="input-realisasi w-32 border rounded px-2 py-1 text-right text-sm
                                  ${sudahAdaRealisasi ? 'bg-yellow-100' : ''}
                                  ${belumAdaTarget ? 'bg-gray-100 cursor-not-allowed' : ''}">
                </td>
                <td class="px-3 py-2 text-right capaian-cell">—</td>
                <td class="px-3 py-2 text-center">${statusHtml}</td>
            `;
            elTbody.appendChild(tr);
        });

        updateTotals();
    }

    function updateTotals() {
        let totalTarget = 0, totalRealisasi = 0;
        elTbody.querySelectorAll('tr').forEach(tr => {
            const input = tr.querySelector('.input-realisasi');
            if (!input) return;

            const target = parseFloat(input.dataset.target) || 0;
            const nilai = parseFloat(input.value) || 0;
            totalTarget += target;
            totalRealisasi += nilai;

            const capaianCell = tr.querySelector('.capaian-cell');
            if (target > 0) {
                const pct = (nilai / target) * 100;
                const color = pct >= 100 ? 'text-green-700 font-semibold' : 'text-red-600';
                capaianCell.innerHTML = `<span class="${color}">${pct.toFixed(2)}%</span>`;
            } else {
                capaianCell.innerHTML = '<span class="text-gray-400">—</span>';
            }
        });

        elTotalTarget.textContent = fmt(totalTarget);
        elTotalRealisasi.textContent = fmt(totalRealisasi);
        if (totalTarget > 0) {
            const pct = (totalRealisasi / totalTarget) * 100;
            elTotalCapaian.innerHTML = `<span class="${pct >= 100 ? 'text-green-700' : 'text-red-600'}">${pct.toFixed(2)}%</span>`;
        } else {
            elTotalCapaian.textContent = '—';
        }
    }

    [elEntitas, elAkun, elTglAwal, elTglAkhir, elMode].forEach(el => {
        el.addEventListener('change', muatPreview);
    });
    elNilaiTotal.addEventListener('input', () => renderPreview(serverRows.length));

    elTbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-realisasi')) updateTotals();
    });

    if (elEntitas.value && elAkun.value) muatPreview();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target-realisasi-akun-lain/create-realisasi.blade.php ENDPATH**/ ?>