


<?php $__env->startSection('title', 'Tambah Setting Grafik'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">

    
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold">Tambah Setting Grafik</h1>
            <p class="text-sm text-gray-500">Konfigurasi grafik dinamis dashboard</p>
        </div>
        <a href="<?php echo e(route('setting-grafik.index')); ?>"
           class="px-4 py-2 rounded border hover:bg-gray-50 text-sm">
            &larr; Kembali
        </a>
    </div>

    <form action="<?php echo e(route('setting-grafik.store')); ?>" method="POST" id="formGrafik">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            
            <div class="lg:col-span-2 bg-white p-6 rounded shadow space-y-4">

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Kode <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode" id="kode"
                               value="<?php echo e(old('kode')); ?>" required
                               class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">
                            Judul <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="judul" id="judul"
                               value="<?php echo e(old('judul')); ?>" required
                               class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Jenis Grafik <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_grafik" id="jenis_grafik" required
                                class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['jenis_grafik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = $jenisList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>"
                                    <?php echo e(old('jenis_grafik') === $key ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['jenis_grafik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Periode Agregasi <span class="text-red-500">*</span>
                        </label>
                        <select name="periode" id="periode" required
                                class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['periode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = $periodeList ?? [
                                'harian'   => 'Harian',
                                'mingguan' => 'Mingguan',
                                'bulanan'  => 'Bulanan',
                                'tahunan'  => 'Tahunan',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>"
                                    <?php echo e(old('periode') === $key ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['periode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Mode Perbandingan</label>
                        <select name="mode_perbandingan" id="mode_perbandingan"
                                class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['mode_perbandingan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = $modeList ?? [
                                'single'               => 'Single (1 entitas, time series)',
                                'antar_entitas'        => 'Antar Entitas (bar perbandingan)',
                                'pie_antar_entitas'    => 'Pie Antar Entitas (proporsi antar cabang)',
                                'pie_antar_akun'       => 'Pie Antar Akun (proporsi antar jenis biaya)',
                                'pie_target_realisasi' => 'Pie Target vs Realisasi (2 slice)',
                                'hierarki_anak'        => 'Hierarki Anak dari Induk',
                                'perbandingan_akun'    => 'Perbandingan Akun (pilih akun dinamis)',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>"
                                    <?php echo e(old('mode_perbandingan', 'single') === $key ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['mode_perbandingan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div class="border-t pt-4">
                    <h3 class="font-semibold text-gray-700 mb-3 text-sm">Filter Data</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Group Akun</label>
                            <select name="group_akun" id="group_akun"
                                    class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['group_akun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">— Semua Group —</option>
                                <?php $__currentLoopData = $groupList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($g); ?>"
                                        <?php echo e(old('group_akun') === $g ? 'selected' : ''); ?>>
                                        <?php echo e($g); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['group_akun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Akun Spesifik</label>
                            <select name="kd_akun" id="kd_akun"
                                    class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['kd_akun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">— Semua Akun —</option>
                                <?php $__currentLoopData = $akunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($a->kd_akun); ?>"
                                        <?php echo e(old('kd_akun') === $a->kd_akun ? 'selected' : ''); ?>>
                                        <?php echo e($a->kd_akun); ?> — <?php echo e($a->nama_akun); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Jika Akun diisi, Group diabaikan.</p>
                            <?php $__errorArgs = ['kd_akun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Entitas <span class="text-xs text-gray-500">(opsional)</span>
                            </label>
                            <select name="kd_entitas" id="kd_entitas"
                                    class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['kd_entitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">— Semua Entitas —</option>
                                <?php $__currentLoopData = $entitasList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Top N (opsional)</label>
                            <input type="number" name="top_n" id="top_n" min="1"
                                   value="<?php echo e(old('top_n')); ?>"
                                   placeholder="cth: 5 — kosongkan untuk semua"
                                   class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['top_n'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['top_n'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                
                <div id="akunDipilihWrapper"
                     class="border-t pt-4 <?php echo e(old('mode_perbandingan', 'single') === 'perbandingan_akun' ? '' : 'hidden'); ?>">
                    <h3 class="font-semibold text-gray-700 mb-3 text-sm">
                        Akun yang Diperbandingkan
                        <span class="text-xs font-normal text-gray-500">(centang beberapa akun)</span>
                    </h3>

                    <div class="flex flex-wrap gap-2 mb-2">
                        <button type="button" id="btnPilihSemua"
                                class="text-xs px-2 py-1 rounded border hover:bg-gray-100">
                            ✅ Pilih Semua
                        </button>
                        <button type="button" id="btnHapusSemua"
                                class="text-xs px-2 py-1 rounded border hover:bg-gray-100">
                            ❌ Hapus Semua
                        </button>
                        <input type="text" id="searchAkun" placeholder="Cari akun..."
                               class="border rounded px-2 py-1 text-xs flex-1 min-w-[150px]">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 max-h-64 overflow-y-auto border rounded p-3 bg-gray-50">
                        <?php
                            $oldAkunDipilih = old('akun_dipilih', []);
                        ?>
                        <?php $__currentLoopData = $akunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2 text-sm hover:bg-white p-1 rounded cursor-pointer">
                                <input type="checkbox" name="akun_dipilih[]" value="<?php echo e($a->kd_akun); ?>"
                                       <?php echo e(in_array($a->kd_akun, (array) $oldAkunDipilih) ? 'checked' : ''); ?>

                                       class="rounded">
                                <span class="font-mono text-xs text-gray-500"><?php echo e($a->kd_akun); ?></span>
                                <span><?php echo e($a->nama_akun); ?></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php $__errorArgs = ['akun_dipilih'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <p class="text-xs text-gray-500 mt-1">
                        Kosongkan jika ingin memakai filter Group Akun / Akun Spesifik di atas.
                    </p>
                </div>

                
                <div class="border-t pt-4">
                    <h3 class="font-semibold text-gray-700 mb-3 text-sm">Opsi Tampilan</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                        <?php
                            $opsiList = [
                                'show_legend' => 'Legend',
                                'show_grid'   => 'Grid',
                                'show_data'   => 'Label Data',
                                'stacked'     => 'Stacked',
                            ];
                            $oldOpsi = old('opsi', []);
                        ?>
                        <?php $__currentLoopData = $opsiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="opsi[]" value="<?php echo e($key); ?>"
                                       <?php echo e(in_array($key, (array) $oldOpsi) ? 'checked' : ''); ?>

                                       class="rounded">
                                <?php echo e($label); ?>

                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Urutan <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="urutan" id="urutan" min="0"
                               value="<?php echo e(old('urutan', 0)); ?>" required
                               class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['urutan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['urutan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="aktif" id="aktif" value="1"
                                   <?php echo e(old('aktif', true) ? 'checked' : ''); ?>

                                   class="rounded">
                            <span class="text-sm font-medium">Aktifkan grafik ini</span>
                        </label>
                    </div>
                </div>

                
                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                        Simpan
                    </button>
                    <a href="<?php echo e(route('setting-grafik.index')); ?>"
                       class="px-6 py-2 rounded border hover:bg-gray-50">
                        Batal
                    </a>
                </div>
            </div>

            
            <div class="bg-white p-4 rounded shadow">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-semibold text-sm text-gray-700">Preview Chart</h3>
                    <button type="button" id="btnPreview"
                            class="text-xs px-3 py-1 rounded border hover:bg-gray-50">
                        🔄 Refresh
                    </button>
                </div>
                <div class="relative" style="height: 320px;">
                    <canvas id="chartPreview"></canvas>
                </div>
                <p id="previewStatus" class="text-xs text-gray-500 mt-2">Belum dimuat.</p>
                <p class="text-[10px] text-gray-400 mt-1">
                    Simpan dulu untuk preview data asli.
                </p>
            </div>
        </div>
    </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const elMode      = document.getElementById('mode_perbandingan');
    const elWrapper   = document.getElementById('akunDipilihWrapper');
    const elJenis     = document.getElementById('jenis_grafik');
    const elPreview   = document.getElementById('chartPreview');
    const elStatus    = document.getElementById('previewStatus');
    const btnPreview  = document.getElementById('btnPreview');

    let chartInstance = null;

    // Toggle multi-select
    function toggleAkunDipilih() {
        if (elMode.value === 'perbandingan_akun') {
            elWrapper.classList.remove('hidden');
        } else {
            elWrapper.classList.add('hidden');
        }
    }
    elMode.addEventListener('change', toggleAkunDipilih);
    toggleAkunDipilih();

    // Pilih semua / hapus semua / cari
    document.getElementById('btnPilihSemua')?.addEventListener('click', () => {
        document.querySelectorAll('input[name="akun_dipilih[]"]').forEach(cb => cb.checked = true);
    });
    document.getElementById('btnHapusSemua')?.addEventListener('click', () => {
        document.querySelectorAll('input[name="akun_dipilih[]"]').forEach(cb => cb.checked = false);
    });
    document.getElementById('searchAkun')?.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('#akunDipilihWrapper label').forEach(lbl => {
            const text = lbl.textContent.toLowerCase();
            lbl.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Preview placeholder (data asli muncul setelah simpan)
    function destroyChart() {
        if (chartInstance) {
            try { chartInstance.destroy(); } catch (e) {}
            chartInstance = null;
        }
    }

    function mapType(jenis) {
        return ['line','bar','pie','doughnut'].includes(jenis)
            ? (jenis === 'area' ? 'line' : jenis)
            : 'line';
    }

    function renderPlaceholder() {
        destroyChart();
        elStatus.textContent = 'Preview placeholder — simpan dulu untuk data asli.';
        const type = mapType(elJenis.value);
        const isPie = (type === 'pie' || type === 'doughnut');
        const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        const datasets = isPie
            ? [{
                label: 'Realisasi',
                data: [30, 25, 20, 15, 10],
                backgroundColor: ['#2563eb','#16a34a','#f59e0b','#ef4444','#8b5cf6'],
            }]
            : [
                { label: 'Target',    data: [100,200,150,300,250,400], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.15)', tension: 0.3, fill: type === 'line' },
                { label: 'Realisasi', data: [90,180,160,280,260,380],  borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.15)',  tension: 0.3, fill: type === 'line' },
            ];

        chartInstance = new Chart(elPreview.getContext('2d'), {
            type,
            data: { labels: isPie ? ['A','B','C','D','E'] : labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } } },
                scales: isPie ? {} : { y: { beginAtZero: true } },
            },
        });
    }

    btnPreview.addEventListener('click', renderPlaceholder);
    elJenis.addEventListener('change', renderPlaceholder);

    renderPlaceholder();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/setting/grafik/create.blade.php ENDPATH**/ ?>