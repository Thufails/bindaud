<?php

namespace App\Http\Controllers;

use App\Models\Entitas;
use App\Models\GrafikAnalisis;
use App\Models\Laporan;
use App\Models\SettingGrafik;
use App\Models\TargetRealisasi;
use App\Services\AkunTreeService;
use App\Services\LabaRugiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function __construct(
        private AkunTreeService $tree,
        private LabaRugiService $labaRugi
    ) {}

    // ============================================================
    // HELPER: hitung baris tabel (dipakai index + PDF)
    // ============================================================
    private function hitungBaris(string $kdEntitas, string $tanggalAwal, string $tanggalAkhir)
    {
        $semuaAkun = $this->tree->semuaAkunTerurut();

        $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();

        $punyaDataSendiri = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->exists();

        if ($punyaAnak && ! $punyaDataSendiri) {
            $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
        } else {
            $rollup = $this->tree->rollupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
        }

        $akunById = $semuaAkun->keyBy('kd_akun');

        $hitungDepth = function ($kdAkun) use ($akunById) {
            $depth   = 0;
            $current = $akunById->get($kdAkun);
            $guard   = 0;

            while ($current && $current->induk && $guard < 20) {
                $parent = $akunById->get($current->induk);
                if (! $parent) break;
                $depth++;
                $current = $parent;
                $guard++;
            }

            return $depth;
        };

        return $semuaAkun->map(function ($akun) use ($rollup, $hitungDepth) {
            $t = $rollup[$akun->kd_akun]['target']    ?? 0;
            $r = $rollup[$akun->kd_akun]['realisasi'] ?? 0;
            $capaian = $t != 0 ? round(($r / $t) * 100, 2) : null;

            return [
                'akun'      => $akun,
                'target'    => $t,
                'realisasi' => $r,
                'capaian'   => $capaian,
                'depth'     => $hitungDepth($akun->kd_akun),
            ];
        });
    }

    // ============================================================
    // HELPER: hitung laba rugi (Target/Realisasi/Laba Bersih)
    // ============================================================
    private function hitungLabaRugi(string $kdEntitas, string $tanggalAwal, string $tanggalAkhir): array
{
    $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();

    $punyaDataSendiri = TargetRealisasi::where('kd_entitas', $kdEntitas)
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->where('nilai_realisasi', '>', 0)
        ->exists();

    if ($punyaAnak && ! $punyaDataSendiri) {
        $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
    } else {
        $rollup = $this->tree->rollupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
    }

    $labaTargetRaw      = $this->labaRugi->hitung($rollup, 'target');
    $labaRealisasiRaw   = $this->labaRugi->hitung($rollup, 'realisasi');
    $detailTarget       = $this->labaRugi->detail($rollup, 'target');
    $detailRealisasi    = $this->labaRugi->detail($rollup, 'realisasi');

    // ===== NORMALISASI labaTarget / labaRealisasi → angka =====
    $toNumber = function ($val): float {
        if (is_array($val)) {
            // Coba ambil dari key yang umum
            foreach (['laba_bersih', 'labaBersih', 'laba', 'total', 'value', 'nilai'] as $k) {
                if (isset($val[$k])) {
                    return (float) $val[$k];
                }
            }
            // Jika array assoc angka, ambil yang pertama
            foreach ($val as $v) {
                if (is_numeric($v)) {
                    return (float) $v;
                }
            }
            return 0.0;
        }
        return (float) $val;
    };

    $labaTarget    = $toNumber($labaTargetRaw);
    $labaRealisasi = $toNumber($labaRealisasiRaw);

    $detailTargetRoot    = array_values(array_filter($detailTarget,    fn($d) => ($d['is_root'] ?? false) === true));
    $detailRealisasiRoot = array_values(array_filter($detailRealisasi, fn($d) => ($d['is_root'] ?? false) === true));

    // ===== NORMALISASI detail → 'nilai' selalu angka =====
    $normalize = function (array $rows) {
        return array_map(function ($d) {
            $nilai = $d['nilai'] ?? 0;

            if (is_array($nilai)) {
                $nilai = $nilai['target']
                    ?? $nilai['realisasi']
                    ?? $nilai['value']
                    ?? $nilai['total']
                    ?? 0;
            }

            return [
                'kd_akun'   => $d['kd_akun']   ?? $d['kode']  ?? '',
                'nama_akun' => $d['nama_akun'] ?? $d['nama']  ?? '-',
                'nilai'     => (float) $nilai,
                'is_root'   => $d['is_root']   ?? false,
            ];
        }, $rows);
    };

    $detailTargetRoot    = $normalize($detailTargetRoot);
    $detailRealisasiRoot = $normalize($detailRealisasiRoot);

    return [
        'labaTarget'          => $labaTarget,
        'labaRealisasi'       => $labaRealisasi,
        'detailTargetRoot'    => $detailTargetRoot,
        'detailRealisasiRoot' => $detailRealisasiRoot,
    ];
}

    // ============================================================
    // HALAMAN BUAT LAPORAN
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
        $baris       = $this->hitungBaris($kdEntitas, $tanggalAwal, $tanggalAkhir);
        $laba        = $this->hitungLabaRugi($kdEntitas, $tanggalAwal, $tanggalAkhir);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $entitasTerpilih = $entitasList->firstWhere('kd_entitas', $kdEntitas);
        $nomorBaru = Laporan::generateNomor();

        $laporanExisting = Laporan::where('kd_entitas', $kdEntitas)
            ->whereDate('tanggal_awal', $tanggalAwal)
            ->whereDate('tanggal_akhir', $tanggalAkhir)
            ->latest('id')
            ->first();

        if ($laporanExisting) {
            $analisisMap = GrafikAnalisis::where('laporan_id', $laporanExisting->id)
                ->get()
                ->keyBy('setting_grafik_id');
        } else {
            $analisisMap = GrafikAnalisis::whereNull('laporan_id')
                ->whereDate('tanggal_awal', $tanggalAwal)
                ->whereDate('tanggal_akhir', $tanggalAkhir)
                ->get()
                ->keyBy('setting_grafik_id');
        }

        return view('laporan.index', compact(
            'settings', 'entitasList', 'kdEntitas',
            'tanggalAwal', 'tanggalAkhir', 'entitasTerpilih',
            'nomorBaru', 'laporanExisting', 'baris', 'analisisMap', 'laba'
        ));
    }

    // ============================================================
    // SIMPAN LAPORAN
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

        // Auto-link analisis yang belum punya laporan_id
        $settingIds = SettingGrafik::where('aktif', true)->pluck('id')->push(0);

        GrafikAnalisis::whereNull('laporan_id')
            ->whereIn('setting_grafik_id', $settingIds)
            ->whereDate('tanggal_awal',  $validated['tanggal_awal'])
            ->whereDate('tanggal_akhir', $validated['tanggal_akhir'])
            ->update(['laporan_id' => $laporan->id]);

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
        $query = Laporan::with(['entitas', 'user'])->orderByDesc('created_at');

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

        $laporan     = $query->paginate(15)->withQueryString();
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        return view('laporan.daftar', compact('laporan', 'entitasList'));
    }

    // ============================================================
    // DETAIL LAPORAN
    // ============================================================
    public function show(Laporan $laporan)
    {
        $laporan->load(['entitas', 'user', 'analisis.settingGrafik']);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $analisisMap = $laporan->analisis->keyBy('setting_grafik_id');

        $baris = $this->hitungBaris(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        $laba = $this->hitungLabaRugi(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        return view('laporan.show', compact('laporan', 'settings', 'analisisMap', 'baris', 'laba'));
    }

    // ============================================================
    // EXPORT PDF — GET
    // ============================================================
    public function exportPdf(Laporan $laporan)
    {
        $laporan->load(['entitas', 'user', 'analisis.settingGrafik']);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $analisisMap = $laporan->analisis->keyBy('setting_grafik_id');
        $chartImages = [];

        $baris = $this->hitungBaris(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        $laba = $this->hitungLabaRugi(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporan', 'settings', 'analisisMap', 'chartImages', 'baris', 'laba'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan_' . str_replace(['/', '\\', ' '], '_', $laporan->nomor_laporan) . '.pdf';

        return $pdf->download($filename);
    }

    // ============================================================
    // EXPORT PDF — POST
    // ============================================================
    public function exportPdfPost(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'charts'   => ['nullable', 'array'],
            'charts.*' => ['nullable', 'string'],
        ]);

        $laporan->load(['entitas', 'user', 'analisis.settingGrafik']);

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $analisisMap = $laporan->analisis->keyBy('setting_grafik_id');
        $chartImages = $validated['charts'] ?? [];

        $baris = $this->hitungBaris(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        $laba = $this->hitungLabaRugi(
            $laporan->kd_entitas,
            $laporan->tanggal_awal->toDateString(),
            $laporan->tanggal_akhir->toDateString()
        );

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporan', 'settings', 'analisisMap', 'chartImages', 'baris', 'laba'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan_' . str_replace(['/', '\\', ' '], '_', $laporan->nomor_laporan) . '.pdf';

        return $pdf->download($filename);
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
}