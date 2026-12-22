<?php
// database/migrations/xxxx_create_penjualan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 30)->unique();
            $table->date('tanggal');
            $table->string('kd_entitas', 10);
            $table->string('kd_produk', 20);
            $table->decimal('qty', 15, 2)->default(1);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('kd_entitas')->references('kd_entitas')->on('entitas')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('kd_produk')->references('kd_produk')->on('produk')->cascadeOnUpdate()->restrictOnDelete();

            $table->index(['tanggal', 'kd_entitas']);
            $table->index('kd_produk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};