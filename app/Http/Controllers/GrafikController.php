<?php
// app/Http/Controllers/GrafikController.php

namespace App\Http\Controllers;

use App\Models\SettingGrafik;

class GrafikController extends Controller
{
    /**
     * Halaman "Lihat Grafik" — menampilkan semua setting grafik
     * yang aktif dalam bentuk grid chart.
     *
     * GET /grafik
     */
    public function index()
    {
        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        return view('grafik.index', compact('settings'));
    }
}