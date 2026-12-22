<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_realisasi', function (Blueprint $table) {
            $table->id();
            $table->string('kd_entitas', 5);
            $table->string('kd_akun', 5);
            $table->date('tanggal');
            $table->decimal('nilai_target', 18, 2)->default(0);
            $table->decimal('nilai_realisasi', 18, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('kd_entitas')->references('kd_entitas')->on('entitas');
            $table->foreign('kd_akun')->references('kd_akun')->on('akun');

            $table->unique(['kd_entitas', 'kd_akun', 'tanggal'], 'uq_tr');
            $table->index(['tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_realisasi');
    }
};