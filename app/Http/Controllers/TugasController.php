<?php
// app/Http/Controllers/TugasController.php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Http\Requests\UpdateTugasRequest;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with('user');

        if ($request->filled('status')) {
            $query->where('status', (int) $request->status);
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
                      ->orderByDesc('kd_tugas')
                      ->paginate(25)
                      ->withQueryString();

        $userList = User::orderBy('name')->get();

        return view('tugas.index', compact('data', 'userList'));
    }

    public function create()
    {
        $userList = User::orderBy('name')->get();
        return view('tugas.create', compact('userList'));
    }

    public function store(StoreTugasRequest $request)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal (bahasa Indonesia)
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F'); // "Januari"
        $validated['tahun'] = $tgl->format('Y');                          // "2026"

        // User otomatis = user yang login
        $validated['kd_user'] = auth()->id();

        Tugas::create($validated);

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Tugas $tugas)
    {
        $userList = User::orderBy('name')->get();
        return view('tugas.edit', compact('tugas', 'userList'));
    }

    public function update(UpdateTugasRequest $request, Tugas $tugas)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F');
        $validated['tahun'] = $tgl->format('Y');

        // kd_user tidak diubah saat update — tetap pembuat asli
        unset($validated['kd_user']);

        $tugas->update($validated);

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}