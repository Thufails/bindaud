<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\TargetRealisasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnalisisLanjutanService
{
    public function __construct(private AkunTreeService $tree) {}

    /**
     * Tren bulanan: target vs realisasi per bulan dalam rentang.
     * Return: ['labels' => [...], 'target' => [...], 'realisasi' => [...], 'capaian' => [...]]
     */
    public function trenBulanan(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $start = Carbon::parse($tglAwal)->startOfMonth();
        $end   = Carbon::parse($tglAkhir)->startOfMonth();

        $labels = [];
        $targetArr = [];
        $realisasiArr = [];
        $capaianArr = [];

        for ($m = $start->copy(); $m->lte($end); $m->addMonth()) {
            $bulanAwal  = $m->copy()->startOfMonth()->toDateString();
            $bulanAkhir = $m->copy()->endOfMonth()->toDateString();

            $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();
            $punyaData = TargetRealisasi::where('kd_entitas', $kdEntitas)
                ->whereBetween('tanggal', [$bulanAwal, $bulanAkhir])
                ->where('nilai_realisasi', '>', 0)
                ->exists();

            if ($punyaAnak && ! $punyaData) {
                $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $bulanAwal, $bulanAkhir);
            } else {
                $rollup = $this->tree->rollupRange($kdEntitas, $bulanAwal, $bulanAkhir);
            }

            $t = $rollup['00']['target']    ?? 0;
            $r = $rollup['00']['realisasi'] ?? 0;

            $labels[]       = $m->format('M Y');
            $targetArr[]    = $t;
            $realisasiArr[] = $r;
            $capaianArr[]   = $t > 0 ? round(($r / $t) * 100, 2) : null;
        }

        return [
            'labels'    => $labels,
            'target'    => $targetArr,
            'realisasi' => $realisasiArr,
            'capaian'   => $capaianArr,
        ];
    }

    /**
     * Perbandingan semua entitas leaf dalam 1 periode.
     */
    public function perbandinganEntitas(string $tglAwal, string $tglAkhir, ?string $kdInduk = null): array
    {
        // Ambil semua entitas leaf (yang tidak punya anak)
        $entitasLeaf = Entitas::whereNotIn('kd_entitas', function ($q) {
            $q->select('induk')->from('entitas')->whereNotNull('induk');
        })->orderBy('kd_entitas')->get();

        // Filter by induk jika ada
        if ($kdInduk) {
            $entitasLeaf = $entitasLeaf->filter(fn($e) => $e->induk === $kdInduk);
        }

        $hasil = [];
        foreach ($entitasLeaf as $e) {
            $rollup = $this->tree->rollupRange($e->kd_entitas, $tglAwal, $tglAkhir);
            $t = $rollup['00']['target']    ?? 0;
            $r = $rollup['00']['realisasi'] ?? 0;

            // Skip entitas tanpa data
            if ($t == 0 && $r == 0) continue;

            $hasil[] = [
                'kd_entitas'   => $e->kd_entitas,
                'nama_entitas' => $e->nama_entitas,
                'target'       => $t,
                'realisasi'    => $r,
                'capaian'      => $t > 0 ? round(($r / $t) * 100, 2) : null,
            ];
        }

        // Sort by capaian desc
        usort($hasil, fn($a, $b) => ($b['capaian'] ?? -1) <=> ($a['capaian'] ?? -1));

        return $hasil;
    }

    /**
     * Analisis per akun: tren + kontribusi.
     */
    public function perAkun(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();
        $punyaData = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->exists();

        if ($punyaAnak && ! $punyaData) {
            $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tglAwal, $tglAkhir);
        } else {
            $rollup = $this->tree->rollupRange($kdEntitas, $tglAwal, $tglAkhir);
        }

        $semuaAkun = Akun::all()->keyBy('kd_akun');
        $terurut = $this->tree->semuaAkunTerurut();

        $totalRealisasi = 0;
        foreach ($terurut as $a) {
            if ($a->induk === null) {
                $totalRealisasi += abs($rollup[$a->kd_akun]['realisasi'] ?? 0);
            }
        }

        $hasil = [];
        foreach ($terurut as $a) {
            // Hanya akun root yang berkontribusi langsung
            if ($a->induk !== null) continue;

            $t = $rollup[$a->kd_akun]['target']    ?? 0;
            $r = $rollup[$a->kd_akun]['realisasi'] ?? 0;
            $kontribusi = $totalRealisasi > 0 ? round((abs($r) / $totalRealisasi) * 100, 2) : 0;

            $hasil[] = [
                'kd_akun'      => $a->kd_akun,
                'nama_akun'    => $a->nama_akun,
                'group'        => $a->group_akun ?: $a->nama_akun,
                'target'       => $t,
                'realisasi'    => $r,
                'capaian'      => $t != 0 ? round(($r / $t) * 100, 2) : null,
                'kontribusi'   => $kontribusi,
            ];
        }

        return $hasil;
    }

    /**
     * Deteksi anomali: cari tanggal dengan nilai > 2.5 std dev dari rata-rata.
     * Return: array dengan nama akun.
     */
    public function deteksiAnomali(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $rows = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->get(['tanggal', 'kd_akun', 'nilai_realisasi']);

        if ($rows->isEmpty()) return [];

        // 🔽 Ambil nama akun sekali (hindari N+1 query)
        $namaAkunMap = Akun::pluck('nama_akun', 'kd_akun')->toArray();

        $nilaiArr = $rows->pluck('nilai_realisasi')->map(fn($v) => (float) $v)->all();
        $rata2 = array_sum($nilaiArr) / count($nilaiArr);
        $stdDev = $this->stdDev($nilaiArr, $rata2);

        $hasil = [];
        foreach ($rows as $r) {
            $nilai = (float) $r->nilai_realisasi;
            $zScore = $stdDev > 0 ? ($nilai - $rata2) / $stdDev : 0;

            if (abs($zScore) > 2.5) {
                $hasil[] = [
                    'tanggal'       => $r->tanggal instanceof \Carbon\Carbon
                        ? $r->tanggal->toDateString()
                        : substr($r->tanggal, 0, 10),
                    'kd_akun'       => $r->kd_akun,
                    'nama_akun'     => $namaAkunMap[$r->kd_akun] ?? $r->kd_akun,   // 🔽 baru
                    'nilai'         => $nilai,
                    'rata_rata'     => $rata2,
                    'z_score'       => round($zScore, 2),
                    'tipe'          => $zScore > 0 ? 'lonjakan' : 'penurunan',
                ];
            }
        }

        // Sort by |z_score| desc
        usort($hasil, fn($a, $b) => abs($b['z_score']) <=> abs($a['z_score']));

        return array_slice($hasil, 0, 50);
    }

    /**
     * Proyeksi akhir bulan: berdasarkan realisasi harian rata-rata.
     */
    public function proyeksiAkhirBulan(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $today = now()->toDateString();
        $tglAkhir = $tglAkhir > $today ? $today : $tglAkhir;

        $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();
        $punyaData = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->exists();

        if ($punyaAnak && ! $punyaData) {
            $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tglAwal, $tglAkhir);
        } else {
            $rollup = $this->tree->rollupRange($kdEntitas, $tglAwal, $tglAkhir);
        }

        $target = $rollup['00']['target']    ?? 0;
        $realisasi = $rollup['00']['realisasi'] ?? 0;

        // Hitung hari berjalan & sisa hari
        $start = Carbon::parse($tglAwal);
        $end = Carbon::parse($tglAkhir);
        $hariBerjalan = $start->diffInDays($end) + 1;

        $endOfMonth = Carbon::parse($tglAkhir)->endOfMonth();
        $sisaHari = $end->diffInDays($endOfMonth);

        $rataHarian = $hariBerjalan > 0 ? $realisasi / $hariBerjalan : 0;
        $proyeksi = $realisasi + ($rataHarian * $sisaHari);

        $capaian = $target > 0 ? round(($proyeksi / $target) * 100, 2) : null;
        $perluPerHari = ($target > $realisasi && $sisaHari > 0)
            ? ($target - $realisasi) / $sisaHari
            : 0;

        return [
            'target'         => $target,
            'realisasi'      => $realisasi,
            'proyeksi'       => round($proyeksi, 2),
            'capaian'        => $capaian,
            'hari_berjalan'  => $hariBerjalan,
            'sisa_hari'      => $sisaHari,
            'rata_harian'    => round($rataHarian, 2),
            'perlu_per_hari' => round($perluPerHari, 2),
            'status'         => $capaian !== null
                ? ($capaian >= 100 ? 'on_track' : ($capaian >= 80 ? 'warning' : 'critical'))
                : 'unknown',
        ];
    }

    /**
     * Heatmap: capaian per entitas × bulan.
     */
    /**
     * Heatmap: capaian per entitas × bulan — OPTIMASI.
     * Hanya 2 query: 1 untuk akun, 1 untuk target_realisasi.
     */
    public function heatmapEntitasBulan(string $tglAwal, string $tglAkhir): array
    {
        $start = Carbon::parse($tglAwal)->startOfMonth();
        $end   = Carbon::parse($tglAkhir)->startOfMonth();

        $bulanList = [];
        for ($m = $start->copy(); $m->lte($end); $m->addMonth()) {
            $bulanList[] = $m->format('Y-m');
        }

        // 1. Ambil semua entitas leaf
        $entitasLeaf = Entitas::whereNotIn('kd_entitas', function ($q) {
            $q->select('induk')->from('entitas')->whereNotNull('induk');
        })->orderBy('kd_entitas')->get(['kd_entitas', 'nama_entitas']);

        if ($entitasLeaf->isEmpty()) {
            return ['bulan' => $bulanList, 'entitas' => []];
        }

        $kdEntitasList = $entitasLeaf->pluck('kd_entitas')->all();

        // 2. Ambil semua akun sekali
        $semuaAkun = Akun::all()->keyBy('kd_akun');

        // 3. Ambil semua target_realisasi dalam rentang — 1 QUERY
        $allRows = TargetRealisasi::whereIn('kd_entitas', $kdEntitasList)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->get(['kd_entitas', 'kd_akun', 'tanggal', 'nilai_target', 'nilai_realisasi']);

        // 4. Kelompokkan per entitas × bulan × akun
        $data = [];  // $data[kd_entitas][bulan][kd_akun] = ['target' => ..., 'realisasi' => ...]
        foreach ($allRows as $r) {
            $tgl = $r->tanggal instanceof \Carbon\Carbon
                ? $r->tanggal->format('Y-m')
                : substr($r->tanggal, 0, 7);

            $kdEnt = $r->kd_entitas;
            $kdAkun = $r->kd_akun;

            if (! isset($data[$kdEnt][$tgl][$kdAkun])) {
                $data[$kdEnt][$tgl][$kdAkun] = ['target' => 0.0, 'realisasi' => 0.0];
            }

            $data[$kdEnt][$tgl][$kdAkun]['target']    += (float) $r->nilai_target;
            $data[$kdEnt][$tgl][$kdAkun]['realisasi'] += (float) $r->nilai_realisasi;
        }

        // 5. Hitung rollup per entitas × bulan di PHP (tanpa query)
        $hasil = [];
        foreach ($entitasLeaf as $e) {
            $row = [
                'kd_entitas'   => $e->kd_entitas,
                'nama_entitas' => $e->nama_entitas,
                'bulan'        => [],
            ];

            $adaData = false;

            foreach ($bulanList as $bulan) {
                $inputTarget    = [];
                $inputRealisasi = [];

                if (isset($data[$e->kd_entitas][$bulan])) {
                    foreach ($data[$e->kd_entitas][$bulan] as $kdAkun => $pair) {
                        $inputTarget[$kdAkun]    = $pair['target'];
                        $inputRealisasi[$kdAkun] = $pair['realisasi'];
                    }
                    $adaData = true;
                }

                // Hitung rollup di PHP (tanpa query)
                $rollup = $this->hitungRollupDariData($semuaAkun, $inputTarget, $inputRealisasi);

                $t = $rollup['00']['target']    ?? 0;
                $r = $rollup['00']['realisasi'] ?? 0;

                $row['bulan'][$bulan] = [
                    'target'    => $t,
                    'realisasi' => $r,
                    'capaian'   => $t > 0 ? round(($r / $t) * 100, 2) : null,
                ];
            }

            if ($adaData) {
                $hasil[] = $row;
            }
        }

        return [
            'bulan'   => $bulanList,
            'entitas' => $hasil,
        ];
    }

    /**
     * Hitung rollup dari input mentah — versi ringan tanpa query.
     * Sama seperti AkunTreeService::rollupDariInput(), tapi mandiri.
     */
    private function hitungRollupDariData(Collection $semuaAkun, array $inputTarget, array $inputRealisasi): array
    {
        $cacheT = [];
        $cacheR = [];

        $hitung = function (string $kdAkun, array $input, array &$cache) use (&$hitung, $semuaAkun): float {
            if (array_key_exists($kdAkun, $cache)) return $cache[$kdAkun];

            $akun = $semuaAkun[$kdAkun] ?? null;
            if (! $akun) return $cache[$kdAkun] = 0.0;

            $anak = $semuaAkun->where('induk', $kdAkun)->where('aktif', 'Y');

            if ($anak->isEmpty()) {
                $val = ($akun->aktif === 'Y') ? (float) ($input[$kdAkun] ?? 0) : 0.0;
            } else {
                $val = 0.0;
                foreach ($anak as $a) {
                    $tanda = ($a->operasi === '-') ? -1 : 1;
                    $val += $tanda * $hitung($a->kd_akun, $input, $cache);
                }
            }

            return $cache[$kdAkun] = $val;
        };

        foreach ($semuaAkun->keys() as $kd) {
            $hitung($kd, $inputTarget, $cacheT);
            $hitung($kd, $inputRealisasi, $cacheR);
        }

        $hasil = [];
        foreach ($semuaAkun->keys() as $kd) {
            $hasil[$kd] = [
                'target'    => $cacheT[$kd] ?? 0,
                'realisasi' => $cacheR[$kd] ?? 0,
            ];
        }

        return $hasil;
    }

    private function stdDev(array $arr, float $mean): float
    {
        $sum = 0;
        foreach ($arr as $v) {
            $sum += pow($v - $mean, 2);
        }
        return sqrt($sum / count($arr));
    }

    /**
     * Analisis MoM (Month-over-Month) & YoY (Year-over-Year).
     * Return: array dengan growth per bulan.
     */
    public function momYoy(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $start = Carbon::parse($tglAwal)->startOfMonth();
        $end   = Carbon::parse($tglAkhir)->startOfMonth();

        $labels = [];
        $targetArr = [];
        $realisasiArr = [];
        $capaianArr = [];
        $momArr = [];
        $yoyArr = [];

        // Simpan data per bulan untuk lookup YoY
        $dataPerBulan = [];

        for ($m = $start->copy(); $m->lte($end); $m->addMonth()) {
            $bulanAwal  = $m->copy()->startOfMonth()->toDateString();
            $bulanAkhir = $m->copy()->endOfMonth()->toDateString();

            $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();
            $punyaData = TargetRealisasi::where('kd_entitas', $kdEntitas)
                ->whereBetween('tanggal', [$bulanAwal, $bulanAkhir])
                ->where('nilai_realisasi', '>', 0)
                ->exists();

            if ($punyaAnak && ! $punyaData) {
                $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $bulanAwal, $bulanAkhir);
            } else {
                $rollup = $this->tree->rollupRange($kdEntitas, $bulanAwal, $bulanAkhir);
            }

            $t = $rollup['00']['target']    ?? 0;
            $r = $rollup['00']['realisasi'] ?? 0;

            $key = $m->format('Y-m');
            $dataPerBulan[$key] = ['target' => $t, 'realisasi' => $r];

            $labels[]       = $m->format('M Y');
            $targetArr[]    = $t;
            $realisasiArr[] = $r;
            $capaianArr[]   = $t > 0 ? round(($r / $t) * 100, 2) : null;
        }

        // Hitung MoM & YoY
        foreach ($labels as $i => $label) {
            $bulan = $start->copy()->addMonths($i);
            $key = $bulan->format('Y-m');

            // MoM: bandingkan dengan bulan lalu
            $bulanLaluKey = $bulan->copy()->subMonth()->format('Y-m');
            if (isset($dataPerBulan[$bulanLaluKey]) && $dataPerBulan[$bulanLaluKey]['realisasi'] > 0) {
                $prev = $dataPerBulan[$bulanLaluKey]['realisasi'];
                $curr = $dataPerBulan[$key]['realisasi'];
                $momArr[] = round((($curr - $prev) / $prev) * 100, 2);
            } else {
                $momArr[] = null;
            }

            // YoY: bandingkan dengan bulan sama tahun lalu
            $bulanTahunLaluKey = $bulan->copy()->subYear()->format('Y-m');
            if (isset($dataPerBulan[$bulanTahunLaluKey]) && $dataPerBulan[$bulanTahunLaluKey]['realisasi'] > 0) {
                $prev = $dataPerBulan[$bulanTahunLaluKey]['realisasi'];
                $curr = $dataPerBulan[$key]['realisasi'];
                $yoyArr[] = round((($curr - $prev) / $prev) * 100, 2);
            } else {
                $yoyArr[] = null;
            }
        }

        return [
            'labels'    => $labels,
            'target'    => $targetArr,
            'realisasi' => $realisasiArr,
            'capaian'   => $capaianArr,
            'mom'       => $momArr,
            'yoy'       => $yoyArr,
        ];
    }

    /**
     * Drill-down per akun: hierarki akun dengan rollup.
     * Return: array tree dengan level, nilai, persentase.
     */
    public function drillDownAkun(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();
        $punyaData = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->exists();

        if ($punyaAnak && ! $punyaData) {
            $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tglAwal, $tglAkhir);
        } else {
            $rollup = $this->tree->rollupRange($kdEntitas, $tglAwal, $tglAkhir);
        }

        $semuaAkun = Akun::all()->keyBy('kd_akun');
        $terurut = $this->tree->semuaAkunTerurut();

        // Total realisasi root (untuk persentase kontribusi)
        $totalRealisasiRoot = 0;
        foreach ($terurut as $a) {
            if ($a->induk === null) {
                $totalRealisasiRoot += abs($rollup[$a->kd_akun]['realisasi'] ?? 0);
            }
        }

        $hasil = [];
        foreach ($terurut as $a) {
            // Hitung level indentasi
            $level = 0;
            $induk = $a->induk;
            while ($induk) {
                $level++;
                $induk = $semuaAkun[$induk]->induk ?? null;
            }

            $t = $rollup[$a->kd_akun]['target']    ?? 0;
            $r = $rollup[$a->kd_akun]['realisasi'] ?? 0;

            // Kontribusi: untuk root, hitung dari total root
            $kontribusi = null;
            if ($a->induk === null && $totalRealisasiRoot > 0) {
                $kontribusi = round((abs($r) / $totalRealisasiRoot) * 100, 2);
            }

            $hasil[] = [
                'kd_akun'       => $a->kd_akun,
                'nama_akun'     => $a->nama_akun,
                'induk'         => $a->induk,
                'level'         => $level,
                'is_root'       => $a->induk === null,
                'operasi'       => $a->operasi,
                'group'         => $a->group_akun,
                'target'        => $t,
                'realisasi'     => $r,
                'capaian'       => $t != 0 ? round(($r / $t) * 100, 2) : null,
                'kontribusi'    => $kontribusi,
            ];
        }

        return $hasil;
    }
}