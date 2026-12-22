<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetRealisasiAkunLain extends Model
{
    protected $table = 'target_realisasi_akun_lain';

    protected $fillable = [
        'kd_entitas', 'kd_akun_lain', 'tanggal',
        'nilai_target', 'nilai_realisasi', 'keterangan',
    ];

    protected $casts = [
        'tanggal'         => 'date',
        'nilai_target'    => 'decimal:2',
        'nilai_realisasi' => 'decimal:2',
    ];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'kd_entitas', 'kd_entitas');
    }

    public function akunLain()
    {
        return $this->belongsTo(AkunLain::class, 'kd_akun_lain', 'kd_akun_lain');
    }
}