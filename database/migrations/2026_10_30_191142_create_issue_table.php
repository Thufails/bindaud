<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_issue_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issue', function (Blueprint $table) {
            $table->increments('kd_issue');               // INT AUTO_INCREMENT PK
            $table->unsignedInteger('kd_user')->nullable(); // FK user (nullable)
            $table->date('tanggal');
            $table->string('uraian', 255);
            $table->string('bulan', 15);
            $table->string('tahun', 4);
            $table->integer('status')->default(0);
            $table->timestamps();

            $table->index('kd_user');
            $table->index(['tahun', 'bulan']);
            $table->index('status');

            // FK opsional — aktifkan jika tabel users sudah ada
            $table->foreign('kd_user')
                  ->references('id')->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issue');
    }
};