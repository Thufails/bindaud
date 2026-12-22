<?php
// database/seeders/SettingGrafikSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingGrafikSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'kode' => 'timeseries_omzet',
                'judul' => 'Time Series Target vs Realisasi Omzet',
                'jenis_grafik' => 'timeseries_target_realisasi',
                'group_akun' => 'OMZET',
                'periode' => 'harian',
                'urutan' => 1,
            ],
            [
                'kode' => 'bar_entitas_omzet',
                'judul' => 'Perbandingan Omzet Antar Entitas',
                'jenis_grafik' => 'bar_perbandingan_entitas',
                'group_akun' => 'OMZET',
                'periode' => 'bulanan',
                'urutan' => 2,
            ],
            [
                'kode' => 'bulanan_target_realisasi',
                'judul' => 'Bulanan Target vs Realisasi',
                'jenis_grafik' => 'bulanan_target_realisasi',
                'group_akun' => 'OMZET',
                'periode' => 'bulanan',
                'urutan' => 3,
            ],
            [
                'kode' => 'mingguan_target_realisasi',
                'judul' => 'Mingguan Target vs Realisasi',
                'jenis_grafik' => 'mingguan_target_realisasi',
                'group_akun' => 'OMZET',
                'periode' => 'mingguan',
                'urutan' => 4,
            ],
            [
                'kode' => 'tahunan_target_realisasi',
                'judul' => 'Tahunan Target vs Realisasi',
                'jenis_grafik' => 'tahunan_target_realisasi',
                'group_akun' => 'OMZET',
                'periode' => 'tahunan',
                'urutan' => 5,
            ],
            [
                'kode' => 'pie_proporsi_akun',
                'judul' => 'Proporsi Realisasi per Akun (Omzet)',
                'jenis_grafik' => 'pie_proporsi_akun',
                'group_akun' => 'OMZET',
                'urutan' => 6,
            ],
            [
                'kode' => 'pie_proporsi_entitas',
                'judul' => 'Proporsi Realisasi per Entitas (Omzet)',
                'jenis_grafik' => 'pie_proporsi_entitas',
                'group_akun' => 'OMZET',
                'urutan' => 7,
            ],
            [
                'kode' => 'top_n_akun',
                'judul' => 'Top 10 Akun Realisasi Tertinggi',
                'jenis_grafik' => 'top_n_akun',
                'opsi' => json_encode(['limit' => 10]),
                'urutan' => 8,
            ],
            [
                'kode' => 'gap_akun',
                'judul' => 'Gap Target vs Realisasi per Akun',
                'jenis_grafik' => 'gap_akun',
                'urutan' => 9,
            ],
        ];

        foreach ($defaults as $row) {
            DB::table('setting_grafik')->updateOrInsert(
                ['kode' => $row['kode']],
                array_merge([
                    'aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $row)
            );
        }
    }
}