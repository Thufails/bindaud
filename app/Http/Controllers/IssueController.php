<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    /* =========================
     *  INDEX + FILTER
     * ========================= */
    public function index(Request $request)
    {
        $query = Issue::with('user');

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
                      ->orderByDesc('kd_issue')
                      ->paginate(25)
                      ->withQueryString();

        $userList = User::orderBy('name')->get();

        return view('issue.index', compact('data', 'userList'));
    }

    /* =========================
     *  CREATE / STORE
     * ========================= */
    public function create()
    {
        $userList = User::orderBy('name')->get();
        return view('issue.create', compact('userList'));
    }

    public function store(StoreIssueRequest $request)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal (bahasa Indonesia)
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F'); // "Januari"
        $validated['tahun'] = $tgl->format('Y');                          // "2026"

        // User otomatis = user yang login
        $validated['kd_user'] = auth()->id();

        Issue::create($validated);

        return redirect()->route('issue.index')
            ->with('success', 'Issue berhasil ditambahkan.');
    }

    public function update(UpdateIssueRequest $request, Issue $issue)
    {
        $validated = $request->validated();

        // Auto-isi bulan & tahun dari tanggal
        $tgl = \Carbon\Carbon::parse($validated['tanggal']);
        $validated['bulan'] = $tgl->locale('id')->translatedFormat('F');
        $validated['tahun'] = $tgl->format('Y');

        // kd_user TIDAK diubah saat update — tetap pembuat asli
        // (jika ingin bisa diubah oleh admin, hapus baris di bawah)
        unset($validated['kd_user']);

        $issue->update($validated);

        return redirect()->route('issue.index')
            ->with('success', 'Issue berhasil diperbarui.');
    }
    /* =========================
     *  EDIT / UPDATE
     * ========================= */
    public function edit(Issue $issue)
    {
        $userList = User::orderBy('name')->get();
        return view('issue.edit', compact('issue', 'userList'));
    }
    /* =========================
     *  DESTROY
     * ========================= */
    public function destroy(Issue $issue)
    {
        $issue->delete();

        return redirect()->route('issue.index')
            ->with('success', 'Issue berhasil dihapus.');
    }
}