<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entitas;

class EntitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kd_entitas' => 'C0', 'nama_entitas' => 'CEP BEWOK GROUP',       'induk' => null],
            ['kd_entitas' => 'C1', 'nama_entitas' => 'CABANG BELITUNG',       'induk' => 'C0'],
            ['kd_entitas' => 'C2', 'nama_entitas' => 'CABANG BROTONEGORO',    'induk' => 'C0'],
            ['kd_entitas' => 'C3', 'nama_entitas' => 'CABANG PANDEGILING',    'induk' => 'C0'],
            ['kd_entitas' => 'C4', 'nama_entitas' => 'CABANG KETINTANG',      'induk' => 'C0'],
            ['kd_entitas' => 'C5', 'nama_entitas' => 'CABANG KEPUTIH',        'induk' => 'C0'],
            ['kd_entitas' => 'C6', 'nama_entitas' => 'CABANG SIDOARJO',       'induk' => 'C0'],
            ['kd_entitas' => 'C7', 'nama_entitas' => 'CABANG UNAIR',          'induk' => 'C0'],
            ['kd_entitas' => 'C8', 'nama_entitas' => 'CABANG SEBLAK',         'induk' => 'C0'],
        ];

        foreach ($data as $d) {
            Entitas::updateOrCreate(['kd_entitas' => $d['kd_entitas']], $d);
        }
    }
}