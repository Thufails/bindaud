<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEntitasRequest;
use App\Http\Requests\UpdateEntitasRequest;
use App\Models\Entitas;
use Illuminate\Http\Request;

class EntitasController extends Controller
{
    public function index(Request $request)
    {
        $query = Entitas::with('parent')->withCount('children');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($x) => $x->where('kd_entitas', 'like', "%$q%")
                                       ->orWhere('nama_entitas', 'like', "%$q%"));
        }

        $data = $query->orderBy('kd_entitas')->paginate(25)->withQueryString();
        return view('entitas.index', compact('data'));
    }

    public function create()
    {
        $parentList = Entitas::orderBy('kd_entitas')->get();
        return view('entitas.create', compact('parentList'));
    }

    public function store(StoreEntitasRequest $request)
    {
        Entitas::create($request->validated());
        return redirect()->route('entitas.index')
            ->with('success', 'Entitas berhasil ditambahkan.');
    }

    public function edit(Entitas $entitas)
    {
        $parentList = Entitas::where('kd_entitas', '!=', $entitas->kd_entitas)
            ->orderBy('kd_entitas')->get();
        return view('entitas.edit', compact('entitas', 'parentList'));
    }

    public function update(UpdateEntitasRequest $request, Entitas $entitas)
    {
        $entitas->update($request->validated());
        return redirect()->route('entitas.index')
            ->with('success', 'Entitas berhasil diperbarui.');
    }

    public function destroy(Entitas $entitas)
    {
        if ($entitas->children()->exists()) {
            return back()->with('error', 'Tidak bisa hapus: entitas ini punya cabang.');
        }
        if ($entitas->targetRealisasi()->exists()) {
            return back()->with('error', 'Tidak bisa hapus: entitas ini punya data target/realisasi. Non-aktifkan saja.');
        }
        $entitas->delete();
        return redirect()->route('entitas.index')
            ->with('success', 'Entitas berhasil dihapus.');
    }
}