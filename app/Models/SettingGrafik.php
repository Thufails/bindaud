<?php
// app/Models/SettingGrafik.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingGrafik extends Model
{
    protected $table = 'setting_grafik';

    protected $fillable = [
        'kode', 'judul', 'jenis_grafik', 'mode_perbandingan',
        'group_akun', 'kd_akun', 'akun_dipilih',   // 🔽 TAMBAH
        'kd_entitas', 'periode', 'top_n', 'opsi',
        'urutan', 'aktif',
    ];

    protected $casts = [
        'opsi'         => 'array',
        'akun_dipilih' => 'array',   // 🔽 TAMBAH
        'aktif'        => 'boolean',
        'urutan'       => 'integer',
        'top_n'        => 'integer',
    ];

    public function entitas(): BelongsTo
    {
        return $this->belongsTo(Entitas::class, 'kd_entitas', 'kd_entitas');
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'kd_akun', 'kd_akun');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeUrut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function analisis()
    {
        return $this->hasMany(GrafikAnalisis::class, 'setting_grafik_id');
    }
}