<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'nomor_laporan',
        'kd_entitas',
        'tanggal_awal',
        'tanggal_akhir',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_awal'  => 'date',
        'tanggal_akhir' => 'date',
    ];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'kd_entitas', 'kd_entitas');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function analisis()
    {
        return $this->hasMany(GrafikAnalisis::class, 'laporan_id');
    }

    // Generate nomor laporan otomatis: LAP-YYYYMMDD-001
    public static function generateNomor(): string
    {
        $prefix = 'LAP-' . now()->format('Ymd') . '-';
        $last = static::where('nomor_laporan', 'like', $prefix . '%')
            ->orderByDesc('nomor_laporan')
            ->value('nomor_laporan');

        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}