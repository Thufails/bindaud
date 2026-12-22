<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\TargetRealisasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnalisisService
{
    public function __construct(private AkunTreeService $tree) {}

    /**
     * Bangun semua data chart, terurut: induk → anak, per akun.
     *
     * @return array{
     *   charts: array<int, array{
     *     kd_akun: string,
     *     nama_akun: string,
     *     level: int,
     *     induk: ?string,
     *     group_akun: ?string,
     *     is_induk: bool,
     *     operasi: ?string,
     *     urutan: mixed,
     *     target: float,
     *     realisasi: float,
     *     gap: float,
     *     persen_capaian: float,
     *     detail_harian: array,
     *     detail_bulanan: array,
     *     anak: array,
     *   }>,
     *   ringkasan: array,
     * }
     */
    public function bangun(
        string $kdEntitas,
        string $tanggalAwal,
        string $tanggalAkhir
    ): array {
        $mulai = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

        // 1. Ambil semua baris target_realisasi dalam rentang
        $rows = $this->ambilRows($kdEntitas, $mulai, $akhir);

        // 2. Agregasi mentah per kd_akun
        $agregat = $this->agregasiMentah($rows);

        // 3. Bangun pohon akun lengkap (root → anak rekursif)
        $pohon = $this->tree->pohonAkun();

        // 4. Flatten pohon jadi daftar chart berurutan (induk dulu, lalu anak)
        $charts = $this->flattenPohonUntukChart($pohon, $agregat);

        // 5. Hitung ringkasan global (tanpa laba kotor, tanpa hardcode group)
        $ringkasan = $this->hitungRingkasan($charts);

        return compact('charts', 'ringkasan');
    }

    /* ============================================================
     *  AMBIL DATA
     * ============================================================ */
    private function ambilRows(string $kdEntitas, Carbon $mulai, Carbon $akhir): Collection
    {
        if ($kdEntitas === 'C0') {
            $anak = Entitas::where('induk', 'C0')
                ->pluck('kd_entitas')
                ->push('C0');

            return TargetRealisasi::whereIn('kd_entitas', $anak)
                ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
                ->get();
        }

        return TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
            ->get();
    }

    /* ============================================================
     *  AGREGASI MENTAH: kd_akun → { target, realisasi, harian, bulanan }
     * ============================================================ */
    private function agregasiMentah(Collection $rows): array
    {
        $hasil = [];
        foreach ($rows as $r) {
            $kd = $r->kd_akun;
            if (!isset($hasil[$kd])) {
                $hasil[$kd] = [
                    'target'    => 0.0,
                    'realisasi' => 0.0,
                    'harian'    => [],
                    'bulanan'   => [],
                ];
            }

            $t = (float) ($r->nilai_target ?? 0);
            $v = (float) ($r->nilai_realisasi ?? 0);

            $tgl = $r->tanggal instanceof Carbon
                ? $r->tanggal->toDateString()
                : substr((string) $r->tanggal, 0, 10);

            $bln = substr($tgl, 0, 7);

            $hasil[$kd]['target']    += $t;
            $hasil[$kd]['realisasi'] += $v;

            if (!isset($hasil[$kd]['harian'][$tgl])) {
                $hasil[$kd]['harian'][$tgl] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $hasil[$kd]['harian'][$tgl]['target']    += $t;
            $hasil[$kd]['harian'][$tgl]['realisasi'] += $v;

            if (!isset($hasil[$kd]['bulanan'][$bln])) {
                $hasil[$kd]['bulanan'][$bln] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $hasil[$kd]['bulanan'][$bln]['target']    += $t;
            $hasil[$kd]['bulanan'][$bln]['realisasi'] += $v;
        }

        return $hasil;
    }

    /* ============================================================
     *  FLATTEN POHON → DAFTAR CHART BERURUTAN
     *  Setiap akun (induk/anak) menghasilkan 1 entry chart.
     *  Data akun induk = jika ada baris target_realisasi untuk induk,
     *  pakai itu; jika tidak, rollup dari semua anak-cucu.
     * ============================================================ */
    private function flattenPohonUntukChart(
        array $pohon,
        array $agregat,
        int $level = 0,
        ?string $induk = null
    ): array {
        $hasil = [];

        foreach ($pohon as $node) {
            /** @var Akun $akun */
            $akun = $node['akun'];
            $anak = $node['anak'];

            // Hitung data agregat untuk akun ini
            $data = $this->hitungDataAkun($akun->kd_akun, $agregat, $anak);

            // Gabungkan data akun ini + rekap dari anak (rekursif)
            $hasil[] = [
                'kd_akun'         => $akun->kd_akun,
                'nama_akun'       => $akun->nama_akun,
                'level'           => $level,
                'induk'           => $induk,
                'group_akun'      => $akun->group_akun,
                'is_induk'        => count($anak) > 0,
                'operasi'         => $akun->operasi,
                'urutan'          => $akun->urutan,
                'target'          => $data['target'],
                'realisasi'       => $data['realisasi'],
                'gap'             => $data['realisasi'] - $data['target'],
                'persen_capaian'  => $data['target'] > 0
                    ? round(($data['realisasi'] / $data['target']) * 100, 2) : 0,
                'detail_harian'   => $data['harian'],
                'detail_bulanan'  => $data['bulanan'],
                'anak'            => array_map(
                    fn($n) => $n['akun']->kd_akun,
                    $anak
                ),
            ];

            // Rekursif: tambahkan chart semua anak
            if (!empty($anak)) {
                $anakCharts = $this->flattenPohonUntukChart(
                    $anak,
                    $agregat,
                    $level + 1,
                    $akun->kd_akun
                );
                foreach ($anakCharts as $c) {
                    $hasil[] = $c;
                }
            }
        }

        return $hasil;
    }

    /**
     * Hitung data (target, realisasi, harian, bulanan) untuk 1 akun.
     * - Jika akun punya baris target_realisasi sendiri → pakai itu.
     * - Jika tidak (misal akun induk tanpa input manual) → rollup dari anak.
     */
    private function hitungDataAkun(
        string $kdAkun,
        array $agregat,
        array $anakPohon
    ): array {
        // Jika ada data langsung untuk akun ini → pakai
        if (isset($agregat[$kdAkun])) {
            $row = $agregat[$kdAkun];
            return [
                'target'    => $row['target'],
                'realisasi' => $row['realisasi'],
                'harian'    => $this->sortKeys($row['harian']),
                'bulanan'   => $this->sortKeys($row['bulanan']),
            ];
        }

        // Jika tidak ada dan punya anak → rollup
        if (!empty($anakPohon)) {
            $target    = 0.0;
            $realisasi = 0.0;
            $harian    = [];
            $bulanan   = [];

            foreach ($anakPohon as $anakNode) {
                /** @var Akun $anakAkun */
                $anakAkun = $anakNode['akun'];
                $anakData = $this->hitungDataAkun(
                    $anakAkun->kd_akun,
                    $agregat,
                    $anakNode['anak']
                );

                // Terapkan operasi (+/-) akun anak terhadap induk
                $s = ($anakAkun->operasi === '-') ? -1 : 1;

                $target    += $s * $anakData['target'];
                $realisasi += $s * $anakData['realisasi'];

                foreach ($anakData['harian'] as $tgl => $d) {
                    if (!isset($harian[$tgl])) {
                        $harian[$tgl] = ['target' => 0.0, 'realisasi' => 0.0];
                    }
                    $harian[$tgl]['target']    += $s * $d['target'];
                    $harian[$tgl]['realisasi'] += $s * $d['realisasi'];
                }
                foreach ($anakData['bulanan'] as $bln => $d) {
                    if (!isset($bulanan[$bln])) {
                        $bulanan[$bln] = ['target' => 0.0, 'realisasi' => 0.0];
                    }
                    $bulanan[$bln]['target']    += $s * $d['target'];
                    $bulanan[$bln]['realisasi'] += $s * $d['realisasi'];
                }
            }

            return [
                'target'    => $target,
                'realisasi' => $realisasi,
                'harian'    => $this->sortKeys($harian),
                'bulanan'   => $this->sortKeys($bulanan),
            ];
        }

        // Tidak ada data & tidak punya anak → nol
        return [
            'target'    => 0.0,
            'realisasi' => 0.0,
            'harian'    => [],
            'bulanan'   => [],
        ];
    }

    private function sortKeys(array $arr): array
    {
        ksort($arr);
        return $arr;
    }

    /* ============================================================
     *  RINGKASAN GLOBAL — TANPA HARDC0DE & TANPA LABA KOTOR
     * ============================================================ */
    private function hitungRingkasan(array $charts): array
    {
        $targetAll      = 0.0;
        $realAll        = 0.0;
        $jumlahAkunRoot = 0;

        foreach ($charts as $c) {
            if ($c['level'] !== 0) continue;   // hanya root

            $targetAll += $c['target'];
            $realAll   += $c['realisasi'];
            $jumlahAkunRoot++;
        }

        return [
            'total_target'     => $targetAll,
            'total_realisasi'  => $realAll,
            'total_gap'        => $realAll - $targetAll,
            'persen_capaian'   => $targetAll > 0
                ? round(($realAll / $targetAll) * 100, 2) : 0,
            'jumlah_akun_root' => $jumlahAkunRoot,
        ];
    }
}