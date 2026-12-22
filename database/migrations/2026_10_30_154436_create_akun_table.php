<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun', function (Blueprint $table) {
            $table->string('kd_akun', 5)->primary();
            $table->string('nama_akun', 100);
            $table->string('induk', 5)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('urutan', 20);
            $table->enum('operasi', ['+', '-']);
            $table->string('group_akun', 50)->nullable();
            $table->enum('aktif', ['Y', 'N'])->nullable();
            $table->timestamps();

            $table->foreign('induk')
                  ->references('kd_akun')->on('akun')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');

            $table->index('induk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akun');
    }
};