<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_setting_grafik_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setting_grafik', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique()
                ->comment('Kode unik grafik, mis. timeseries_omzet');
            $table->string('judul', 150);
            $table->string('jenis_grafik', 50)
                ->comment('timeseries_target_realisasi | bar_perbandingan_entitas | ...');
            $table->string('group_akun', 50)->nullable()
                ->comment('Filter group akun (mis. OMZET)');
            $table->string('kd_akun', 20)->nullable()
                ->comment('Filter akun spesifik');
            $table->string('kd_entitas', 10)->nullable()
                ->comment('Filter entitas spesifik; null = ikut filter dashboard');
            $table->string('periode', 20)->default('harian')
                ->comment('harian | mingguan | bulanan | tahunan');
            $table->json('opsi')->nullable()
                ->comment('Opsi tambahan: limit, warna, sumbu Y, dll.');
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['aktif', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_grafik');
    }
};