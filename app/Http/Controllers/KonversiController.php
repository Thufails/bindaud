<?php

namespace App\Http\Controllers;

use App\Services\HijriahService;
use Illuminate\Http\Request;

class KonversiController extends Controller
{
    /**
     * Endpoint AJAX: konversi masehi → hijriah.
     * GET /konversi/ajax?tanggal=2026-01-01
     */
    public function ajax(Request $request)
    {
        $request->validate(['tanggal' => 'required|date']);

        $hasil = HijriahService::keHijriah($request->tanggal);

        return response()->json($hasil ?? []);
    }

    /**
     * (Opsional) Halaman form konversi manual.
     * Jika tidak dipakai, bisa dihapus + hapus route `konversi.form`.
     */
    public function form()
    {
        return view('konversi.form');
    }

    /**
     * (Opsional) Proses konversi dari form.
     * Jika tidak dipakai, bisa dihapus + hapus route `konversi.proses`.
     */
    public function proses(Request $request)
    {
        $request->validate([
            'arah' => 'required|in:masehi_ke_hijriah,hijriah_ke_masehi',
        ]);

        if ($request->arah === 'masehi_ke_hijriah') {
            $request->validate(['tanggal_masehi' => 'required|date']);
            $hasil = HijriahService::keHijriah($request->tanggal_masehi);
            $pesan = $hasil
                ? "{$request->tanggal_masehi} = {$hasil['lengkap']} ({$hasil['tanggal_h']})"
                : "Tanggal tidak ditemukan di tabel konversi.";
        } else {
            $request->validate(['tanggal_hijriah' => 'required|date_format:Y-m-d']);
            $masehi = HijriahService::keMasehi($request->tanggal_hijriah);
            $pesan = $masehi
                ? "{$request->tanggal_hijriah} H = {$masehi}"
                : "Tanggal hijriah tidak ditemukan di tabel konversi.";
        }

        return back()->with('hasil', $pesan);
    }
}