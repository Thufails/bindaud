<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetRealisasi extends Model
{
    protected $table = 'target_realisasi';

    protected $fillable = [
        'kd_entitas',
        'kd_akun',
        'tanggal',
        'nilai_target',
        'nilai_realisasi',
        'keterangan',
        'sumber',
    ];

    protected $casts = [
        'tanggal'         => 'date',
        'nilai_target'    => 'float',
        'nilai_realisasi' => 'float',
    ];

    /**
     * Relasi ke Entitas.
     */
    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'kd_entitas', 'kd_entitas');
    }

    /**
     * Relasi ke Akun.
     */
    public function akun()
    {
        return $this->belongsTo(Akun::class, 'kd_akun', 'kd_akun');
    }

    /**
     * Scope filter berdasarkan rentang tanggal.
     */
    public function scopeRentangTanggal($query, $awal, $akhir)
    {
        return $query->whereBetween('tanggal', [$awal, $akhir]);
    }
}