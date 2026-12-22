<?php
// app/Services/GrafikService.php

namespace App\Services;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\SettingGrafik;
use App\Models\TargetRealisasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GrafikService
{
    public function __construct(private AkunTreeService $tree) {}

    /**
     * Bangun semua grafik berdasarkan setting aktif.
     *
     * @return array<int, array{
     *   setting: SettingGrafik,
     *   jenis_grafik: string,
     *   judul: string,
     *   data: array,
     * }>
     */
    public function bangunSemua(
        string $kdEntitas,
        string $tanggalAwal,
        string $tanggalAkhir
    ): array {
        $settings = SettingGrafik::aktif()->terurut()->get();
        $mulai    = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir    = Carbon::parse($tanggalAkhir)->endOfDay();

        $rows = $this->ambilRows($kdEntitas, $mulai, $akhir);

        $hasil = [];
        foreach ($settings as $s) {
            $data = $this->bangunSatu($s, $rows, $kdEntitas, $mulai, $akhir);
            if ($data === null) continue;   // skip jika tidak ada data

            $hasil[] = [
                'setting'      => $s,
                'jenis_grafik' => $s->jenis_grafik,
                'judul'        => $s->judul,
                'data'         => $data,
            ];
        }

        return $hasil;
    }

    private function ambilRows(string $kdEntitas, Carbon $mulai, Carbon $akhir): Collection
    {
        if ($kdEntitas === 'C0') {
            $anak = Entitas::where('induk', 'C0')->pluck('kd_entitas')->push('C0');
            return TargetRealisasi::whereIn('kd_entitas', $anak)
                ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
                ->get();
        }
        return TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
            ->get();
    }

    /* ============================================================
     *  DISPATCHER: pilih method sesuai jenis_grafik
     * ============================================================ */
    private function bangunSatu(
        SettingGrafik $s,
        Collection $rows,
        string $kdEntitas,
        Carbon $mulai,
        Carbon $akhir
    ): ?array {
        return match ($s->jenis_grafik) {
            'timeseries_target_realisasi' => $this->timeseries($s, $rows),
            'bar_perbandingan_entitas'     => $this->barPerEntitas($s, $mulai, $akhir),
            'bar_perbandingan_akun'        => $this->barPerAkun($s, $rows),
            'pie_proporsi_akun'            => $this->pieProporsiAkun($s, $rows),
            'pie_proporsi_entitas'         => $this->pieProporsiEntitas($s, $mulai, $akhir),
            'mingguan_target_realisasi'    => $this->mingguan($s, $rows),
            'bulanan_target_realisasi'     => $this->bulanan($s, $rows),
            'tahunan_target_realisasi'     => $this->tahunan($s, $rows),
            'line_capaian_persen'          => $this->lineCapaian($s, $rows),
            'stacked_bar_group'            => $this->stackedBarGroup($s, $rows),
            'top_n_akun'                   => $this->topNAkun($s, $rows),
            'gap_akun'                     => $this->gapAkun($s, $rows),
            'konsolidasi_entitas'          => $this->konsolidasiEntitas($s, $mulai, $akhir),
            default                        => null,
        };
    }

    /* ============================================================
     *  1. TIME SERIES — target vs realisasi harian
     * ============================================================ */
    private function timeseries(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perTanggal = [];
        foreach ($filtered as $r) {
            $tgl = $r->tanggal instanceof Carbon
                ? $r->tanggal->toDateString()
                : substr((string) $r->tanggal, 0, 10);
            if (!isset($perTanggal[$tgl])) {
                $perTanggal[$tgl] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perTanggal[$tgl]['target']    += (float) ($r->nilai_target ?? 0);
            $perTanggal[$tgl]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perTanggal);

        return [
            'labels'    => array_keys($perTanggal),
            'target'    => array_column($perTanggal, 'target'),
            'realisasi' => array_column($perTanggal, 'realisasi'),
        ];
    }

    /* ============================================================
     *  2. BAR PERBANDINGAN ENTITAS
     * ============================================================ */
    private function barPerEntitas(SettingGrafik $s, Carbon $mulai, Carbon $akhir): ?array
    {
        $query = TargetRealisasi::whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()]);
        if ($s->group_akun) {
            $akunIds = Akun::where('group_akun', $s->group_akun)->pluck('kd_akun');
            $query->whereIn('kd_akun', $akunIds);
        }
        if ($s->kd_akun) {
            $query->where('kd_akun', $s->kd_akun);
        }

        $rows = $query->get();
        if ($rows->isEmpty()) return null;

        $perEntitas = [];
        foreach ($rows as $r) {
            $e = $r->kd_entitas;
            if (!isset($perEntitas[$e])) {
                $perEntitas[$e] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perEntitas[$e]['target']    += (float) ($r->nilai_target ?? 0);
            $perEntitas[$e]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perEntitas);

        return [
            'labels'    => array_keys($perEntitas),
            'target'    => array_column($perEntitas, 'target'),
            'realisasi' => array_column($perEntitas, 'realisasi'),
        ];
    }

    /* ============================================================
     *  3. BAR PERBANDINGAN AKUN
     * ============================================================ */
    private function barPerAkun(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perAkun = [];
        foreach ($filtered as $r) {
            $kd = $r->kd_akun;
            if (!isset($perAkun[$kd])) {
                $perAkun[$kd] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perAkun[$kd]['target']    += (float) ($r->nilai_target ?? 0);
            $perAkun[$kd]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }

        $namaAkun = Akun::whereIn('kd_akun', array_keys($perAkun))
            ->pluck('nama_akun', 'kd_akun');

        $labels = [];
        foreach (array_keys($perAkun) as $kd) {
            $labels[] = $namaAkun[$kd] ?? $kd;
        }

        return [
            'labels'    => $labels,
            'target'    => array_column($perAkun, 'target'),
            'realisasi' => array_column($perAkun, 'realisasi'),
        ];
    }

    /* ============================================================
     *  4. PIE PROPORSI AKUN
     * ============================================================ */
    private function pieProporsiAkun(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perAkun = [];
        foreach ($filtered as $r) {
            $perAkun[$r->kd_akun] = ($perAkun[$r->kd_akun] ?? 0) + (float) ($r->nilai_realisasi ?? 0);
        }
        arsort($perAkun);

        $namaAkun = Akun::whereIn('kd_akun', array_keys($perAkun))
            ->pluck('nama_akun', 'kd_akun');

        $labels = [];
        foreach (array_keys($perAkun) as $kd) {
            $labels[] = $namaAkun[$kd] ?? $kd;
        }

        return [
            'labels' => $labels,
            'values' => array_values($perAkun),
        ];
    }

    /* ============================================================
     *  5. PIE PROPORSI ENTITAS
     * ============================================================ */
    private function pieProporsiEntitas(SettingGrafik $s, Carbon $mulai, Carbon $akhir): ?array
    {
        $query = TargetRealisasi::whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()]);
        if ($s->group_akun) {
            $akunIds = Akun::where('group_akun', $s->group_akun)->pluck('kd_akun');
            $query->whereIn('kd_akun', $akunIds);
        }

        $rows = $query->get();
        if ($rows->isEmpty()) return null;

        $perEntitas = [];
        foreach ($rows as $r) {
            $perEntitas[$r->kd_entitas] = ($perEntitas[$r->kd_entitas] ?? 0)
                + (float) ($r->nilai_realisasi ?? 0);
        }
        arsort($perEntitas);

        return [
            'labels' => array_keys($perEntitas),
            'values' => array_values($perEntitas),
        ];
    }

    /* ============================================================
     *  6. MINGGUAN
     * ============================================================ */
    private function mingguan(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perMinggu = [];
        foreach ($filtered as $r) {
            $tgl = $r->tanggal instanceof Carbon ? $r->tanggal : Carbon::parse($r->tanggal);
            $key = $tgl->format('o-\WW');   // ISO year-week
            if (!isset($perMinggu[$key])) {
                $perMinggu[$key] = [
                    'label'     => 'Minggu ' . $tgl->weekOfYear . ' ' . $tgl->year,
                    'target'    => 0.0,
                    'realisasi' => 0.0,
                ];
            }
            $perMinggu[$key]['target']    += (float) ($r->nilai_target ?? 0);
            $perMinggu[$key]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perMinggu);

        return [
            'labels'    => array_column($perMinggu, 'label'),
            'target'    => array_column($perMinggu, 'target'),
            'realisasi' => array_column($perMinggu, 'realisasi'),
        ];
    }

    /* ============================================================
     *  7. BULANAN
     * ============================================================ */
    private function bulanan(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perBulan = [];
        foreach ($filtered as $r) {
            $tgl = $r->tanggal instanceof Carbon ? $r->tanggal : Carbon::parse($r->tanggal);
            $key = $tgl->format('Y-m');
            if (!isset($perBulan[$key])) {
                $perBulan[$key] = [
                    'label'     => $tgl->locale('id')->translatedFormat('F Y'),
                    'target'    => 0.0,
                    'realisasi' => 0.0,
                ];
            }
            $perBulan[$key]['target']    += (float) ($r->nilai_target ?? 0);
            $perBulan[$key]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perBulan);

        return [
            'labels'    => array_column($perBulan, 'label'),
            'target'    => array_column($perBulan, 'target'),
            'realisasi' => array_column($perBulan, 'realisasi'),
        ];
    }

    /* ============================================================
     *  8. TAHUNAN
     * ============================================================ */
    private function tahunan(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perTahun = [];
        foreach ($filtered as $r) {
            $tgl = $r->tanggal instanceof Carbon ? $r->tanggal : Carbon::parse($r->tanggal);
            $key = $tgl->format('Y');
            if (!isset($perTahun[$key])) {
                $perTahun[$key] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perTahun[$key]['target']    += (float) ($r->nilai_target ?? 0);
            $perTahun[$key]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perTahun);

        return [
            'labels'    => array_keys($perTahun),
            'target'    => array_column($perTahun, 'target'),
            'realisasi' => array_column($perTahun, 'realisasi'),
        ];
    }

    /* ============================================================
     *  9. LINE CAPAIAN %
     * ============================================================ */
    private function lineCapaian(SettingGrafik $s, Collection $rows): ?array
    {
        $filtered = $this->filterAkun($rows, $s);
        if ($filtered->isEmpty()) return null;

        $perTanggal = [];
        foreach ($filtered as $r) {
            $tgl = $r->tanggal instanceof Carbon
                ? $r->tanggal->toDateString()
                : substr((string) $r->tanggal, 0, 10);
            if (!isset($perTanggal[$tgl])) {
                $perTanggal[$tgl] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perTanggal[$tgl]['target']    += (float) ($r->nilai_target ?? 0);
            $perTanggal[$tgl]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perTanggal);

        $labels    = [];
        $capaian   = [];
        foreach ($perTanggal as $tgl => $d) {
            $labels[]  = $tgl;
            $capaian[] = $d['target'] > 0 ? round(($d['realisasi'] / $d['target']) * 100, 2) : 0;
        }

        return ['labels' => $labels, 'values' => $capaian];
    }

    /* ============================================================
     *  10. STACKED BAR PER GROUP_AKUN
     * ============================================================ */
    private function stackedBarGroup(SettingGrafik $s, Collection $rows): ?array
    {
        if ($rows->isEmpty()) return null;

        $perBulanGroup = [];
        foreach ($rows as $r) {
            $tgl = $r->tanggal instanceof Carbon ? $r->tanggal : Carbon::parse($r->tanggal);
            $bln = $tgl->format('Y-m');
            $akun = Akun::find($r->kd_akun);
            $group = $akun->group_akun ?? 'LAINNYA';

            if (!isset($perBulanGroup[$bln])) {
                $perBulanGroup[$bln] = [];
            }
            if (!isset($perBulanGroup[$bln][$group])) {
                $perBulanGroup[$bln][$group] = 0.0;
            }
            $perBulanGroup[$bln][$group] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perBulanGroup);

        $groups = [];
        foreach ($perBulanGroup as $d) {
            foreach (array_keys($d) as $g) {
                $groups[$g] = true;
            }
        }
        $groups = array_keys($groups);

        $datasets = [];
        foreach ($groups as $g) {
            $datasets[$g] = [];
            foreach (array_keys($perBulanGroup) as $bln) {
                $datasets[$g][] = $perBulanGroup[$bln][$g] ?? 0;
            }
        }

        return [
            'labels'   => array_keys($perBulanGroup),
            'datasets' => $datasets,
        ];
    }

    /* ============================================================
     *  11. TOP N AKUN
     * ============================================================ */
    private function topNAkun(SettingGrafik $s, Collection $rows): ?array
    {
        if ($rows->isEmpty()) return null;

        $perAkun = [];
        foreach ($rows as $r) {
            $perAkun[$r->kd_akun] = ($perAkun[$r->kd_akun] ?? 0)
                + (float) ($r->nilai_realisasi ?? 0);
        }
        arsort($perAkun);

        $limit = $s->opsi['limit'] ?? 10;
        $perAkun = array_slice($perAkun, 0, $limit, true);

        $namaAkun = Akun::whereIn('kd_akun', array_keys($perAkun))
            ->pluck('nama_akun', 'kd_akun');

        $labels = [];
        foreach (array_keys($perAkun) as $kd) {
            $labels[] = $namaAkun[$kd] ?? $kd;
        }

        return [
            'labels' => $labels,
            'values' => array_values($perAkun),
        ];
    }

    /* ============================================================
     *  12. GAP AKUN (target − realisasi)
     * ============================================================ */
    private function gapAkun(SettingGrafik $s, Collection $rows): ?array
    {
        if ($rows->isEmpty()) return null;

        $perAkun = [];
        foreach ($rows as $r) {
            $kd = $r->kd_akun;
            if (!isset($perAkun[$kd])) {
                $perAkun[$kd] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perAkun[$kd]['target']    += (float) ($r->nilai_target ?? 0);
            $perAkun[$kd]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }

        $namaAkun = Akun::whereIn('kd_akun', array_keys($perAkun))
            ->pluck('nama_akun', 'kd_akun');

        $labels = [];
        $gap    = [];
        foreach ($perAkun as $kd => $d) {
            $labels[] = $namaAkun[$kd] ?? $kd;
            $gap[]    = $d['realisasi'] - $d['target'];
        }

        return ['labels' => $labels, 'values' => $gap];
    }

    /* ============================================================
     *  13. KONSOLIDASI ENTITAS (C0)
     * ============================================================ */
    private function konsolidasiEntitas(SettingGrafik $s, Carbon $mulai, Carbon $akhir): ?array
    {
        $rows = TargetRealisasi::whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
            ->get();
        if ($rows->isEmpty()) return null;

        $perEntitas = [];
        foreach ($rows as $r) {
            $e = $r->kd_entitas;
            if (!isset($perEntitas[$e])) {
                $perEntitas[$e] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $perEntitas[$e]['target']    += (float) ($r->nilai_target ?? 0);
            $perEntitas[$e]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }
        ksort($perEntitas);

        return [
            'labels'    => array_keys($perEntitas),
            'target'    => array_column($perEntitas, 'target'),
            'realisasi' => array_column($perEntitas, 'realisasi'),
        ];
    }

    /* ============================================================
     *  HELPER: filter akun berdasarkan setting
     * ============================================================ */
    private function filterAkun(Collection $rows, SettingGrafik $s): Collection
    {
        if ($s->kd_akun) {
            return $rows->where('kd_akun', $s->kd_akun);
        }
        if ($s->group_akun) {
            $akunIds = Akun::where('group_akun', $s->group_akun)->pluck('kd_akun')->all();
            return $rows->whereIn('kd_akun', $akunIds);
        }
        return $rows;
    }
}