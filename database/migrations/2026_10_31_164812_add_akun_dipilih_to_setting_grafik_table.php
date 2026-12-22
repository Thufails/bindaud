<?php
// database/migrations/xxxx_add_akun_dipilih_to_setting_grafik_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setting_grafik', function (Blueprint $table) {
            if (! Schema::hasColumn('setting_grafik', 'akun_dipilih')) {
                $table->json('akun_dipilih')->nullable()->after('kd_akun');
            }
        });
    }

    public function down(): void
    {
        Schema::table('setting_grafik', function (Blueprint $table) {
            if (Schema::hasColumn('setting_grafik', 'akun_dipilih')) {
                $table->dropColumn('akun_dipilih');
            }
        });
    }
};