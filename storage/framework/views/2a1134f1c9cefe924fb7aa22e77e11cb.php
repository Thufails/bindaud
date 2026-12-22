

<?php $__env->startSection('title', 'Edit Konversi Tanggal'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-1">Edit Konversi Tanggal</h1>
    <p class="text-sm text-gray-500 mb-4">
        Ubah pemetaan satu baris tanggal masehi → hijriah.
        Kode <code>tanggal_h</code> dibuat otomatis dari hari, bulan, dan tahun.
    </p>

    
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4 text-sm">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>• <?php echo e($err); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    
    <div class="bg-blue-50 border border-blue-200 text-blue-800 p-3 rounded mb-4 text-sm">
        <div><strong>ID:</strong> <?php echo e($item->id); ?></div>
        <div><strong>Tanggal Masehi Saat Ini:</strong>
            <?php echo e($item->tanggal->format('d-m-Y')); ?>

        </div>
        <div><strong>Tanggal Hijriah Saat Ini:</strong>
            <span class="font-mono"><?php echo e($item->tanggal_h); ?></span>
            (<?php echo e($item->hari_h); ?> <?php echo e($item->bulan_h); ?> <?php echo e($item->tahun_h); ?> H)
        </div>
    </div>

    <form action="<?php echo e(route('konversi-tanggal.update', $item->id)); ?>" method="POST"
          class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Tanggal Masehi <span class="text-red-500">*</span>
            </label>
            <input type="date" name="tanggal" required
                   value="<?php echo e(old('tanggal', $item->tanggal->format('Y-m-d'))); ?>"
                   class="w-full border rounded px-3 py-2">
            <p class="text-xs text-gray-500 mt-1">Format YYYY-MM-DD.</p>
            <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Hari Hijriah <span class="text-red-500">*</span>
                </label>
                <input type="number" name="hari_h" id="hari_h" min="1" max="30" required
                       value="<?php echo e(old('hari_h', (int) $item->hari_h)); ?>"
                       placeholder="1 - 30"
                       class="w-full border rounded px-3 py-2">
                <?php $__errorArgs = ['hari_h'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">
                    Bulan Hijriah <span class="text-red-500">*</span>
                </label>
                <input type="text" name="bulan_h" id="bulan_h" required
                       value="<?php echo e(old('bulan_h', $item->bulan_h)); ?>"
                       placeholder="Contoh: Sya'ban, Ramadhan..."
                       class="w-full border rounded px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">
                    Ketik manual. Contoh: <em>Muharram, Safar, Rajab, Sya'ban, Ramadhan, ...</em>
                </p>
                <?php $__errorArgs = ['bulan_h'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tahun Hijriah <span class="text-red-500">*</span>
                </label>
                <input type="text" name="tahun_h" id="tahun_h" required
                       value="<?php echo e(old('tahun_h', $item->tahun_h)); ?>"
                       placeholder="Contoh: 1447"
                       class="w-full border rounded px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">
                    Ketik manual. Contoh: <em>1447</em>
                </p>
                <?php $__errorArgs = ['tahun_h'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 p-3 text-sm">
            <div class="font-semibold text-emerald-800 mb-1">Preview Kode Hijriah</div>
            <div class="text-emerald-700 font-mono text-lg" id="preview-tanggal-h">
                <?php echo e($item->tanggal_h); ?>

            </div>
            <div class="text-xs text-gray-500 mt-1">
                Format: <code>YYYY-MM-DD</code> (tahun-bulan-hari), dibuat otomatis
                dari input di atas. Bulan dikonversi ke angka (mis. Sya'ban → 08).
            </div>
        </div>

        
        <div class="flex gap-3">
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Update
            </button>
            <a href="<?php echo e(route('konversi-tanggal.index')); ?>"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    // Peta bulan → angka (case-insensitive)
    const MAP = {
        'muharram': 1,
        'safar': 2,
        'rabiul awal': 3,
        'rabiul akhir': 4,
        'jumadil awal': 5,
        'jumadil akhir': 6,
        'rajab': 7,
        "sya'ban": 8,
        'syaban': 8,
        'ramadhan': 9,
        'ramadan': 9,
        'syawal': 10,
        "dzulqa'dah": 11,
        'dzulqadah': 11,
        'dzulhijjah': 12,
        'dzulhijah': 12,
    };

    const hari    = document.getElementById('hari_h');
    const bulan   = document.getElementById('bulan_h');
    const tahun   = document.getElementById('tahun_h');
    const preview = document.getElementById('preview-tanggal-h');

    const pad = (n, len = 2) => String(n).padStart(len, '0');

    function normalisasi(s) {
        return s.toLowerCase().trim().replace(/\s+/g, ' ');
    }

    function render() {
        const h = parseInt(hari.value, 10);
        const t = parseInt(tahun.value, 10);
        const b = MAP[normalisasi(bulan.value)];

        if (!h || !b || !t) {
            preview.textContent = '—';
            preview.classList.add('text-red-500');
            preview.classList.remove('text-emerald-700');
            return;
        }

        preview.classList.remove('text-red-500');
        preview.classList.add('text-emerald-700');
        preview.textContent = `${pad(t, 4)}-${pad(b)}-${pad(h)}`;
    }

    [hari, bulan, tahun].forEach(el => {
        el.addEventListener('input', render);
        el.addEventListener('change', render);
    });

    render();
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/konversi-tanggal/edit.blade.php ENDPATH**/ ?>