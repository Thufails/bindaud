<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAkunRequest;
use App\Http\Requests\UpdateAkunRequest;
use App\Models\Akun;
use App\Services\AkunTreeService;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function __construct(private AkunTreeService $tree) {}

    public function index(Request $request)
    {
        $semua = $this->tree->semuaAkunTerurut();

        if ($request->filled('q')) {
            $q = strtolower($request->q);
            $semua = $semua->filter(fn($a) =>
                str_contains(strtolower($a->kd_akun), $q) ||
                str_contains(strtolower($a->nama_akun), $q)
            )->values();
        }

        return view('akun.index', ['data' => $semua]);
    }

    public function create()
    {
        $parentList = Akun::orderBy('kd_akun')->get();
        return view('akun.create', compact('parentList'));
    }

    public function store(StoreAkunRequest $request)
    {
        $validated = $request->validated();

        // 🔽 Normalisasi: '' → null
        $validated['induk'] = $validated['induk'] ?: null;

        Akun::create($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Akun $akun)
    {
        $parentList = Akun::where('kd_akun', '!=', $akun->kd_akun)
            ->orderBy('kd_akun')->get();
        return view('akun.edit', compact('akun', 'parentList'));
    }

    public function update(UpdateAkunRequest $request, Akun $akun)
    {
        $validated = $request->validated();

        // 🔽 Normalisasi: '' → null
        $validated['induk'] = $validated['induk'] ?: null;

        $akun->update($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Akun $akun)
    {
        if ($akun->punyaAnak()) {
            return back()->with('error', 'Tidak bisa hapus: akun ini punya anak.');
        }
        if ($akun->punyaData()) {
            return back()->with('error', 'Tidak bisa hapus: akun ini punya data target/realisasi. Non-aktifkan saja.');
        }
        $akun->delete();
        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}