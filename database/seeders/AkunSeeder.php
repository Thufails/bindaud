<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Akun;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kd_akun'=>'00','nama_akun'=>'OMZET',              'induk'=>null,'urutan'=>'1',  'operasi'=>'+','group_akun'=>null,      'aktif'=>null],
            ['kd_akun'=>'01','nama_akun'=>'Omzet Reguler',      'induk'=>'00', 'urutan'=>'1,1','operasi'=>'+','group_akun'=>'OMZET',  'aktif'=>'Y'],
            ['kd_akun'=>'02','nama_akun'=>'Gratuity',           'induk'=>'00', 'urutan'=>'1,2','operasi'=>'-','group_akun'=>'OMZET',  'aktif'=>'Y'],
            ['kd_akun'=>'03','nama_akun'=>'Pajak',              'induk'=>'00', 'urutan'=>'1,3','operasi'=>'-','group_akun'=>'OMZET',  'aktif'=>'Y'],
            ['kd_akun'=>'04','nama_akun'=>'Refund',             'induk'=>'00', 'urutan'=>'1,4','operasi'=>'-','group_akun'=>'OMZET',  'aktif'=>'Y'],

            ['kd_akun'=>'05','nama_akun'=>'HPP',                'induk'=>null,'urutan'=>'2',  'operasi'=>'-','group_akun'=>null,      'aktif'=>null],
            ['kd_akun'=>'06','nama_akun'=>'Pembelian B. Baku',  'induk'=>'05', 'urutan'=>'2,1','operasi'=>'-','group_akun'=>'HPP',    'aktif'=>'Y'],
            ['kd_akun'=>'07','nama_akun'=>'QC Produk',          'induk'=>'05', 'urutan'=>'2,2','operasi'=>'-','group_akun'=>'HPP',    'aktif'=>'Y'],

            ['kd_akun'=>'08','nama_akun'=>'BIAYA',              'induk'=>null,'urutan'=>'3',  'operasi'=>'-','group_akun'=>null,      'aktif'=>null],
            ['kd_akun'=>'09','nama_akun'=>'Biaya Operasional',  'induk'=>'08', 'urutan'=>'3,1','operasi'=>'-','group_akun'=>'BIAYA',  'aktif'=>'Y'],
            ['kd_akun'=>'10','nama_akun'=>'Biaya Gaji',         'induk'=>'08', 'urutan'=>'3,2','operasi'=>'-','group_akun'=>'BIAYA',  'aktif'=>'Y'],
            ['kd_akun'=>'11','nama_akun'=>'Biaya Marketing',    'induk'=>'08', 'urutan'=>'3,3','operasi'=>'-','group_akun'=>'BIAYA',  'aktif'=>'Y'],
        ];

        foreach ($data as $d) {
            Akun::updateOrCreate(['kd_akun' => $d['kd_akun']], $d);
        }
    }
}