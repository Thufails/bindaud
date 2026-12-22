<?php
// app/Http/Controllers/KomplainController.php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomplainRequest;
use App\Http\Requests\UpdateKomplainRequest;
use App\Models\Komplain;
use App\Models\User;
use Illuminate\Http\Request;

class KomplainController extends Controller
{
    public function index(Request $request)
    {
        $query = Komplain::with('user');

        if ($request->filled('status')) {
            $query->where('status', (int) $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('sumber')) {
            $query->where('sumber', $request->sumber);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('kd_user')) {
            $query->where('kd_user', $request->kd_user);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderByDesc('tanggal')
                      ->orderByDesc('kd_komplain')
                      ->paginate(25)
                      ->withQueryString();

        $userList = User::orderBy('name')->get();

        // Nilai unik untuk dropdown filter
        $kategoriList  = Komplain::distinct()->orderBy('kategori')->pluck('kategori');
        $prioritasList = Komplain::distinct()->orderBy('prioritas')->pluck('prioritas');
        $sumberList    = Komplain::distinct()->orderBy('sumber')->pluck('sumber');

        return view('komplain.index',
            compact('data', 'userList', 'kategoriList', 'prioritasList', 'sumberList'));
    }

    public function create()
    {
        return view('komplain.create');
    }

    public function store(StoreKomplainRequest $request)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal (bahasa Indonesia)
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F');
        $validated['tahun'] = $tgl->format('Y');

        // User otomatis = user yang login
        $validated['kd_user'] = auth()->id();

        Komplain::create($validated);

        return redirect()->route('komplain.index')
            ->with('success', 'Komplain berhasil ditambahkan.');
    }

    public function edit(Komplain $komplain)
    {
        return view('komplain.edit', compact('komplain'));
    }

    public function update(UpdateKomplainRequest $request, Komplain $komplain)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F');
        $validated['tahun'] = $tgl->format('Y');

        // kd_user tidak diubah saat update
        unset($validated['kd_user']);

        $komplain->update($validated);

        return redirect()->route('komplain.index')
            ->with('success', 'Komplain berhasil diperbarui.');
    }

    public function destroy(Komplain $komplain)
    {
        $komplain->delete();

        return redirect()->route('komplain.index')
            ->with('success', 'Komplain berhasil dihapus.');
    }
}