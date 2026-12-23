<?php

namespace App\Http\Controllers;

use App\Models\Entitas;
use App\Models\GrafikAnalisis;
use App\Models\Laporan;
use App\Models\SettingGrafik;
use App\Models\TargetRealisasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // ============================================================
    // HALAMAN BUAT LAPORAN (form + grafik + textarea)
    // ============================================================
    public function index(Request $request)
    {
        $tanggalAwal  = $request->get('tanggal_awal',  now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        if ($tanggalAkhir < $tanggalAwal) {
            [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
        }

        $kdEntitas = $request->get('kd_entitas');

        if (! $kdEntitas) {
            $kdEntitas = TargetRealisasi::where('nilai_realisasi', '>', 0)
                ->orderByDesc('nilai_realisasi')
                ->value('kd_entitas') ?? '101';
        }

        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $settings    = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();
        $entitasTerpilih = $entitasList->firstWhere('kd_entitas', $kdEntitas);

        // Nomor laporan baru (preview, belum disimpan)
        $nomorBaru = Laporan::generateNomor();

        // Cek apakah sudah ada laporan untuk kombinasi ini (bisa dilanjutkan)
        $laporanExisting = Laporan::where('kd_entitas', $kdEntitas)
            ->whereDate('tanggal_awal', $tanggalAwal)
            ->whereDate('tanggal_akhir', $tanggalAkhir)
            ->latest('id')
            ->first();

        return view('laporan.index', compact(
            'settings', 'entitasList', 'kdEntitas',
            'tanggalAwal', 'tanggalAkhir', 'entitasTerpilih',
            'nomorBaru', 'laporanExisting'
        ));
    }

    // ============================================================
    // SIMPAN LAPORAN (create header laporan)
    // ============================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_laporan' => ['required', 'string', 'max:100', 'unique:laporan,nomor_laporan'],
            'kd_entitas'    => ['required', 'string', 'max:10', 'exists:entitas,kd_entitas'],
            'tanggal_awal'  => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
            'keterangan'    => ['nullable', 'string'],
        ]);

        $laporan = Laporan::create([
            'nomor_laporan' => $validated['nomor_laporan'],
            'kd_entitas'    => $validated['kd_entitas'],
            'tanggal_awal'  => $validated['tanggal_awal'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
            'keterangan'    => $validated['keterangan'] ?? null,
            'user_id'       => Auth::id(),
        ]);

        return response()->json([
            'ok'      => true,
            'laporan' => [
                'id'            => $laporan->id,
                'nomor_laporan' => $laporan->nomor_laporan,
            ],
        ]);
    }

    // ============================================================
    // DAFTAR SEMUA LAPORAN
    // ============================================================
    public function daftar(Request $request)
    {
        $query = Laporan::with(['entitas', 'user'])
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_laporan', 'like', "%$s%")
                  ->orWhere('keterangan', 'like', "%$s%");
            });
        }

        if ($request->filled('kd_entitas')) {
            $query->where('kd_entitas', $request->kd_entitas);
        }

        $laporan  = $query->paginate(15)->withQueryString();
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        return view('laporan.daftar', compact('laporan', 'entitasList'));
    }

    // ============================================================
    // HAPUS LAPORAN
    // ============================================================
    public function destroy(Laporan $laporan)
    {
        $nomor = $laporan->nomor_laporan;
        $laporan->delete();

        return redirect()
            ->route('laporan.daftar')
            ->with('success', "Laporan '{$nomor}' berhasil dihapus.");
    }

    // ============================================================
    // EXPORT PDF — GET (fallback tanpa gambar / pakai tabel)
    // ============================================================
    public function exportPdf(Laporan $laporan)
    {
        $laporan->load(['entitas', 'user', 'analisis.settingGrafik']);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $analisisMap = $laporan->analisis->keyBy('setting_grafik_id');

        // chartImages = [] karena GET tidak bawa gambar
        $chartImages = [];

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporan', 'settings', 'analisisMap', 'chartImages'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan_' . str_replace(['/', '\\', ' '], '_', $laporan->nomor_laporan) . '.pdf';

        return $pdf->download($filename);
    }

    // ============================================================
    // EXPORT PDF — POST (terima gambar base64 dari browser)
    // ============================================================
    public function exportPdfPost(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'charts'   => ['nullable', 'array'],
            'charts.*' => ['nullable', 'string'],   // base64 PNG
        ]);

        $laporan->load(['entitas', 'user', 'analisis.settingGrafik']);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $analisisMap = $laporan->analisis->keyBy('setting_grafik_id');

        // $chartImages[setting_id] = 'data:image/png;base64,...'
        $chartImages = $validated['charts'] ?? [];

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporan', 'settings', 'analisisMap', 'chartImages'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan_' . str_replace(['/', '\\', ' '], '_', $laporan->nomor_laporan) . '.pdf';

        return $pdf->download($filename);
    }
}