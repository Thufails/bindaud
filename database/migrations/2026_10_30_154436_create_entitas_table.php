<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entitas', function (Blueprint $table) {
            $table->string('kd_entitas', 5)->primary();
            $table->string('nama_entitas', 100);
            $table->string('induk', 5)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('induk')
                  ->references('kd_entitas')->on('entitas')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entitas');
    }
};