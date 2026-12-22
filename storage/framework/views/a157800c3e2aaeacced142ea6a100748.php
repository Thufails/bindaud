

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Dashboard Laba Rugi</h1>


<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Entitas</label>
        <select name="kd_entitas" class="border rounded px-3 py-2">
            <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($e->kd_entitas); ?>" <?php echo e($kdEntitas === $e->kd_entitas ? 'selected' : ''); ?>>
                    <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" value="<?php echo e($tanggalAwal); ?>"
               class="border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="<?php echo e($tanggalAkhir); ?>"
               class="border rounded px-3 py-2" required>
    </div>

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Tampilkan</button>

    <a href="<?php echo e(route('dashboard', ['kd_entitas' => $kdEntitas])); ?>"
       class="px-3 py-2 rounded border text-sm hover:bg-gray-50">
        Bulan Ini
    </a>
</form>

<div class="mb-3 text-xs text-gray-600">
    Periode: <span class="font-semibold"><?php echo e($tanggalAwal); ?></span>
    s/d <span class="font-semibold"><?php echo e($tanggalAkhir); ?></span>
</div>


<?php
    // Format angka absolut (selalu positif)
    $fmtAbs = fn($nilai, $dec = 0) => number_format(abs((float) $nilai), $dec, ',', '.');

    // Cek minus
    $isMinus = fn($nilai) => ((float) $nilai) < 0;

    /**
     * Warna HANYA untuk angka:
     *  - Nilai minus (apapun operasinya)  → merah
     *  - Operasi '-' (pengurang)          → merah
     *  - Operasi '+' nilai positif        → biru (target) / hijau (realisasi)
     *  - Nilai 0                          → abu-abu
     */
    $warnaAngka = function ($nilai, $operasi, $tipe = 'target') use ($isMinus) {
        $nilai = (float) $nilai;

        if ($nilai == 0) {
            return 'text-gray-400';
        }

        // Nilai minus ATAU operasi '-' → merah
        if ($isMinus($nilai) || ($operasi ?? '+') === '-') {
            return 'text-red-600';
        }

        // Operasi '+', nilai positif
        return $tipe === 'target' ? 'text-blue-700' : 'text-green-700';
    };
?>


<?php
    $tLaba = $labaTarget['laba_bersih']    ?? 0;
    $rLaba = $labaRealisasi['laba_bersih'] ?? 0;
    $tNpm  = $labaTarget['npm']            ?? 0;
    $rNpm  = $labaRealisasi['npm']         ?? 0;
    $capaianLaba = $tLaba != 0 ? round(($rLaba / $tLaba) * 100, 2) : null;
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
        <div class="text-sm text-gray-500">Laba Bersih Target</div>
        <div class="text-2xl font-bold <?php echo e($tLaba < 0 ? 'text-red-600' : 'text-blue-700'); ?>">
            <?php echo e($fmtAbs($tLaba)); ?>

        </div>
        <div class="text-xs text-gray-500 mt-1">NPM: <?php echo e(number_format($tNpm, 2, ',', '.')); ?>%</div>
    </div>
    <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
        <div class="text-sm text-gray-500">Laba Bersih Realisasi</div>
        <div class="text-2xl font-bold <?php echo e($rLaba < 0 ? 'text-red-600' : 'text-green-700'); ?>">
            <?php echo e($fmtAbs($rLaba)); ?>

        </div>
        <div class="text-xs text-gray-500 mt-1">NPM: <?php echo e(number_format($rNpm, 2, ',', '.')); ?>%</div>
    </div>
    <div class="bg-white p-4 rounded shadow border-l-4
        <?php echo e($capaianLaba === null ? 'border-gray-400' : ($capaianLaba >= 100 ? 'border-green-500' : 'border-red-500')); ?>">
        <div class="text-sm text-gray-500">Capaian Laba</div>
        <div class="text-2xl font-bold
            <?php echo e($capaianLaba === null ? 'text-gray-500' : ($capaianLaba >= 100 ? 'text-green-700' : 'text-red-600')); ?>">
            <?php if($capaianLaba !== null): ?>
                <?php echo e(number_format($capaianLaba, 2, ',', '.')); ?>%
            <?php else: ?>
                —
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="bg-blue-50 px-4 py-2 font-semibold text-blue-800 border-b border-blue-200">Target</div>
        <table class="min-w-full text-sm">
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $detailTargetRoot; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $nilai   = $d['nilai'] ?? 0;
                        $operasi = $d['operasi'] ?? '+';
                    ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <span class="font-mono text-xs text-gray-500"><?php echo e($d['kd_akun']); ?></span>
                            <?php echo e($d['nama_akun']); ?>

                        </td>
                        <td class="px-4 py-2 text-right font-mono <?php echo e($warnaAngka($nilai, $operasi, 'target')); ?>">
                            <?php if($nilai != 0): ?>
                                <?php echo e($fmtAbs($nilai)); ?>

                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="2" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                <?php endif; ?>
                <tr class="border-t bg-gray-50 font-semibold">
                    <td class="px-4 py-2">Laba Bersih</td>
                    <td class="px-4 py-2 text-right font-mono <?php echo e($tLaba < 0 ? 'text-red-600' : 'text-gray-900'); ?>">
                        <?php echo e($fmtAbs($tLaba)); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="bg-green-50 px-4 py-2 font-semibold text-green-800 border-b border-green-200">Realisasi</div>
        <table class="min-w-full text-sm">
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $detailRealisasiRoot; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $nilai   = $d['nilai'] ?? 0;
                        $operasi = $d['operasi'] ?? '+';
                    ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <span class="font-mono text-xs text-gray-500"><?php echo e($d['kd_akun']); ?></span>
                            <?php echo e($d['nama_akun']); ?>

                        </td>
                        <td class="px-4 py-2 text-right font-mono <?php echo e($warnaAngka($nilai, $operasi, 'realisasi')); ?>">
                            <?php if($nilai != 0): ?>
                                <?php echo e($fmtAbs($nilai)); ?>

                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="2" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                <?php endif; ?>
                <tr class="border-t bg-gray-50 font-semibold">
                    <td class="px-4 py-2">Laba Bersih</td>
                    <td class="px-4 py-2 text-right font-mono <?php echo e($rLaba < 0 ? 'text-red-600' : 'text-gray-900'); ?>">
                        <?php echo e($fmtAbs($rLaba)); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2 text-left">Kode Akun</th>
                <th class="px-4 py-2 text-left">Nama Akun</th>
                <th class="px-4 py-2 text-right">Target</th>
                <th class="px-4 py-2 text-right">Realisasi</th>
                <th class="px-4 py-2 text-right">Capaian</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $baris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $akun       = $row['akun'];
                    $operasi    = $akun->operasi ?? '+';
                    $isKode00   = $akun->kd_akun === '00';

                    // Depth sudah dihitung di controller
                    $depth      = $row['depth'] ?? 0;
                    $paddingPx  = $depth * 16;
                ?>
                <tr class="border-t hover:bg-gray-50
                    <?php echo e($isKode00 ? 'bg-purple-50 font-semibold' : ''); ?>">
                    
                    <td class="px-4 py-2 font-mono" style="padding-left: <?php echo e(16 + $paddingPx); ?>px;">
                        <?php echo e($akun->kd_akun); ?>

                    </td>

                    
                    <td class="px-4 py-2">
                        <span style="padding-left: <?php echo e($paddingPx); ?>px; display: inline-block;">
                            <?php echo e($akun->nama_akun); ?>

                        </span>
                    </td>

                    
                    <td class="px-4 py-2 text-right whitespace-nowrap font-mono <?php echo e($warnaAngka($row['target'], $operasi, 'target')); ?>">
                        <?php if($row['target'] != 0): ?>
                            <?php echo e($fmtAbs($row['target'])); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    
                    <td class="px-4 py-2 text-right whitespace-nowrap font-mono <?php echo e($warnaAngka($row['realisasi'], $operasi, 'realisasi')); ?>">
                        <?php if($row['realisasi'] != 0): ?>
                            <?php echo e($fmtAbs($row['realisasi'])); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    
                    <td class="px-4 py-2 text-right whitespace-nowrap">
                        <?php if($row['capaian'] !== null): ?>
                            <span class="<?php echo e($row['capaian'] >= 100 ? 'text-green-700 font-semibold' : 'text-red-600'); ?>">
                                <?php echo e($row['capaian']); ?>%
                            </span>
                        <?php else: ?>
                            <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<br>

<?php echo $__env->make('dashboard._grafik', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div id="modalExpandChart"
     class="fixed inset-0 bg-black/70 z-[999] hidden items-center justify-center p-4">
    <div class="bg-white rounded shadow-xl w-full max-w-7xl"
         style="height: 90vh; display: flex; flex-direction: column;">

        <div class="flex justify-between items-center px-4 py-3 border-b shrink-0">
            <div>
                <h3 class="font-semibold text-lg" id="modalExpandJudul">Grafik</h3>
                <p class="text-xs text-gray-500">Tekan ESC untuk menutup</p>
            </div>
            <div class="flex gap-2 items-center">
                <select id="modalJenisSelect" class="text-xs border rounded px-2 py-1">
                    <option value="">— Jenis —</option>
                    <option value="line">Line</option>
                    <option value="bar">Bar</option>
                    <option value="pie">Pie</option>
                    <option value="doughnut">Doughnut</option>
                </select>
                <button type="button" id="btnDownloadChart"
                        class="text-xs px-3 py-1.5 rounded border hover:bg-gray-50">⬇ Unduh PNG</button>
                <button type="button" id="btnCloseExpand"
                        class="text-gray-500 hover:text-gray-800 text-2xl leading-none px-2">×</button>
            </div>
        </div>

        <div class="flex-1 p-4 min-h-0">
            <div class="relative w-full h-full">
                <canvas id="chartExpandCanvas"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const modal       = document.getElementById('modalExpandChart');
    const elJudul     = document.getElementById('modalExpandJudul');
    const elCanvas    = document.getElementById('chartExpandCanvas');
    const btnClose    = document.getElementById('btnCloseExpand');
    const btnDownload = document.getElementById('btnDownloadChart');
    const elJenisSel  = document.getElementById('modalJenisSelect');

    let expandedChart = null;

    function destroyExpanded() {
        if (expandedChart) {
            try { expandedChart.destroy(); } catch (e) {}
            expandedChart = null;
        }
    }

    function bukaExpand(sourceCanvasId, judul) {
        const sourceCanvas = document.getElementById(sourceCanvasId);
        if (!sourceCanvas) { console.warn('Canvas tidak ada:', sourceCanvasId); return; }
        const sourceChart = Chart.getChart(sourceCanvas);
        if (!sourceChart) { alert('Grafik belum siap.'); return; }

        elJudul.textContent = judul || 'Grafik';
        elJenisSel.value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        destroyExpanded();

        const clonedData = JSON.parse(JSON.stringify(sourceChart.config.data));
        const clonedType = sourceChart.config.type;
        elJenisSel.value = ['line','bar','pie','doughnut'].includes(clonedType) ? clonedType : 'line';
        const isPie = (clonedType === 'pie' || clonedType === 'doughnut');

        expandedChart = new Chart(elCanvas.getContext('2d'), {
            type: clonedType,
            data: clonedData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 14, font: { size: 14 } } },
                    tooltip: {
                        titleFont: { size: 14 }, bodyFont: { size: 13 },
                        callbacks: {
                            label: (c) => {
                                const val = c.parsed.y !== undefined ? c.parsed.y : c.parsed;
                                return c.dataset.label + ': Rp ' + Number(val || 0).toLocaleString('id-ID');
                            },
                        },
                    },
                },
                scales: isPie ? {} : {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'), font: { size: 13 } },
                    },
                    x: { ticks: { font: { size: 12 } } },
                },
            },
        });
    }

    document.querySelectorAll('.btn-expand').forEach((btn) => {
        btn.addEventListener('click', () => bukaExpand(btn.dataset.chartId, btn.dataset.judul));
    });

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        destroyExpanded();
    }
    btnClose.addEventListener('click', tutupModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) tutupModal(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutupModal();
    });

    btnDownload.addEventListener('click', () => {
        if (!expandedChart) return;
        const a = document.createElement('a');
        a.href = expandedChart.toBase64Image();
        a.download = (elJudul.textContent || 'grafik').replace(/\s+/g, '_') + '.png';
        a.click();
    });

    elJenisSel.addEventListener('change', (e) => {
        if (!expandedChart || !e.target.value) return;
        expandedChart.config.type = e.target.value;
        const isPie = ['pie','doughnut'].includes(e.target.value);
        expandedChart.options.scales = isPie ? {} : {
            y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'), font: { size: 13 } } },
            x: { ticks: { font: { size: 12 } } },
        };
        expandedChart.update();
    });
})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/dashboard.blade.php ENDPATH**/ ?>