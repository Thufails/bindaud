


<?php $__env->startSection('title', 'Edit Setting Grafik'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">

    
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold">Edit Setting Grafik</h1>
            <p class="text-sm text-gray-500">
                Kode: <span class="font-mono"><?php echo e($setting->kode); ?></span>
            </p>
        </div>
        <a href="<?php echo e(route('setting-grafik.index')); ?>"
           class="px-4 py-2 rounded border hover:bg-gray-50 text-sm">
            ← Kembali
        </a>
    </div>

    <form action="<?php echo e(route('setting-grafik.update', $setting)); ?>" method="POST" id="formGrafik">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            
            <div class="lg:col-span-2 bg-white p-6 rounded shadow space-y-4">

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Kode <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode" id="kode"
                               value="<?php echo e(old('kode', $setting->kode)); ?>" required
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
                               value="<?php echo e(old('judul', $setting->judul)); ?>" required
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
                                    <?php echo e(old('jenis_grafik', $setting->jenis_grafik) === $key ? 'selected' : ''); ?>>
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
                                    <?php echo e(old('periode', $setting->periode) === $key ? 'selected' : ''); ?>>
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
                                    <?php echo e(old('mode_perbandingan', $setting->mode_perbandingan ?? 'single') === $key ? 'selected' : ''); ?>>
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
                                        <?php echo e(old('group_akun', $setting->group_akun) === $g ? 'selected' : ''); ?>>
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
                                        <?php echo e(old('kd_akun', $setting->kd_akun) === $a->kd_akun ? 'selected' : ''); ?>>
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
                                        <?php echo e(old('kd_entitas', $setting->kd_entitas) === $e->kd_entitas ? 'selected' : ''); ?>>
                                        <?php echo e($e->kd_entitas); ?> — <?php echo e($e->nama_entitas); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <p id="hintEntitas" class="text-xs text-gray-500 mt-1">
                                Untuk pie antar entitas: biarkan kosong agar semua entitas jadi slice.
                                Untuk mode hierarki: pilih entitas induk.
                            </p>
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
                                   value="<?php echo e(old('top_n', $setting->top_n ?? '')); ?>"
                                   placeholder="cth: 5 — kosongkan untuk semua"
                                   class="w-full border rounded px-3 py-2 <?php $__errorArgs = ['top_n'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <p class="text-xs text-gray-500 mt-1">
                                Batasi jumlah slice/entitas yang ditampilkan.
                            </p>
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

                
                <?php
                    // Normalisasi: bisa array atau JSON string (jika disimpan sbg JSON di DB)
                    $akunTersimpan = $setting->akun_dipilih ?? [];
                    if (is_string($akunTersimpan)) {
                        $decoded = json_decode($akunTersimpan, true);
                        $akunTersimpan = is_array($decoded) ? $decoded : [];
                    }
                    $oldAkunDipilih = old('akun_dipilih', $akunTersimpan);
                ?>
                <div id="akunDipilihWrapper"
                     class="border-t pt-4 <?php echo e(old('mode_perbandingan', $setting->mode_perbandingan ?? 'single') === 'perbandingan_akun' ? '' : 'hidden'); ?>">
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
                            $oldOpsi = old('opsi', $setting->opsi ?? []);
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
                               value="<?php echo e(old('urutan', $setting->urutan)); ?>" required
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
                                   <?php echo e(old('aktif', $setting->aktif) ? 'checked' : ''); ?>

                                   class="rounded">
                            <span class="text-sm font-medium">Aktifkan grafik ini</span>
                        </label>
                    </div>
                </div>

                
                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                        Simpan Perubahan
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

                
                <div class="flex flex-wrap items-end gap-2 mb-3">
                    <div class="flex-1 min-w-[120px]">
                        <label class="block text-[10px] font-medium text-gray-600 mb-0.5">Tgl Awal</label>
                        <input type="date" id="previewTglAwal"
                               class="w-full border rounded px-2 py-1 text-xs">
                    </div>
                    <div class="flex-1 min-w-[120px]">
                        <label class="block text-[10px] font-medium text-gray-600 mb-0.5">Tgl Akhir</label>
                        <input type="date" id="previewTglAkhir"
                               class="w-full border rounded px-2 py-1 text-xs">
                    </div>
                    <div class="flex gap-1">
                        <button type="button" id="btnTerapkanTanggal"
                                class="px-2 py-1 rounded bg-indigo-600 text-white text-xs hover:bg-indigo-700">
                            Terapkan
                        </button>
                        <button type="button" id="btnResetTanggal"
                                class="px-2 py-1 rounded border text-xs hover:bg-gray-100"
                                title="Reset ke bulan ini">
                            ↺
                        </button>
                    </div>
                </div>

                <div class="relative" style="height: 300px;">
                    <canvas id="chartPreview"></canvas>
                </div>

                <p id="previewStatus" class="text-xs text-gray-500 mt-2">Belum dimuat.</p>

                
                <div class="mt-3 pt-3 border-t text-xs text-gray-600 space-y-1">
                    <div>
                        <span class="font-medium">Jenis:</span>
                        <span id="infoJenis"><?php echo e($setting->jenis_grafik); ?></span>
                    </div>
                    <div>
                        <span class="font-medium">Periode:</span>
                        <span id="infoPeriode"><?php echo e($setting->periode); ?></span>
                    </div>
                    <div>
                        <span class="font-medium">Mode:</span>
                        <span id="infoMode"><?php echo e($setting->mode_perbandingan ?? 'single'); ?></span>
                    </div>
                    <div>
                        <span class="font-medium">Filter:</span>
                        <span>
                            <?php if($setting->kd_akun): ?>
                                Akun <?php echo e($setting->kd_akun); ?>

                            <?php elseif($setting->group_akun): ?>
                                Group <?php echo e($setting->group_akun); ?>

                            <?php else: ?>
                                Semua Akun
                            <?php endif; ?>
                            <?php if($setting->kd_entitas): ?>
                                • Entitas <?php echo e($setting->kd_entitas); ?>

                            <?php else: ?>
                                • Semua Entitas
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    // ------------------------------------------------------------
    // Referensi elemen
    // ------------------------------------------------------------
    const previewUrl      = "<?php echo e(route('setting-grafik.api-data', $setting)); ?>";
    const elJenis         = document.getElementById('jenis_grafik');
    const elPeriode       = document.getElementById('periode');
    const elMode          = document.getElementById('mode_perbandingan');
    const elWrapperAkun   = document.getElementById('akunDipilihWrapper');
    const elPreview       = document.getElementById('chartPreview');
    const elStatus        = document.getElementById('previewStatus');
    const elInfoJenis     = document.getElementById('infoJenis');
    const elInfoPeriode   = document.getElementById('infoPeriode');
    const elInfoMode      = document.getElementById('infoMode');
    const btnPreview      = document.getElementById('btnPreview');

    // 🔽 Filter tanggal
    const elTglAwal       = document.getElementById('previewTglAwal');
    const elTglAkhir      = document.getElementById('previewTglAkhir');
    const btnTerapkan     = document.getElementById('btnTerapkanTanggal');
    const btnReset        = document.getElementById('btnResetTanggal');

    let chartInstance = null;

    // ------------------------------------------------------------
    // Toggle multi-select Akun (sama seperti create)
    // ------------------------------------------------------------
    function toggleAkunDipilih() {
        if (elMode.value === 'perbandingan_akun') {
            elWrapperAkun.classList.remove('hidden');
        } else {
            elWrapperAkun.classList.add('hidden');
        }
    }
    elMode.addEventListener('change', () => {
        toggleAkunDipilih();
        muatPreview();
    });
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

    // ------------------------------------------------------------
    // Helper tanggal & chart
    // ------------------------------------------------------------
    const fmtISO = (d) => d.toISOString().slice(0, 10);

    function setDefaultTanggal() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        elTglAwal.value  = fmtISO(firstDay);
        elTglAkhir.value = fmtISO(today);
    }

    // WAJIB: destroy sebelum render ulang
    function destroyChart() {
        if (chartInstance) {
            try { chartInstance.destroy(); } catch (e) { /* ignore */ }
            chartInstance = null;
        }
    }

    function mapChartType(jenis) {
        switch (jenis) {
            case 'line':
            case 'area':     return 'line';
            case 'bar':      return 'bar';
            case 'pie':      return 'pie';
            case 'doughnut': return 'doughnut';
            default:         return 'line';
        }
    }

    const PIE_COLORS = [
        '#2563eb', '#16a34a', '#f59e0b', '#ef4444',
        '#8b5cf6', '#06b6d4', '#ec4899', '#84cc16',
    ];

    // ------------------------------------------------------------
    // Muat preview (dengan tanggal & parameter form)
    // ------------------------------------------------------------
    async function muatPreview() {
        destroyChart();
        elStatus.textContent = 'Memuat...';

        if (!elTglAwal.value)  setDefaultTanggal();
        if (!elTglAkhir.value) elTglAkhir.value = fmtISO(new Date());

        if (elTglAwal.value > elTglAkhir.value) {
            elStatus.textContent = '⚠️ Tanggal awal harus ≤ tanggal akhir.';
            renderEmpty();
            return;
        }

        const url = new URL(previewUrl, window.location.origin);
        url.searchParams.set('tanggal_awal',  elTglAwal.value);
        url.searchParams.set('tanggal_akhir', elTglAkhir.value);

        // Kirim konfigurasi form agar preview sesuai sebelum disimpan
        if (elMode)    url.searchParams.set('mode',    elMode.value);
        if (elPeriode) url.searchParams.set('periode', elPeriode.value);

        try {
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                let msg = 'HTTP ' + res.status;
                try {
                    const errJson = await res.json();
                    if (errJson && (errJson.message || errJson.error)) {
                        msg = errJson.message || errJson.error;
                    }
                } catch (_) { /* ignore */ }
                throw new Error(msg);
            }

            const data = await res.json();
            renderChart(data);

            if (data.setting) {
                elInfoJenis.textContent   = data.setting.jenis_grafik || '-';
                elInfoPeriode.textContent = data.setting.periode || '-';
                if (elInfoMode) elInfoMode.textContent = data.setting.mode_perbandingan || '-';
            }

            const jml = (data.labels ? data.labels.length : 0);
            elStatus.textContent =
                'Periode ' + elTglAwal.value + ' → ' + elTglAkhir.value +
                ' • ' + jml + ' titik • ' +
                new Date().toLocaleTimeString('id-ID');
        } catch (err) {
            elStatus.textContent = '⚠️ Gagal: ' + err.message;
            renderEmpty();
        }
    }

    // ------------------------------------------------------------
    // Render chart
    // ------------------------------------------------------------
    function renderChart(data) {
        const ctx   = elPreview.getContext('2d');
        const jenis = data.setting?.jenis_grafik || elJenis.value || 'line';
        const type  = mapChartType(jenis);
        const isPie = (type === 'pie' || type === 'doughnut');

        const labels   = data.labels || [];
        const datasets = data.datasets || [];

        let chartDatasets;

        if (isPie) {
            const dsReal = datasets[1] || datasets[0] || { label: 'Realisasi', data: [] };
            chartDatasets = [{
                label: dsReal.label,
                data: dsReal.data,
                backgroundColor: labels.map((_, i) => PIE_COLORS[i % PIE_COLORS.length]),
                borderColor: '#ffffff',
                borderWidth: 2,
            }];
        } else {
            chartDatasets = datasets.map((ds, i) => {
                const isTarget = (i === 0);
                const color    = isTarget ? '#2563eb' : '#16a34a';
                const bgColor  = isTarget
                    ? 'rgba(37,99,235,0.15)'
                    : 'rgba(22,163,74,0.15)';
                return {
                    label: ds.label,
                    data: ds.data,
                    borderColor: color,
                    backgroundColor: (type === 'line') ? bgColor : color,
                    tension: 0.3,
                    fill: (type === 'line'),
                    pointRadius: 3,
                    pointHoverRadius: 5,
                };
            });
        }

        chartInstance = new Chart(ctx, {
            type,
            data: { labels, datasets: chartDatasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, font: { size: 11 } },
                    },
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const val = c.parsed.y !== undefined ? c.parsed.y : c.parsed;
                                return c.dataset.label + ': Rp ' +
                                    Number(val || 0).toLocaleString('id-ID');
                            },
                        },
                    },
                },
                scales: isPie ? {} : {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID'),
                            font: { size: 10 },
                        },
                    },
                    x: { ticks: { font: { size: 10 } } },
                },
            },
        });
    }

    function renderEmpty() {
        destroyChart();
        const ctx = elPreview.getContext('2d');
        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Tidak ada data',
                    data: [],
                    borderColor: '#d1d5db',
                    backgroundColor: 'rgba(209,213,219,0.2)',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true }, x: { display: false } },
            },
        });
    }

    // ------------------------------------------------------------
    // Event handler
    // ------------------------------------------------------------
    btnPreview.addEventListener('click', muatPreview);
    elJenis.addEventListener('change', muatPreview);
    elPeriode.addEventListener('change', muatPreview);
    if (elMode) elMode.addEventListener('change', muatPreview);

    btnTerapkan.addEventListener('click', muatPreview);
    btnReset.addEventListener('click', () => { setDefaultTanggal(); muatPreview(); });

    // Init
    setDefaultTanggal();
    muatPreview();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/setting/grafik/edit.blade.php ENDPATH**/ ?>