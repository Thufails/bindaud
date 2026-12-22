<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_entitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('kd_entitas', 10);
            $table->timestamps();

            $table->foreign('kd_entitas')
                ->references('kd_entitas')
                ->on('entitas')
                ->cascadeOnDelete();

            $table->unique(['user_id', 'kd_entitas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_entitas');
    }
};