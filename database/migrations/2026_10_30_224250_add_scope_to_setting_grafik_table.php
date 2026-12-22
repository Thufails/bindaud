<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_scope_to_setting_grafik_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setting_grafik', function (Blueprint $table) {
            // Mode perbandingan:
            // - single         : 1 entitas + 1 akun/group (existing)
            // - antar_entitas  : semua entitas sejajar
            // - pie_antar_entitas : proporsi entitas pada 1 periode
            // - hierarki_anak  : anak-anak dari 1 induk
            $table->string('mode_perbandingan', 30)->default('single')->after('periode');

            // Untuk mode hierarki_anak: kd_entitas dianggap induk
            // (pakai kolom kd_entitas yang sudah ada)

            // Opsional: batasi jumlah entitas yang ditampilkan (top N)
            $table->unsignedInteger('top_n')->nullable()->after('mode_perbandingan');
        });
    }

    public function down(): void
    {
        Schema::table('setting_grafik', function (Blueprint $table) {
            $table->dropColumn(['mode_perbandingan', 'top_n']);
        });
    }
};