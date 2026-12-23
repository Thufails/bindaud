<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrafikAnalisis extends Model
{
    protected $table = 'grafik_analisis';

    protected $fillable = [
        'setting_grafik_id',
        'laporan_id',          // ← tambah
        'tanggal_awal',
        'tanggal_akhir',
        'analisis',
        'ai_model',
        'ai_generated_at',
        'user_id',
    ];

    protected $casts = [
        'tanggal_awal'    => 'date',
        'tanggal_akhir'   => 'date',
        'ai_generated_at' => 'datetime',
    ];

    public function settingGrafik()
    {
        return $this->belongsTo(SettingGrafik::class, 'setting_grafik_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
}