<?php echo csrf_field(); ?>

<?php if(isset($penjualan)): ?>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">No Transaksi</label>
        <input type="text" value="<?php echo e($penjualan->no_transaksi); ?>" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-mono">
    </div>
<?php else: ?>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">No Transaksi (otomatis)</label>
        <input type="text" value="<?php echo e($noTransaksi); ?>" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-mono">
        <p class="text-xs text-gray-500 mt-1">Akan di-generate ulang saat simpan berdasarkan tanggal.</p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal" required
               value="<?php echo e(old('tanggal', isset($penjualan) ? $penjualan->tanggal->format('Y-m-d') : now()->toDateString())); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
        <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Entitas —</option>
            <?php $__currentLoopData = $entitasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($e->kd_entitas); ?>"
                    <?php echo e(old('kd_entitas', $penjualan->kd_entitas ?? '') === $e->kd_entitas ? 'selected' : ''); ?>>
                    <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Produk <span class="text-red-500">*</span></label>
    <select name="kd_produk" id="kd_produk" required class="w-full border rounded px-3 py-2">
        <option value="">— Pilih Produk —</option>
        <?php $__currentLoopData = $produkList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($p->kd_produk); ?>"
                data-harga="<?php echo e($p->harga); ?>"
                <?php echo e(old('kd_produk', $penjualan->kd_produk ?? '') === $p->kd_produk ? 'selected' : ''); ?>>
                <?php echo e($p->kd_produk); ?> — <?php echo e($p->nama_produk); ?> (Rp <?php echo e(number_format($p->harga, 0, ',', '.')); ?>)
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['kd_produk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Qty <span class="text-red-500">*</span></label>
        <input type="number" name="qty" id="qty" step="0.01" min="0.01" required
               value="<?php echo e(old('qty', $penjualan->qty ?? 1)); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['qty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Harga Satuan <span class="text-red-500">*</span></label>
        <input type="number" name="harga_satuan" id="harga_satuan" step="0.01" min="0" required
               value="<?php echo e(old('harga_satuan', $penjualan->harga_satuan ?? '')); ?>"
               class="w-full border rounded px-3 py-2">
        <?php $__errorArgs = ['harga_satuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Total (otomatis)</label>
        <input type="text" id="total_preview" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-semibold text-green-700">
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="2" maxlength="500"
              class="w-full border rounded px-3 py-2"><?php echo e(old('keterangan', $penjualan->keterangan ?? '')); ?></textarea>
</div>

<script>
(function () {
    const produk   = document.getElementById('kd_produk');
    const qty      = document.getElementById('qty');
    const harga    = document.getElementById('harga_satuan');
    const totalEl  = document.getElementById('total_preview');

    const fmt = (n) => new Intl.NumberFormat('id-ID').format(n);

    function updateTotal() {
        const q = parseFloat(qty.value) || 0;
        const h = parseFloat(harga.value) || 0;
        totalEl.value = 'Rp ' + fmt(q * h);
    }

    // Saat pilih produk, isi harga otomatis (hanya jika belum diedit manual saat create)
    produk.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const h = opt.dataset.harga;
        if (h !== undefined && h !== '') {
            harga.value = h;
        }
        updateTotal();
    });

    [qty, harga].forEach(el => el.addEventListener('input', updateTotal));
    updateTotal();
})();
</script><?php /**PATH /var/www/bindaud/resources/views/penjualan/_form.blade.php ENDPATH**/ ?>