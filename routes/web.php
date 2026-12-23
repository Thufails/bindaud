<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TargetRealisasiController;
use App\Http\Controllers\EntitasController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AkunLainController;
use App\Http\Controllers\TargetRealisasiAkunLainController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\KomplainController;
use App\Http\Controllers\DashboardAnalisisController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\SettingGrafikController;
use App\Http\Controllers\RealisasiImportController;
use App\Http\Controllers\RealisasiAkunLainImportController;
use App\Http\Controllers\KonversiController;
use App\Http\Controllers\KonversiTanggalController;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\AiAnalisisController;
use App\Http\Controllers\GrafikAnalisisController;
use App\Http\Controllers\LaporanController;

/* ---------- Auth (guest) ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

/* ---------- Root redirect ---------- */
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/* ---------- Area terproteksi ---------- */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ============================================================
    // GRAFIK — halaman lihat grafik (semua user login)
    // ============================================================
    Route::get('/grafik', [GrafikController::class, 'index'])->name('grafik.index');

    /* ============================================================
       TARGET & REALISASI (akun)
       ============================================================ */
    Route::get('/target/create', [TargetRealisasiController::class, 'createTarget'])->name('target.create');
    Route::post('/target', [TargetRealisasiController::class, 'storeTarget'])->name('target.store');
    Route::get('/realisasi/create', [TargetRealisasiController::class, 'createRealisasi'])->name('realisasi.create');
    Route::post('/realisasi', [TargetRealisasiController::class, 'storeRealisasi'])->name('realisasi.store');
    Route::get('/target-realisasi', [TargetRealisasiController::class, 'index'])->name('target-realisasi.index');
    Route::get('/target-realisasi/{targetRealisasi}/edit', [TargetRealisasiController::class, 'edit'])->name('target-realisasi.edit');
    Route::put('/target-realisasi/{targetRealisasi}', [TargetRealisasiController::class, 'update'])->name('target-realisasi.update');
    Route::delete('/target-realisasi/{targetRealisasi}', [TargetRealisasiController::class, 'destroy'])->name('target-realisasi.destroy');

    // API JSON
    Route::get('/api/akun-inputable', [TargetRealisasiController::class, 'akunInputable'])->name('api.akun-inputable');
    Route::get('/api/target-realisasi-range', [TargetRealisasiController::class, 'targetRealisasiRange'])->name('api.target-realisasi-range');

    /* ============================================================
       TARGET & REALISASI AKUN LAIN
       ============================================================ */
    Route::get('/target-akun-lain/create',  [TargetRealisasiAkunLainController::class, 'createTarget'])->name('target-akun-lain.create');
    Route::post('/target-akun-lain',        [TargetRealisasiAkunLainController::class, 'storeTarget'])->name('target-akun-lain.store');
    Route::get('/realisasi-akun-lain/create', [TargetRealisasiAkunLainController::class, 'createRealisasi'])->name('realisasi-akun-lain.create');
    Route::post('/realisasi-akun-lain',     [TargetRealisasiAkunLainController::class, 'storeRealisasi'])->name('realisasi-akun-lain.store');

    Route::get('/target-realisasi-akun-lain', [TargetRealisasiAkunLainController::class, 'index'])->name('target-realisasi-akun-lain.index');
    Route::get('/target-realisasi-akun-lain/{targetRealisasiAkunLain}/edit', [TargetRealisasiAkunLainController::class, 'edit'])->name('target-realisasi-akun-lain.edit');
    Route::put('/target-realisasi-akun-lain/{targetRealisasiAkunLain}', [TargetRealisasiAkunLainController::class, 'update'])->name('target-realisasi-akun-lain.update');
    Route::delete('/target-realisasi-akun-lain/{targetRealisasiAkunLain}', [TargetRealisasiAkunLainController::class, 'destroy'])->name('target-realisasi-akun-lain.destroy');

    Route::get('/api/target-realisasi-akun-lain-range', [TargetRealisasiAkunLainController::class, 'targetRealisasiAkunLainRange'])
        ->name('api.target-realisasi-akun-lain-range');

    /* ============================================================
       KONVERSI AJAX — untuk autofill form target/realisasi
       Semua user login boleh akses (bukan hanya admin)
       ============================================================ */
    Route::prefix('konversi')->name('konversi.')->group(function () {
        Route::get('/',          [KonversiController::class, 'form'])->name('form');
        Route::post('/proses',   [KonversiController::class, 'proses'])->name('proses');
        Route::get('/ajax',      [KonversiController::class, 'ajax'])->name('ajax');
    });

    /* ============================================================
       MASTER DATA — hanya admin
       ============================================================ */
    Route::middleware(['level:super admin,admin'])->group(function () {

        // Entitas — definisikan manual agar parameter {entitas} (bukan {entita})
        Route::get('entitas', [EntitasController::class, 'index'])->name('entitas.index');
        Route::get('entitas/create', [EntitasController::class, 'create'])->name('entitas.create');
        Route::post('entitas', [EntitasController::class, 'store'])->name('entitas.store');
        Route::get('entitas/{entitas}/edit', [EntitasController::class, 'edit'])->name('entitas.edit');
        Route::put('entitas/{entitas}', [EntitasController::class, 'update'])->name('entitas.update');
        Route::delete('entitas/{entitas}', [EntitasController::class, 'destroy'])->name('entitas.destroy');

        // Akun & Users — resource biasa (parameter sudah benar)
        Route::resource('akun', AkunController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('produk', ProdukController::class)->except(['show'])
            ->parameters(['produk' => 'produk']);
        Route::resource('penjualan', PenjualanController::class)->except(['show'])
            ->parameters(['penjualan' => 'penjualan']);
        Route::resource('akun-lain', AkunLainController::class)->except(['show'])
            ->parameters(['akun-lain' => 'akunLain']);

        // Issue
        Route::resource('issue', IssueController::class)
            ->except(['show'])
            ->parameters(['issue' => 'issue']);

        Route::resource('tugas', TugasController::class)
            ->except(['show'])
            ->parameters(['tugas' => 'tugas']);

        Route::resource('komplain', KomplainController::class)
            ->except(['show'])
            ->parameters(['komplain' => 'komplain']);

        Route::get('/dashboard/analisis', [DashboardAnalisisController::class, 'index'])
            ->name('dashboard.analisis');

        /* ============================================================
           SETTING GRAFIK — CRUD konfigurasi grafik
           ============================================================ */
        Route::prefix('setting-grafik')->name('setting-grafik.')->group(function () {
            Route::get('/',                     [SettingGrafikController::class, 'index'])->name('index');
            Route::get('/create',               [SettingGrafikController::class, 'create'])->name('create');
            Route::post('/',                    [SettingGrafikController::class, 'store'])->name('store');
            Route::get('/{settingGrafik}/edit', [SettingGrafikController::class, 'edit'])->name('edit');
            Route::put('/{settingGrafik}',      [SettingGrafikController::class, 'update'])->name('update');
            Route::delete('/{settingGrafik}',   [SettingGrafikController::class, 'destroy'])->name('destroy');
            Route::post('/{settingGrafik}/toggle-aktif', [SettingGrafikController::class, 'toggleAktif'])
                ->name('toggle-aktif');

            // API data untuk chart dinamis (per setting)
            Route::get('/{settingGrafik}/data', [SettingGrafikController::class, 'apiData'])
                ->name('api-data');
        });

        /* ============================================================
           IMPORT REALISASI DARI EXCEL
           ============================================================ */
        Route::prefix('realisasi/import')->name('realisasi.import.')->group(function () {
            Route::get('/',                 [RealisasiImportController::class, 'showUpload'])->name('upload');
            Route::post('/preview',         [RealisasiImportController::class, 'preview'])->name('preview');
            Route::post('/{token}/confirm', [RealisasiImportController::class, 'confirm'])->name('confirm');
            Route::get('/template',         [RealisasiImportController::class, 'downloadTemplate'])->name('template');
            Route::get('/{token}/errors',   [RealisasiImportController::class, 'downloadErrors'])->name('errors');
        });

        /* ============================================================
           IMPORT REALISASI AKUN LAIN DARI EXCEL
           ============================================================ */
        Route::prefix('realisasi-akun-lain/import')->name('realisasi-akun-lain.import.')->group(function () {
            Route::get('/',                 [RealisasiAkunLainImportController::class, 'showUpload'])->name('upload');
            Route::post('/preview',         [RealisasiAkunLainImportController::class, 'preview'])->name('preview');
            Route::post('/{token}/confirm', [RealisasiAkunLainImportController::class, 'confirm'])->name('confirm');
            Route::get('/template',         [RealisasiAkunLainImportController::class, 'downloadTemplate'])->name('template');
            Route::get('/{token}/errors',   [RealisasiAkunLainImportController::class, 'downloadErrors'])->name('errors');
        });

        /* ============================================================
           KONVERSI TANGGAL HIJRIAH — CRUD (admin data)
           ============================================================ */
        Route::prefix('konversi-tanggal')
        ->name('konversi-tanggal.')
        ->group(function () {
            Route::get('/',         [KonversiTanggalController::class, 'index'])->name('index');

            // Form input satu bulan hijriah (rentang masehi)
            Route::get('/create',   [KonversiTanggalController::class, 'createBulan'])->name('create');
            Route::post('/',        [KonversiTanggalController::class, 'storeBulan'])->name('store');

            // 🔽 Hapus massal — HARUS di atas /{id}/edit
            Route::post('/bulk-destroy', [KonversiTanggalController::class, 'bulkDestroy'])
                ->name('bulk-destroy');

            // Edit / update / hapus per baris
            Route::get('/{id}/edit', [KonversiTanggalController::class, 'edit'])->name('edit');
            Route::put('/{id}',      [KonversiTanggalController::class, 'update'])->name('update');
            Route::delete('/{id}',   [KonversiTanggalController::class, 'destroy'])->name('destroy');  
        });
        Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis.index');
        Route::get('/analisis/export/excel', [AnalisisController::class, 'exportExcel'])->name('analisis.export.excel');
        Route::get('/analisis/export/pdf',   [AnalisisController::class, 'exportPdf'])->name('analisis.export.pdf');

        Route::post('/ai/analisis', [AiAnalisisController::class, 'analisis'])->name('ai.analisis');
    });

    Route::prefix('grafik-analisis')->name('grafik-analisis.')->group(function () {
        Route::get('/{settingGrafik}',       [GrafikAnalisisController::class, 'show'])->name('show');
        Route::post('/{settingGrafik}/save', [GrafikAnalisisController::class, 'save'])->name('save');
        Route::post('/{settingGrafik}/ai',   [GrafikAnalisisController::class, 'generateAi'])->name('ai');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/',              [LaporanController::class, 'index'])->name('index');
        Route::post('/',             [LaporanController::class, 'store'])->name('store');
        Route::get('/daftar',        [LaporanController::class, 'daftar'])->name('daftar');
        Route::get('/{laporan}',     [LaporanController::class, 'show'])->name('show');
        Route::get('/{laporan}/pdf', [LaporanController::class, 'exportPdf'])->name('pdf');
        Route::post('/{laporan}/pdf',[LaporanController::class, 'exportPdfPost'])->name('pdf.post');  // ← TAMBAH
        Route::delete('/{laporan}',  [LaporanController::class, 'destroy'])->name('destroy');
    });
});