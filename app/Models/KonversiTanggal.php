<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KonversiTanggal extends Model
{
    protected $table = 'konversi_tanggal';

    protected $fillable = [
        'tanggal',
        'tanggal_h',
        'hari_h',
        'bulan_h',
        'tahun_h',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Cari data hijriah berdasarkan tanggal masehi.
     */
    public static function cariByMasehi($tanggal): ?self
    {
        return static::whereDate('tanggal', $tanggal)->first();
    }

    /**
     * Cari data masehi berdasarkan tanggal hijriah (format YYYY-MM-DD).
     */
    public static function cariByHijriah(string $tanggalH): ?self
    {
        return static::where('tanggal_h', $tanggalH)->first();
    }

    /**
     * Format tampilan hijriah, mis: "01 Jumadil Akhir 1447".
     */
    public function getHijriahLengkapAttribute(): string
    {
        return "{$this->hari_h} {$this->bulan_h} {$this->tahun_h} H";
    }
}