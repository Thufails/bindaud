<?php
// database/migrations/xxxx_create_target_realisasi_akun_lain_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_realisasi_akun_lain', function (Blueprint $table) {
            $table->id();
            $table->string('kd_entitas', 10);
            $table->string('kd_akun_lain', 20);
            $table->date('tanggal');
            $table->decimal('nilai_target', 18, 2)->nullable();
            $table->decimal('nilai_realisasi', 18, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['kd_entitas', 'kd_akun_lain', 'tanggal'], 'uniq_tr_al');
            $table->foreign('kd_entitas')->references('kd_entitas')->on('entitas')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('kd_akun_lain')->references('kd_akun_lain')->on('akun_lain')->cascadeOnUpdate()->restrictOnDelete();
            $table->index(['kd_entitas', 'tanggal']);
            $table->index(['kd_akun_lain', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_realisasi_akun_lain');
    }
};