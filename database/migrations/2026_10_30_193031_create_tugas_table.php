<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_tugas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->increments('kd_tugas');                // INT AUTO_INCREMENT PK
            $table->string('kd_user', 5)->nullable();      // VARCHAR(5) — sesuai definisi
            $table->date('tanggal');
            $table->string('uraian', 255);
            $table->string('bulan', 15);
            $table->string('tahun', 4);
            $table->integer('status')->default(0);
            $table->timestamps();

            $table->index('kd_user');
            $table->index(['tahun', 'bulan']);
            $table->index('status');

            // FK opsional — sesuaikan tipe dengan users.id
            // Jika users.id INT, ganti string(5) di atas menjadi unsignedInteger
            // dan aktifkan FK berikut:
            // $table->foreign('kd_user')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};