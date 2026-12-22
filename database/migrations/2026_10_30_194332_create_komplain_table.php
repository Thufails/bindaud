<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_komplain_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komplain', function (Blueprint $table) {
            $table->increments('kd_komplain');              // INT AUTO_INCREMENT PK
            $table->string('kd_user', 5)->nullable();       // VARCHAR(5) — sama dengan tugas
            $table->date('tanggal');
            $table->string('uraian', 225);                  // VARCHAR(225) — sesuai definisi
            $table->string('kategori', 25);
            $table->string('prioritas', 15);
            $table->string('bulan', 15);
            $table->string('tahun', 4);
            $table->integer('status')->default(0);
            $table->string('sumber', 25);
            $table->timestamps();

            $table->index('kd_user');
            $table->index(['tahun', 'bulan']);
            $table->index('status');
            $table->index('kategori');
            $table->index('prioritas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komplain');
    }
};