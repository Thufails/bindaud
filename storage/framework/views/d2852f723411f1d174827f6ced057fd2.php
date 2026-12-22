<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Monitoring Target & Realisasi'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="<?php echo e(asset('js/chart.umd.min.js')); ?>"></script>

    <style>
        /* Transisi sidebar mobile */
        #sidebar { transition: transform .2s ease-in-out; }
        @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">


<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-white shadow-lg flex flex-col
              lg:translate-x-0">

    
    <div class="h-16 flex items-center px-5 border-b border-gray-200">
        <a href="<?php echo e(route('dashboard')); ?>" class="font-bold text-lg text-indigo-700 flex items-center gap-2">
            <span>📊</span>
            <span>Monitoring T&R</span>
        </a>
    </div>

    
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">

        
        <a href="<?php echo e(route('dashboard')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e(route('analisis.index')); ?>"
        class="flex items-center gap-3 px-3 py-2 rounded-lg
                <?php echo e(request()->routeIs('analisis.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">📊</span>
            <span>Analisis</span>
        </a>

        
        <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
            Transaksi
        </div>

        <a href="<?php echo e(route('target-realisasi.index')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('target-realisasi.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">📋</span>
            <span>Data Target & Realisasi</span>
        </a>

        <a href="<?php echo e(route('target.create')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('target.create') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">➕</span>
            <span>Input Target</span>
        </a>

        <a href="<?php echo e(route('realisasi.create')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('realisasi.create') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">✅</span>
            <span>Input Realisasi</span>
        </a>

        <a href="<?php echo e(route('realisasi.import.upload')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('realisasi.import.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">📥</span>
            <span>Import Realisasi</span>
        </a>

        
        <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
            Akun Lain
        </div>

        <a href="<?php echo e(route('target-realisasi-akun-lain.index')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('target-realisasi-akun-lain.index') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">📊</span>
            <span>Data T&R Akun Lain</span>
        </a>

        <a href="<?php echo e(route('target-akun-lain.create')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('target-akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">➕</span>
            <span>Input Target Akun Lain</span>
        </a>

        <a href="<?php echo e(route('realisasi-akun-lain.create')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('realisasi-akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">✅</span>
            <span>Input Realisasi Akun Lain</span>
        </a>

        <a href="<?php echo e(route('realisasi-akun-lain.import.upload')); ?>"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  <?php echo e(request()->routeIs('realisasi-akun-lain.import.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
            <span class="w-5 text-center">📥</span>
            <span>Import Realisasi Akun Lain</span>
        </a>

        
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->isAdmin()): ?>
                <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
                    Master Data
                </div>

                <a href="<?php echo e(route('entitas.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('entitas.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">🏢</span>
                    <span>Entitas</span>
                </a>

                <a href="<?php echo e(route('akun.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('akun.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">📒</span>
                    <span>Akun</span>
                </a>

                <a href="<?php echo e(route('akun-lain.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">📂</span>
                    <span>Akun Lainnya</span>
                </a>

                <a href="<?php echo e(route('produk.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('produk.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">📦</span>
                    <span>Produk</span>
                </a>

                <a href="<?php echo e(route('penjualan.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('penjualan.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">💰</span>
                    <span>Penjualan</span>
                </a>

                <a href="<?php echo e(route('issue.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('issue.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">🐞</span>
                    <span>Issue</span>
                </a>

                <a href="<?php echo e(route('tugas.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('tugas.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">📝</span>
                    <span>Tugas</span>
                </a>

                <a href="<?php echo e(route('komplain.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('komplain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">⚠️</span>
                    <span>Komplain</span>
                </a>

                
                <a href="<?php echo e(route('konversi-tanggal.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('konversi-tanggal.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">🗓️</span>
                    <span>Konversi Tanggal</span>
                </a>

                
                <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
                    Pengaturan
                </div>

                <a href="<?php echo e(route('setting-grafik.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('setting-grafik.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">📈</span>
                    <span>Setting Grafik</span>
                </a>

                <a href="<?php echo e(route('users.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          <?php echo e(request()->routeIs('users.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                    <span class="w-5 text-center">👥</span>
                    <span>Users</span>
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </nav>

    
    <?php if(auth()->guard()->check()): ?>
        <div class="border-t border-gray-200 p-3">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800 truncate"><?php echo e(auth()->user()->name); ?></div>
                    <div class="text-xs text-gray-500 truncate"><?php echo e(auth()->user()->level); ?></div>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="w-full text-left px-3 py-1.5 rounded text-sm text-red-600 hover:bg-red-50">
                    🚪 Logout
                </button>
            </form>
        </div>
    <?php endif; ?>
</aside>


<div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>


<div class="lg:pl-64 min-h-screen flex flex-col">

    
    <header class="h-14 bg-white shadow-sm flex items-center px-4 lg:hidden sticky top-0 z-20">
        <button onclick="toggleSidebar()" class="text-gray-700 text-2xl">☰</button>
        <span class="ml-3 font-semibold text-gray-800">Monitoring T&R</span>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 pb-12 pt-4">
        
        <?php if(session('success')): ?>
            <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-800 px-4 py-3">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-4 rounded bg-red-100 border border-red-400 text-red-800 px-4 py-3">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        
        <?php if(session('import_errors') && count(session('import_errors'))): ?>
            <div class="mb-4 rounded bg-yellow-50 border border-yellow-400 text-yellow-800 px-4 py-3 text-sm">
                <strong>Baris yang dilewati:</strong>
                <ul class="list-disc pl-5 mt-1">
                    <?php $__currentLoopData = array_slice(session('import_errors'), 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if(count(session('import_errors')) > 10): ?>
                        <li>... dan <?php echo e(count(session('import_errors')) - 10); ?> lainnya</li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-4 rounded bg-red-100 border border-red-400 text-red-800 px-4 py-3">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>


<?php echo $__env->yieldPushContent('scripts'); ?>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html><?php /**PATH /var/www/bindaud/resources/views/layouts/app.blade.php ENDPATH**/ ?>