<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRealisasiAkunLainRequest;
use App\Http\Requests\StoreTargetAkunLainRequest;
use App\Http\Requests\UpdateTargetRealisasiAkunLainRequest;
use App\Models\AkunLain;
use App\Models\Entitas;
use App\Models\KonversiTanggal;
use App\Models\TargetRealisasiAkunLain;
use App\Services\AkunTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TargetRealisasiAkunLainController extends Controller
{
    public function __construct(private AkunTreeService $tree) {}

    /* =========================
     *  INDEX
     * ========================= */
    public function index(Request $request)
    {
        $adaHijriah = KonversiTanggal::query()->exists();

        // 🔽 Default tahun berjalan
        $tahunIni      = now()->year;
        $tanggalDari   = $request->filled('tanggal_dari')
            ? $request->tanggal_dari
            : "{$tahunIni}-01-01";
        $tanggalSampai = $request->filled('tanggal_sampai')
            ? $request->tanggal_sampai
            : "{$tahunIni}-12-31";

        // 🔽 Grup entitas
        $entitasIds = [];
        if ($request->filled('kd_entitas')) {
            $entitasIds = Entitas::getGroupIds($request->kd_entitas);
        }

        // Base query
        $baseQuery = TargetRealisasiAkunLain::query()
            ->from('target_realisasi_akun_lain as tr')
            ->when(!empty($entitasIds), fn($q) =>
                $q->whereIn('tr.kd_entitas', $entitasIds))
            ->when($request->filled('kd_akun_lain'), fn($q) =>
                $q->where('tr.kd_akun_lain', $request->kd_akun_lain))
            ->when($request->filled('tipe'), function ($q) use ($request) {
                if ($request->tipe === 'target') {
                    $q->where('tr.nilai_target', '>', 0);
                } elseif ($request->tipe === 'realisasi') {
                    $q->where('tr.nilai_realisasi', '>', 0);
                }
            })
            // 🔽 Selalu pakai tanggal default atau filter user
            ->whereDate('tr.tanggal', '>=', $tanggalDari)
            ->whereDate('tr.tanggal', '<=', $tanggalSampai);

        // Ringkasan
        $ringkasan = (clone $baseQuery)
            ->selectRaw('
                COALESCE(SUM(tr.nilai_target), 0)    AS total_target,
                COALESCE(SUM(tr.nilai_realisasi), 0) AS total_realisasi
            ')
            ->first();

        // Data tabel
        $query = (clone $baseQuery)
            ->leftJoin('entitas as e', 'e.kd_entitas', '=', 'tr.kd_entitas')
            ->leftJoin('akun_lain as a', 'a.kd_akun_lain', '=', 'tr.kd_akun_lain')
            ->select([
                'tr.id',
                'tr.kd_entitas',
                'tr.kd_akun_lain',
                'tr.tanggal',
                'tr.nilai_target',
                'tr.nilai_realisasi',
                'tr.keterangan',
                'e.nama_entitas',
                'a.nama_akun_lain',
            ]);

        if ($adaHijriah) {
            $query->leftJoin('konversi_tanggal as kt', function ($join) {
                $join->on(DB::raw('DATE(kt.tanggal)'), '=', DB::raw('DATE(tr.tanggal)'));
            })
            ->addSelect([
                'kt.tanggal_h as tanggal_h',
                'kt.hari_h    as hari_h',
                'kt.bulan_h   as bulan_h',
                'kt.tahun_h   as tahun_h',
            ]);
        }

        $data = $query
            ->orderByDesc('tr.tanggal')
            ->orderBy('tr.kd_entitas')
            ->orderBy('tr.kd_akun_lain')
            ->paginate(25)
            ->withQueryString();

        $entitasList  = Entitas::orderBy('kd_entitas')->get();
        $akunLainList = AkunLain::orderBy('kd_akun_lain')->get();

        return view('target-realisasi-akun-lain.index',
            compact('data', 'entitasList', 'akunLainList', 'adaHijriah', 'ringkasan',
                    'tanggalDari', 'tanggalSampai'));
    }

    /* =========================
     *  TARGET
     * ========================= */
    public function createTarget()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // 🔽 Hanya akun lain aktif ('Y')
        $akunLainList = AkunLain::where('aktif', 'Y')
            ->orderBy('kd_akun_lain')
            ->get();

        return view('target-realisasi-akun-lain.create-target',
            compact('entitasList', 'akunLainList'));
    }

    public function storeTarget(StoreTargetAkunLainRequest $request)
    {
        $validated = $request->validated();

        $tanggalList = $this->tree->rentangTanggal(
            $validated['tanggal_awal'], $validated['tanggal_akhir']
        );
        if (count($tanggalList) === 0) {
            throw ValidationException::withMessages(['tanggal_akhir' => 'Rentang tanggal tidak valid.']);
        }

        $perHari = $this->tree->distribusiNilai(
            $tanggalList, (float) $validated['nilai_target'], $validated['mode']
        );

        $sudahAda = TargetRealisasiAkunLain::where('kd_entitas', $validated['kd_entitas'])
            ->where('kd_akun_lain', $validated['kd_akun_lain'])
            ->whereIn('tanggal', $tanggalList)
            ->where('nilai_target', '>', 0)
            ->pluck('tanggal')
            ->map(fn($d) => $d instanceof \Carbon\Carbon ? $d->toDateString() : substr($d, 0, 10))
            ->unique()->values()->all();

        if (! empty($sudahAda)) {
            throw ValidationException::withMessages([
                'tanggal_awal' => 'Sudah ada target untuk tanggal: ' . implode(', ', $sudahAda)
                    . '. Hapus/ubah data lama terlebih dahulu.',
            ]);
        }

        DB::transaction(function () use ($validated, $perHari) {
            foreach ($perHari as $tgl => $nilai) {
                TargetRealisasiAkunLain::updateOrCreate(
                    [
                        'kd_entitas'   => $validated['kd_entitas'],
                        'kd_akun_lain' => $validated['kd_akun_lain'],
                        'tanggal'      => $tgl,
                    ],
                    [
                        'nilai_target' => $nilai,
                        'keterangan'   => $validated['keterangan'] ?? null,
                    ]
                );
            }
        });

        $jumlah    = count($perHari);
        $modeLabel = $validated['mode'] === 'bulanan' ? 'bulanan' : 'harian';
        $total     = $this->tree->bulatkan(array_sum($perHari));

        return redirect()->route('target-realisasi-akun-lain.index', ['tipe' => 'target'])
            ->with('success', "Target akun lain disimpan untuk {$jumlah} hari (mode {$modeLabel}). Total: "
                . number_format($total, 0, ',', '.') . '.');
    }

    /* =========================
     *  REALISASI
     * ========================= */
    public function createRealisasi()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // 🔽 Hanya akun lain aktif ('Y')
        $akunLainList = AkunLain::where('aktif', 'Y')
            ->orderBy('kd_akun_lain')
            ->get();

        $adaHijriah = KonversiTanggal::query()->exists();

        return view('target-realisasi-akun-lain.create-realisasi',
            compact('entitasList', 'akunLainList', 'adaHijriah'));
    }

    public function storeRealisasi(StoreRealisasiAkunLainRequest $request)
    {
        $validated = $request->validated();

        $tanggalList = $this->tree->rentangTanggal(
            $validated['tanggal_awal'], $validated['tanggal_akhir']
        );
        if (count($tanggalList) === 0) {
            throw ValidationException::withMessages(['tanggal_akhir' => 'Rentang tanggal tidak valid.']);
        }

        $nilaiPerTgl = $validated['nilai_per_tanggal'];

        $missing = [];
        foreach ($tanggalList as $tgl) {
            if (! array_key_exists($tgl, $nilaiPerTgl)) {
                $missing[] = $tgl;
            }
        }
        if (! empty($missing)) {
            throw ValidationException::withMessages([
                'nilai_per_tanggal' => 'Nilai realisasi belum diisi untuk tanggal: ' . implode(', ', $missing),
            ]);
        }

        $existing = TargetRealisasiAkunLain::where('kd_entitas', $validated['kd_entitas'])
            ->where('kd_akun_lain', $validated['kd_akun_lain'])
            ->whereIn('tanggal', $tanggalList)
            ->get()
            ->keyBy(fn($r) => $r->tanggal instanceof \Carbon\Carbon
                ? $r->tanggal->toDateString()
                : substr($r->tanggal, 0, 10));

        $tanpaTarget = [];
        foreach ($tanggalList as $tgl) {
            if (! isset($existing[$tgl]) || $existing[$tgl]->nilai_target <= 0) {
                $tanpaTarget[] = $tgl;
            }
        }
        if (! empty($tanpaTarget)) {
            throw ValidationException::withMessages([
                'tanggal_awal' => 'Belum ada target untuk tanggal: ' . implode(', ', $tanpaTarget)
                    . '. Input target terlebih dahulu.',
            ]);
        }

        $jumlah = 0;
        $skip   = [];
        $total  = 0;

        DB::transaction(function () use ($nilaiPerTgl, $existing, &$jumlah, &$skip, &$total) {
            foreach ($nilaiPerTgl as $tgl => $nilai) {
                $row = $existing[$tgl] ?? null;
                if (! $row) continue;

                $nilai = $this->tree->bulatkan((float) ($nilai ?? 0));

                if (! is_null($row->nilai_realisasi) && $row->nilai_realisasi > 0 && $nilai <= 0) {
                    $skip[] = $tgl;
                    continue;
                }

                $row->nilai_realisasi = $nilai;
                $row->save();

                $jumlah++;
                $total += $nilai;
            }
        });

        $total     = $this->tree->bulatkan($total);
        $modeLabel = $validated['mode'] === 'bulanan' ? 'bulanan' : 'harian';
        $msg       = "Realisasi akun lain disimpan untuk {$jumlah} hari (mode {$modeLabel}). Total: "
                    . number_format($total, 0, ',', '.') . '.';
        if (! empty($skip)) {
            $msg .= ' Dilewati (sudah ada realisasi): ' . implode(', ', $skip) . '.';
        }

        return redirect()->route('target-realisasi-akun-lain.index', [
            'tipe'         => 'realisasi',
            'kd_entitas'   => $validated['kd_entitas'],
            'kd_akun_lain' => $validated['kd_akun_lain'],
        ])->with('success', $msg);
    }

    /* =========================
     *  EDIT / UPDATE / DESTROY
     * ========================= */
    public function edit(TargetRealisasiAkunLain $targetRealisasiAkunLain)
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // 🔽 Akun aktif ('Y') + akun yang sedang dipakai baris ini (jika nonaktif)
        $akunLainList = AkunLain::where(function ($q) use ($targetRealisasiAkunLain) {
            $q->where('aktif', 'Y')
              ->orWhere('kd_akun_lain', $targetRealisasiAkunLain->kd_akun_lain);
        })
        ->orderBy('kd_akun_lain')
        ->get();

        $adaHijriah = KonversiTanggal::query()->exists();

        $hijriahLengkap = '';
        if ($adaHijriah && $targetRealisasiAkunLain->tanggal) {
            $row = KonversiTanggal::whereDate('tanggal', $targetRealisasiAkunLain->tanggal)->first();
            $hijriahLengkap = $row
                ? "{$row->hari_h} {$row->bulan_h} {$row->tahun_h} H ({$row->tanggal_h})"
                : 'Tidak ditemukan di tabel konversi';
        }

        return view('target-realisasi-akun-lain.edit',
            compact('targetRealisasiAkunLain', 'entitasList', 'akunLainList',
                    'adaHijriah', 'hijriahLengkap'));
    }

    public function update(UpdateTargetRealisasiAkunLainRequest $request,
                           TargetRealisasiAkunLain $targetRealisasiAkunLain)
    {
        $validated = $request->validated();

        $validated['nilai_target'] = isset($validated['nilai_target']) && $validated['nilai_target'] !== ''
            ? $this->tree->bulatkan((float) $validated['nilai_target'])
            : null;
        $validated['nilai_realisasi'] = isset($validated['nilai_realisasi']) && $validated['nilai_realisasi'] !== ''
            ? $this->tree->bulatkan((float) $validated['nilai_realisasi'])
            : null;

        $dup = TargetRealisasiAkunLain::where('kd_entitas', $validated['kd_entitas'])
            ->where('kd_akun_lain', $validated['kd_akun_lain'])
            ->where('tanggal', $validated['tanggal'])
            ->where('id', '!=', $targetRealisasiAkunLain->id)
            ->exists();
        if ($dup) {
            throw ValidationException::withMessages([
                'tanggal' => 'Kombinasi entitas + akun lain + tanggal sudah dipakai baris lain.',
            ]);
        }

        $targetRealisasiAkunLain->update($validated);

        return redirect()->route('target-realisasi-akun-lain.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(TargetRealisasiAkunLain $targetRealisasiAkunLain)
    {
        $targetRealisasiAkunLain->delete();
        return redirect()->route('target-realisasi-akun-lain.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    /* =========================
     *  API — untuk preview AJAX form realisasi
     * ========================= */
    /* =========================
    * API — untuk preview AJAX form realisasi
    * Route: GET /api/target-realisasi-akun-lain-range
    * ========================= */
    public function targetRealisasiAkunLainRange(Request $request)
    {
        $request->validate([
            'kd_entitas'    => ['required', 'exists:entitas,kd_entitas'],
            'kd_akun_lain'  => ['required', 'exists:akun_lain,kd_akun_lain'],
            'tanggal_awal'  => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        $tanggalList = $this->tree->rentangTanggal($request->tanggal_awal, $request->tanggal_akhir);
        $adaHijriah  = KonversiTanggal::query()->exists();

        $q = TargetRealisasiAkunLain::query()
            ->from('target_realisasi_akun_lain as tr')
            ->select([
                'tr.tanggal',
                'tr.nilai_target',
                'tr.nilai_realisasi',
            ])
            ->where('tr.kd_entitas', $request->kd_entitas)
            ->where('tr.kd_akun_lain', $request->kd_akun_lain)
            ->whereIn('tr.tanggal', $tanggalList);

        if ($adaHijriah) {
            $q->leftJoin('konversi_tanggal as kt', function ($join) {
                $join->on(DB::raw('DATE(kt.tanggal)'), '=', DB::raw('DATE(tr.tanggal)'));
            })
            ->addSelect([
                'kt.tanggal_h as tanggal_h',
                'kt.hari_h    as hari_h',
                'kt.bulan_h   as bulan_h',
                'kt.tahun_h   as tahun_h',
            ]);
        }

        $rows = $q->get()->keyBy(fn($r) => $r->tanggal instanceof \Carbon\Carbon
            ? $r->tanggal->toDateString()
            : substr($r->tanggal, 0, 10));

        $out = [];
        foreach ($tanggalList as $tgl) {
            $r = $rows[$tgl] ?? null;

            $hijriah = null;
            if ($adaHijriah && $r && !empty($r->tanggal_h)) {
                $hijriah = [
                    'tanggal_h' => $r->tanggal_h,
                    'hari_h'    => $r->hari_h,
                    'bulan_h'   => $r->bulan_h,
                    'tahun_h'   => $r->tahun_h,
                    'lengkap'   => "{$r->hari_h} {$r->bulan_h} {$r->tahun_h} H",
                ];
            }

            $out[] = [
                'tanggal'             => $tgl,
                'target'              => $r ? (float) $r->nilai_target : 0,
                'realisasi'           => $r ? (float) $r->nilai_realisasi : 0,
                'sudah_ada_realisasi' => $r && ! is_null($r->nilai_realisasi) && $r->nilai_realisasi > 0,
                'belum_ada_target'    => ! $r || $r->nilai_target <= 0,
                'hijriah'             => $hijriah,
            ];
        }

        return response()->json([
            'akun' => [
                'kd_akun_lain'   => $request->kd_akun_lain,
                'nama_akun_lain' => AkunLain::find($request->kd_akun_lain)->nama_akun_lain ?? '-',
            ],
            'ada_hijriah' => $adaHijriah,
            'jumlah_hari' => count($out),
            'rows'        => $out,
        ]);
    }
}