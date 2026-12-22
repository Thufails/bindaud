<?php
// database/migrations/xxxx_create_akun_lain_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun_lain', function (Blueprint $table) {
            $table->string('kd_akun_lain', 20)->primary();
            $table->string('nama_akun_lain', 150);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akun_lain');
    }
};