<?php

namespace App\Http\Controllers;

use App\Models\AkunLain;
use Illuminate\Http\Request;

class AkunLainController extends Controller
{
    /* =========================
     *  INDEX — tambah filter aktif
     * ========================= */
    public function index(Request $request)
    {
        $data = AkunLain::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $cari = $request->q;
                $q->where(function ($qq) use ($cari) {
                    $qq->where('kd_akun_lain', 'like', "%{$cari}%")
                       ->orWhere('nama_akun_lain', 'like', "%{$cari}%");
                });
            })
            ->when($request->filled('aktif'), fn($q) =>
                $q->where('aktif', $request->aktif))
            ->orderBy('kd_akun_lain')
            ->paginate(25)
            ->withQueryString();

        return view('akun-lain.index', compact('data'));
    }

    /* =========================
     *  CREATE
     * ========================= */
    public function create()
    {
        return view('akun-lain.create');
    }

    /* =========================
     *  STORE — tambah validasi aktif
     * ========================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kd_akun_lain'   => 'required|string|max:20|unique:akun_lain,kd_akun_lain',
            'nama_akun_lain' => 'required|string|max:150',
            'keterangan'     => 'nullable|string|max:500',
            'aktif'          => 'nullable|in:Y,N',
        ]);

        // Default aktif = 'Y' jika tidak diisi
        $validated['aktif'] = $validated['aktif'] ?? 'Y';

        AkunLain::create($validated);

        return redirect()->route('akun-lain.index')
            ->with('success', 'Akun lain berhasil ditambahkan.');
    }

    /* =========================
     *  EDIT
     * ========================= */
    public function edit(AkunLain $akunLain)
    {
        return view('akun-lain.edit', compact('akunLain'));
    }

    /* =========================
     *  UPDATE — tambah validasi aktif
     * ========================= */
    public function update(Request $request, AkunLain $akunLain)
    {
        // Kode tidak diubah (readonly), jadi tidak divalidasi unique
        $validated = $request->validate([
            'nama_akun_lain' => 'required|string|max:150',
            'keterangan'     => 'nullable|string|max:500',
            'aktif'          => 'nullable|in:Y,N',
        ]);

        $validated['aktif'] = $validated['aktif'] ?? 'Y';

        $akunLain->update($validated);

        return redirect()->route('akun-lain.index')
            ->with('success', 'Akun lain berhasil diperbarui.');
    }

    /* =========================
     *  DESTROY
     * ========================= */
    public function destroy(AkunLain $akunLain)
    {
        $akunLain->delete();

        return redirect()->route('akun-lain.index')
            ->with('success', 'Akun lain berhasil dihapus.');
    }
}