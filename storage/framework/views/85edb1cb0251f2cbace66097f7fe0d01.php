

<?php $__env->startSection('title', 'Analisis'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Analisis Target & Realisasi</h1>


<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <input type="hidden" name="tab" value="<?php echo e($tab); ?>">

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
        <input type="date" name="tanggal_awal" value="<?php echo e($tglAwal); ?>" class="border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="<?php echo e($tglAkhir); ?>" class="border rounded px-3 py-2" required>
    </div>

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Terapkan</button>
</form>


<div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
    <a href="<?php echo e(route('analisis.export.excel', request()->query())); ?>"
       style="display: inline-flex; align-items: center; gap: 6px;
              background-color: #16a34a; color: white;
              padding: 8px 16px; border-radius: 6px;
              text-decoration: none; font-size: 14px; font-weight: 500;
              box-shadow: 0 1px 3px rgba(0,0,0,0.1);
              transition: background-color 0.2s;"
       onmouseover="this.style.backgroundColor='#15803d'"
       onmouseout="this.style.backgroundColor='#16a34a'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Export Excel
    </a>
    <a href="<?php echo e(route('analisis.export.pdf', request()->query())); ?>"
       style="display: inline-flex; align-items: center; gap: 6px;
              background-color: #dc2626; color: white;
              padding: 8px 16px; border-radius: 6px;
              text-decoration: none; font-size: 14px; font-weight: 500;
              box-shadow: 0 1px 3px rgba(0,0,0,0.1);
              transition: background-color 0.2s;"
       onmouseover="this.style.backgroundColor='#b91c1c'"
       onmouseout="this.style.backgroundColor='#dc2626'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        Export PDF
    </a>
</div>


<div class="mb-4 border-b border-gray-200">
    <nav class="flex flex-wrap gap-1">
        <?php
            $tabs = [
                'tren'         => '📈 Tren Bulanan',
                'mom-yoy'      => '📊 MoM & YoY',
                'perbandingan' => '🏢 Perbandingan Entitas',
                'per-akun'     => '📊 Per Akun',
                'drilldown'    => '🔍 Drill-Down',
                'anomali'      => '⚠️ Deteksi Anomali',
                'proyeksi'     => '🔮 Proyeksi',
                'heatmap'      => '🔥 Heatmap',
            ];
        ?>
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('analisis.index', array_merge(request()->query(), ['tab' => $key]))); ?>"
               class="px-4 py-2 rounded-t text-sm font-medium
                      <?php echo e($tab === $key
                          ? 'bg-white border border-b-white -mb-px text-indigo-700'
                          : 'text-gray-600 hover:bg-gray-100'); ?>">
                <?php echo e($label); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
</div>


<?php if($tab === 'tren'): ?>
    <?php echo $__env->make('analisis._tren', ['tren' => $tren], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'mom-yoy'): ?>
    <?php echo $__env->make('analisis._mom-yoy', ['momYoy' => $momYoy], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'perbandingan'): ?>
    <?php echo $__env->make('analisis._perbandingan', ['perbandingan' => $perbandingan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'per-akun'): ?>
    <?php echo $__env->make('analisis._per-akun', ['perAkun' => $perAkun], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'drilldown'): ?>
    <?php echo $__env->make('analisis._drilldown', ['drilldown' => $drilldown], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'anomali'): ?>
    <?php echo $__env->make('analisis._anomali', ['anomali' => $anomali], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'proyeksi'): ?>
    <?php echo $__env->make('analisis._proyeksi', ['proyeksi' => $proyeksi], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($tab === 'heatmap'): ?>
    <?php echo $__env->make('analisis._heatmap', ['heatmap' => $heatmap], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/analisis/index.blade.php ENDPATH**/ ?>