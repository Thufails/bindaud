<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\KonversiTanggal;
use App\Models\TargetRealisasi;
use App\Services\HijriahService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TargetRealisasiController extends Controller
{
    /* ============================================================
     * INDEX
     * ============================================================ */
    public function index(Request $request)
    {
        $adaHijriah = KonversiTanggal::query()->exists();

        // 🔽 Default tahun berjalan jika filter tanggal kosong
        $tahunIni     = now()->year;
        $tanggalDari  = $request->filled('tanggal_dari')
            ? $request->tanggal_dari
            : "{$tahunIni}-01-01";
        $tanggalSampai = $request->filled('tanggal_sampai')
            ? $request->tanggal_sampai
            : "{$tahunIni}-12-31";

        // 🔽 Grup entitas (induk + semua anak-cucu)
        $entitasIds = [];
        if ($request->filled('kd_entitas')) {
            $entitasIds = Entitas::getGroupIds($request->kd_entitas);
        }

        // Base query
        $baseQuery = TargetRealisasi::query()
            ->from('target_realisasi as tr')
            ->when(!empty($entitasIds), fn($q) =>
                $q->whereIn('tr.kd_entitas', $entitasIds))
            ->when($request->filled('kd_akun'), fn($q) =>
                $q->where('tr.kd_akun', $request->kd_akun))
            ->when($request->filled('tipe'), function ($q) use ($request) {
                if ($request->tipe === 'target') {
                    $q->whereNotNull('tr.nilai_target');
                } elseif ($request->tipe === 'realisasi') {
                    $q->whereNotNull('tr.nilai_realisasi');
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
            ->leftJoin('akun as a', 'a.kd_akun', '=', 'tr.kd_akun')
            ->select([
                'tr.id',
                'tr.kd_entitas',
                'tr.kd_akun',
                'tr.tanggal',
                'tr.nilai_target',
                'tr.nilai_realisasi',
                'tr.keterangan',
                'e.nama_entitas',
                'a.nama_akun',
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

        $data = $query->orderBy('tr.tanggal', 'desc')->paginate(30)->withQueryString();

        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $akunList    = Akun::orderBy('kd_akun')->get();

        // 🔽 Kirim juga ke view agar input tanggal terisi default
        return view('target-realisasi.index', compact(
            'data', 'adaHijriah', 'entitasList', 'akunList', 'ringkasan',
            'tanggalDari', 'tanggalSampai'
        ));
    }

    /* ============================================================
     * TARGET — Create / Store
     * ============================================================ */
    public function createTarget()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // 🔽 Hanya akun aktif (aktif = 'Y')
        $akunList = Akun::where('aktif', 'Y')
            ->orderBy('kd_akun')
            ->get();

        $adaHijriah = KonversiTanggal::query()->exists();

        return view('target-realisasi.create-target', compact(
            'entitasList', 'akunList', 'adaHijriah'
        ));
    }

    public function storeTarget(Request $request)
    {
        $validated = $request->validate([
            'kd_entitas'   => 'required|exists:entitas,kd_entitas',
            'kd_akun'      => [
                'required',
                Rule::exists('akun', 'kd_akun')->where('aktif', 'Y'),
            ],
            'tanggal_awal' => 'required|date',
            'tanggal_akhir'=> 'required|date|after_or_equal:tanggal_awal',
            'mode'         => 'required|in:harian,bulanan',
            'nilai_target' => 'required|numeric|min:0',
            'keterangan'   => 'nullable|string|max:500',
        ]);

        $awal  = Carbon::parse($validated['tanggal_awal']);
        $akhir = Carbon::parse($validated['tanggal_akhir']);
        $mode  = $validated['mode'];
        $total = (float) $validated['nilai_target'];

        $jumlahHari = $awal->diffInDays($akhir) + 1;
        $distribusi = $this->hitungDistribusi($total, $jumlahHari, $mode);

        DB::transaction(function () use ($validated, $awal, $akhir, $distribusi) {
            $tgl = $awal->copy();
            $idx = 0;

            while ($tgl->lte($akhir)) {
                $nilai = $distribusi[$idx] ?? 0;

                $existing = TargetRealisasi::where('kd_entitas', $validated['kd_entitas'])
                    ->where('kd_akun', $validated['kd_akun'])
                    ->whereDate('tanggal', $tgl->toDateString())
                    ->first();

                if ($existing) {
                    $existing->update([
                        'nilai_target' => $nilai,
                        'keterangan'   => $validated['keterangan'] ?? $existing->keterangan,
                    ]);
                } else {
                    TargetRealisasi::create([
                        'kd_entitas'   => $validated['kd_entitas'],
                        'kd_akun'      => $validated['kd_akun'],
                        'tanggal'      => $tgl->toDateString(),
                        'nilai_target' => $nilai,
                        'keterangan'   => $validated['keterangan'] ?? null,
                    ]);
                }

                $tgl->addDay();
                $idx++;
            }
        });

        return redirect()->route('target-realisasi.index')
            ->with('success', "Target berhasil disimpan untuk {$jumlahHari} hari ({$mode}).");
    }

    /* ============================================================
     * REALISASI — Create / Store
     * ============================================================ */
    public function createRealisasi()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // 🔽 Hanya akun aktif (aktif = 'Y')
        $akunList = Akun::where('aktif', 'Y')
            ->orderBy('kd_akun')
            ->get();

        $adaHijriah = KonversiTanggal::query()->exists();

        return view('target-realisasi.create-realisasi', compact(
            'entitasList', 'akunList', 'adaHijriah'
        ));
    }

    public function storeRealisasi(Request $request)
    {
        $validated = $request->validate([
            'kd_entitas'          => 'required|exists:entitas,kd_entitas',
            'kd_akun'             => [
                'required',
                Rule::exists('akun', 'kd_akun')->where('aktif', 'Y'),
            ],
            'tanggal_awal'        => 'required|date',
            'tanggal_akhir'       => 'required|date|after_or_equal:tanggal_awal',
            'mode'                => 'required|in:harian,bulanan',
            'nilai_realisasi'     => 'required|numeric|min:0',
            'nilai_per_tanggal'   => 'required|array',
            'nilai_per_tanggal.*' => 'numeric|min:0',
        ]);

        $awal  = Carbon::parse($validated['tanggal_awal']);
        $akhir = Carbon::parse($validated['tanggal_akhir']);

        DB::transaction(function () use ($validated, $awal, $akhir) {
            $tgl = $awal->copy();

            while ($tgl->lte($akhir)) {
                $tglStr = $tgl->toDateString();
                $nilai  = isset($validated['nilai_per_tanggal'][$tglStr])
                    ? (float) $validated['nilai_per_tanggal'][$tglStr]
                    : 0.0;

                $existing = TargetRealisasi::where('kd_entitas', $validated['kd_entitas'])
                    ->where('kd_akun', $validated['kd_akun'])
                    ->whereDate('tanggal', $tglStr)
                    ->first();

                if ($existing) {
                    $existing->update(['nilai_realisasi' => $nilai]);
                } else {
                    TargetRealisasi::create([
                        'kd_entitas'      => $validated['kd_entitas'],
                        'kd_akun'         => $validated['kd_akun'],
                        'tanggal'         => $tglStr,
                        'nilai_realisasi' => $nilai,
                    ]);
                }

                $tgl->addDay();
            }
        });

        $jumlahHari = $awal->diffInDays($akhir) + 1;

        return redirect()->route('target-realisasi.index')
            ->with('success', "Realisasi berhasil disimpan untuk {$jumlahHari} hari.");
    }

    /* ============================================================
     * EDIT / UPDATE
     * ============================================================ */
    public function edit($id)
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $adaHijriah  = KonversiTanggal::query()->exists();

        $query = TargetRealisasi::query()
            ->from('target_realisasi as tr')
            ->leftJoin('entitas as e', 'e.kd_entitas', '=', 'tr.kd_entitas')
            ->leftJoin('akun as a', 'a.kd_akun', '=', 'tr.kd_akun')
            ->select([
                'tr.id',
                'tr.kd_entitas',
                'tr.kd_akun',
                'tr.tanggal',
                'tr.nilai_target',
                'tr.nilai_realisasi',
                'tr.keterangan',
                'e.nama_entitas',
                'a.nama_akun',
            ])
            ->where('tr.id', $id);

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

        $targetRealisasi = $query->firstOrFail();

        // 🔽 Akun aktif ('Y') + akun yang sedang dipakai baris ini (jika nonaktif)
        $akunList = Akun::where(function ($q) use ($targetRealisasi) {
            $q->where('aktif', 'Y')
              ->orWhere('kd_akun', $targetRealisasi->kd_akun);
        })
        ->orderBy('kd_akun')
        ->get();

        $hijriahLengkap = '';
        if ($adaHijriah) {
            if (!empty($targetRealisasi->tanggal_h)) {
                $hijriahLengkap = "{$targetRealisasi->hari_h} {$targetRealisasi->bulan_h} "
                    . "{$targetRealisasi->tahun_h} H ({$targetRealisasi->tanggal_h})";
            } else {
                $hijriahLengkap = 'Tidak ditemukan di tabel konversi';
            }
        }

        return view('target-realisasi.edit', compact(
            'targetRealisasi', 'entitasList', 'akunList',
            'adaHijriah', 'hijriahLengkap'
        ));
    }

    public function update(Request $request, $id)
    {
        $targetRealisasi = TargetRealisasi::findOrFail($id);

        $validated = $request->validate([
            'kd_entitas'      => 'required|exists:entitas,kd_entitas',
            'kd_akun'         => [
                'required',
                // Saat update: akun aktif ('Y') ATAU akun yang sekarang (data lama)
                Rule::exists('akun', 'kd_akun')->where(function ($q) use ($targetRealisasi) {
                    $q->where('aktif', 'Y')
                      ->orWhere('kd_akun', $targetRealisasi->kd_akun);
                }),
            ],
            'tanggal'         => 'required|date',
            'nilai_target'    => 'nullable|numeric|min:0',
            'nilai_realisasi' => 'nullable|numeric|min:0',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        $targetRealisasi->update($validated);

        return redirect()->route('target-realisasi.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /* ============================================================
     * DELETE
     * ============================================================ */
    public function destroy($id)
    {
        TargetRealisasi::findOrFail($id)->delete();

        return redirect()->route('target-realisasi.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    /* ============================================================
     * API — Range
     * ============================================================ */
    /* ============================================================
    * API — Range Target + Realisasi (untuk preview form realisasi)
    * Route: GET /api/target-realisasi-range
    * ============================================================ */
    public function targetRealisasiRange(Request $request)
    {
        $request->validate([
            'kd_entitas'    => 'required|string',
            'kd_akun'       => 'required|string',
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $awal  = Carbon::parse($request->tanggal_awal);
        $akhir = Carbon::parse($request->tanggal_akhir);

        $akun = Akun::where('kd_akun', $request->kd_akun)->first();
        if (!$akun) {
            return response()->json(['message' => 'Akun tidak ditemukan'], 404);
        }

        $adaHijriah = KonversiTanggal::query()->exists();

        $q = TargetRealisasi::query()
            ->from('target_realisasi as tr')
            ->select([
                'tr.tanggal',
                'tr.nilai_target',
                'tr.nilai_realisasi',
            ])
            ->where('tr.kd_entitas', $request->kd_entitas)
            ->where('tr.kd_akun', $request->kd_akun)
            ->whereBetween('tr.tanggal', [
                $awal->toDateString(),
                $akhir->toDateString(),
            ]);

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

        $records = $q->get()->keyBy(function ($r) {
            return Carbon::parse($r->tanggal)->toDateString();
        });

        $rows = [];
        $tgl  = $awal->copy();
        while ($tgl->lte($akhir)) {
            $tglStr = $tgl->toDateString();
            $rec    = $records->get($tglStr);

            $target    = $rec ? (float) ($rec->nilai_target ?? 0) : 0;
            $realisasi = $rec ? (float) ($rec->nilai_realisasi ?? 0) : 0;
            $sudahAda  = $rec && !is_null($rec->nilai_realisasi);

            $hijriah = null;
            if ($adaHijriah && $rec && !empty($rec->tanggal_h)) {
                $hijriah = [
                    'tanggal_h' => $rec->tanggal_h,
                    'hari_h'    => $rec->hari_h,
                    'bulan_h'   => $rec->bulan_h,
                    'tahun_h'   => $rec->tahun_h,
                    'lengkap'   => "{$rec->hari_h} {$rec->bulan_h} {$rec->tahun_h} H",
                ];
            }

            $rows[] = [
                'tanggal'             => $tglStr,
                'target'              => $target,
                'realisasi'           => $realisasi,
                'sudah_ada_realisasi' => $sudahAda,
                'hijriah'             => $hijriah,
            ];

            $tgl->addDay();
        }

        return response()->json([
            'akun' => [
                'kd_akun'   => $akun->kd_akun,
                'nama_akun' => $akun->nama_akun,
            ],
            'ada_hijriah' => $adaHijriah,
            'jumlah_hari' => count($rows),
            'rows'        => $rows,
        ]);
    }

    /* ============================================================
     * HELPER — Distribusi
     * ============================================================ */
    private function hitungDistribusi(
        float $total,
        int $jumlahHari,
        string $mode,
        int $decimals = 2
    ): array {
        if ($jumlahHari <= 0) return [];

        $bulatkan = fn($n) => round($n, $decimals);
        $hasil = [];

        if ($mode === 'bulanan') {
            $perHari  = $bulatkan($total / $jumlahHari);
            $subtotal = $bulatkan($perHari * ($jumlahHari - 1));
            $sisa     = $bulatkan($total - $subtotal);

            for ($i = 0; $i < $jumlahHari; $i++) {
                $hasil[] = ($i === $jumlahHari - 1) ? $sisa : $perHari;
            }
        } else {
            $perHari = $bulatkan($total);
            for ($i = 0; $i < $jumlahHari; $i++) {
                $hasil[] = $perHari;
            }
        }

        return $hasil;
    }
}