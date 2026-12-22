<?php

namespace App\Services;

use App\Models\KonversiTanggal;

class HijriahService
{
    /**
     * Konversi masehi → hijriah.
     *
     * @param  string|\DateTimeInterface  $tanggal
     * @return array|null  [
     *     'tanggal_h' => '1447-07-12',
     *     'hari_h'    => '12',
     *     'bulan_h'   => 'Rajab',
     *     'tahun_h'   => '1447',
     *     'lengkap'   => '12 Rajab 1447 H',
     * ] atau null jika tidak ditemukan
     */
    public static function keHijriah($tanggal): ?array
    {
        if (!$tanggal) {
            return null;
        }

        $row = KonversiTanggal::cariByMasehi($tanggal);

        if (!$row) {
            return null;
        }

        return [
            'tanggal_h' => $row->tanggal_h,
            'hari_h'    => $row->hari_h,
            'bulan_h'   => $row->bulan_h,
            'tahun_h'   => $row->tahun_h,
            'lengkap'   => "{$row->hari_h} {$row->bulan_h} {$row->tahun_h} H",
        ];
    }

    /**
     * Konversi hijriah → masehi.
     *
     * @param  string  $tanggalH  Format YYYY-MM-DD (mis. "1447-07-12")
     * @return string|null  Format Y-m-d (mis. "2026-01-01") atau null
     */
    public static function keMasehi(string $tanggalH): ?string
    {
        $row = KonversiTanggal::cariByHijriah($tanggalH);

        return $row?->tanggal?->format('Y-m-d');
    }
}