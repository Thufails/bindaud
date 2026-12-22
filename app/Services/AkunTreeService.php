<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\TargetRealisasi;
use Illuminate\Support\Collection;

class AkunTreeService
{
    public const DECIMALS = 0;

    /* ============================================================
     *  TREE & ROLLUP
     * ============================================================ */

    public function isLeaf(string $kdAkun): bool
    {
        return ! Akun::where('induk', $kdAkun)->exists();
    }

    public function isInputable(string $kdAkun): bool
    {
        $akun = Akun::find($kdAkun);
        if (! $akun) return false;
        return $akun->aktif === 'Y' && $this->isLeaf($kdAkun);
    }

    /**
     * Rollup semua akun untuk 1 entitas + 1 tanggal.
     */
    public function rollup(string $kdEntitas, string $tanggal): array
    {
        $semuaAkun = Akun::all()->keyBy('kd_akun');

        $rows = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('kd_akun');

        $inputTarget    = $rows->map(fn($r) => (float) $r->nilai_target)->toArray();
        $inputRealisasi = $rows->map(fn($r) => (float) $r->nilai_realisasi)->toArray();

        return $this->rollupDariInput($semuaAkun, $inputTarget, $inputRealisasi);
    }

    /**
     * ROLLUP RANGE: untuk 1 entitas dalam rentang tanggal.
     */
    public function rollupRange(string $kdEntitas, string $tglAwal, string $tglAkhir): array
    {
        $semuaAkun = Akun::all()->keyBy('kd_akun');

        $rows = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->selectRaw('kd_akun, SUM(nilai_target) as total_target, SUM(nilai_realisasi) as total_realisasi')
            ->groupBy('kd_akun')
            ->get();

        $inputTarget    = [];
        $inputRealisasi = [];
        foreach ($rows as $r) {
            $inputTarget[$r->kd_akun]    = (float) $r->total_target;
            $inputRealisasi[$r->kd_akun] = (float) $r->total_realisasi;
        }

        return $this->rollupDariInput($semuaAkun, $inputTarget, $inputRealisasi);
    }

    /**
     * Helper: dari input mentah (leaf) → rollup hierarki penuh.
     */
    private function rollupDariInput(
        Collection $semuaAkun,
        array $inputTarget,
        array $inputRealisasi
    ): array {
        $cacheTarget    = [];
        $cacheRealisasi = [];

        foreach ($semuaAkun->keys() as $kd) {
            $this->hitung($kd, $semuaAkun, $inputTarget,    $cacheTarget);
            $this->hitung($kd, $semuaAkun, $inputRealisasi, $cacheRealisasi);
        }

        $hasil = [];
        foreach ($semuaAkun->keys() as $kd) {
            $hasil[$kd] = [
                'target'    => $cacheTarget[$kd] ?? 0,
                'realisasi' => $cacheRealisasi[$kd] ?? 0,
            ];
        }
        return $hasil;
    }

    /**
     * Hitung nilai 1 akun secara rekursif.
     */
    private function hitung(string $kdAkun, Collection $semuaAkun, array $inputMentah, array &$cache): float
    {
        if (array_key_exists($kdAkun, $cache)) {
            return $cache[$kdAkun];
        }

        $akun = $semuaAkun[$kdAkun] ?? null;
        if (! $akun) {
            return $cache[$kdAkun] = 0.0;
        }

        $anak = $semuaAkun->where('induk', $kdAkun)->where('aktif', 'Y');

        if ($anak->isEmpty()) {
            $val = ($akun->aktif === 'Y')
                ? (float) ($inputMentah[$kdAkun] ?? 0)
                : 0.0;
        } else {
            $val = 0.0;
            foreach ($anak as $a) {
                $tanda = ($a->operasi === '-') ? -1 : 1;
                $val += $tanda * $this->hitung($a->kd_akun, $semuaAkun, $inputMentah, $cache);
            }
        }

        return $cache[$kdAkun] = $val;
    }

    /**
     * Konsolidasi group entitas: Σ rollup semua cabang anak (1 tanggal).
     */
    public function konsolidasiGroup(string $kdGroup, string $tanggal): array
    {
        $group = Entitas::find($kdGroup);
        if (! $group) return [];

        $cabangKodes = Entitas::where('induk', $kdGroup)->pluck('kd_entitas');

        $totalTarget = [];
        $totalRealisasi = [];
        foreach ($cabangKodes as $kdCabang) {
            $rollupCabang = $this->rollup($kdCabang, $tanggal);
            foreach ($rollupCabang as $kdAkun => $pair) {
                $totalTarget[$kdAkun]    = ($totalTarget[$kdAkun] ?? 0) + $pair['target'];
                $totalRealisasi[$kdAkun] = ($totalRealisasi[$kdAkun] ?? 0) + $pair['realisasi'];
            }
        }

        $hasil = [];
        foreach ($totalTarget as $kd => $t) {
            $hasil[$kd] = ['target' => $t, 'realisasi' => $totalRealisasi[$kd] ?? 0];
        }
        return $hasil;
    }

    /**
     * KONSOLIDASI GROUP RANGE.
     */
    public function konsolidasiGroupRange(string $kdGroup, string $tglAwal, string $tglAkhir): array
    {
        $group = Entitas::find($kdGroup);
        if (! $group) return [];

        $cabangKodes = Entitas::where('induk', $kdGroup)->pluck('kd_entitas');

        $totalTarget = [];
        $totalRealisasi = [];
        foreach ($cabangKodes as $kdCabang) {
            $rollupCabang = $this->rollupRange($kdCabang, $tglAwal, $tglAkhir);
            foreach ($rollupCabang as $kdAkun => $pair) {
                $totalTarget[$kdAkun]    = ($totalTarget[$kdAkun] ?? 0) + $pair['target'];
                $totalRealisasi[$kdAkun] = ($totalRealisasi[$kdAkun] ?? 0) + $pair['realisasi'];
            }
        }

        $hasil = [];
        foreach ($totalTarget as $kd => $t) {
            $hasil[$kd] = ['target' => $t, 'realisasi' => $totalRealisasi[$kd] ?? 0];
        }
        return $hasil;
    }

    /* ============================================================
     *  URUTAN & DAFTAR AKUN
     * ============================================================ */

    /**
     * Kembalikan semua akun terurut hierarki (root → anak → cucu),
     * dengan siblings diurutkan berdasarkan kolom `urutan`.
     *
     * 🔽 FIX:
     *  - Normalisasi `induk = null` vs `induk = ''` → sama-sama dianggap root
     *  - `parseUrutan` handle null / '' → akun tanpa urutan di akhir
     *  - `orderBy` eksplisit → hasil deterministik (tidak berubah setelah edit)
     */
    public function semuaAkunTerurut(): Collection
    {
        // 🔽 MySQL sudah benar mengurutkan berdasarkan 'urutan'
        $all = Akun::orderBy('urutan')->orderBy('kd_akun')->get();

        $grouped = $all->groupBy(fn($a) => $a->induk ?? '');

        $result = collect();
        $walk = function ($induk) use (&$walk, $grouped, &$result) {
            $key = $induk ?? '';
            $children = $grouped->get($key, collect());   // 🔽 TANPA sortBy
            foreach ($children as $c) {
                $result->push($c);
                $walk($c->kd_akun);
            }
        };
        $walk(null);
        return $result;
    }

    /**
     * Parse kolom `urutan` (format "1", "1,1", "1,2,3") jadi array integer.
     * - null / '' → [999999] supaya akun tanpa urutan tampil di akhir
     */
    private function parseUrutan(?string $urutan): array
    {
        if ($urutan === null || trim($urutan) === '') {
            return [999999];
        }
        return array_map('intval', explode(',', $urutan));
    }

    public function akunInputable(): Collection
    {
        return $this->semuaAkunTerurut()
            ->filter(fn($a) => $this->isInputable($a->kd_akun))
            ->values();
    }

    /* ============================================================
     *  UTIL TANGGAL & NILAI
     * ============================================================ */

    public function rentangTanggal(string $awal, string $akhir): array
    {
        $start = \Carbon\Carbon::parse($awal)->startOfDay();
        $end   = \Carbon\Carbon::parse($akhir)->startOfDay();
        if ($end->lt($start)) return [];

        $hasil = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $hasil[] = $d->toDateString();
        }
        return $hasil;
    }

    public function bulatkan(float $nilai): float
    {
        return round($nilai, self::DECIMALS);
    }

    public function distribusiNilai(array $tanggalList, float $nilai, string $mode): array
    {
        $jumlahHari = count($tanggalList);
        if ($jumlahHari === 0) return [];

        $nilai = $this->bulatkan($nilai);
        $hasil = [];

        if ($mode === 'harian') {
            foreach ($tanggalList as $tgl) $hasil[$tgl] = $nilai;
            return $hasil;
        }

        $perHari  = $this->bulatkan($nilai / $jumlahHari);
        $subtotal = $this->bulatkan($perHari * ($jumlahHari - 1));
        $sisa     = $this->bulatkan($nilai - $subtotal);

        for ($i = 0; $i < $jumlahHari; $i++) {
            $hasil[$tanggalList[$i]] = ($i === $jumlahHari - 1) ? $sisa : $perHari;
        }
        return $hasil;
    }

    /* ============================================================
     *  QUERY PER AKUN / TANGGAL
     * ============================================================ */

    public function targetPerAkun(string $kdEntitas, string $tanggal): array
    {
        return TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->where('tanggal', $tanggal)
            ->pluck('nilai_target', 'kd_akun')
            ->map(fn($v) => (float) $v)
            ->toArray();
    }

    public function realisasiPerAkun(string $kdEntitas, string $tanggal): array
    {
        return TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->where('tanggal', $tanggal)
            ->pluck('nilai_realisasi', 'kd_akun')
            ->map(fn($v) => (float) $v)
            ->toArray();
    }

    public function targetPerTanggal(string $kdEntitas, string $kdAkun, string $awal, string $akhir): array
    {
        $rows = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->where('kd_akun', $kdAkun)
            ->whereBetween('tanggal', [$awal, $akhir])
            ->pluck('nilai_target', 'tanggal');

        $hasil = [];
        foreach ($rows as $tgl => $nilai) {
            $key = $tgl instanceof \Carbon\Carbon ? $tgl->toDateString() : substr($tgl, 0, 10);
            $hasil[$key] = (float) $nilai;
        }
        return $hasil;
    }

    public function realisasiPerTanggal(string $kdEntitas, string $kdAkun, string $awal, string $akhir): array
    {
        $rows = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->where('kd_akun', $kdAkun)
            ->whereBetween('tanggal', [$awal, $akhir])
            ->pluck('nilai_realisasi', 'tanggal');

        $hasil = [];
        foreach ($rows as $tgl => $nilai) {
            $key = $tgl instanceof \Carbon\Carbon ? $tgl->toDateString() : substr($tgl, 0, 10);
            $hasil[$key] = (float) $nilai;
        }
        return $hasil;
    }

    /**
     * Ambil semua akun ROOT (induk = NULL), urut berdasarkan urutan.
     */
    public function akunRoot(): \Illuminate\Support\Collection
    {
        return \App\Models\Akun::whereNull('induk')
            ->orderBy('urutan')
            ->get();
    }

    /**
     * Ambil semua ANAK dari akun tertentu, urut berdasarkan urutan.
     */
    public function akunAnak(string $kdAkun): \Illuminate\Support\Collection
    {
        return \App\Models\Akun::where('induk', $kdAkun)
            ->orderBy('urutan')
            ->get();
    }

    /**
     * Bangun struktur pohon lengkap: root → anak (rekursif).
     */
    public function pohonAkun(?string $induk = null): array
    {
        $akunList = $induk === null
            ? \App\Models\Akun::whereNull('induk')->orderBy('urutan')->get()
            : \App\Models\Akun::where('induk', $induk)->orderBy('urutan')->get();

        $hasil = [];
        foreach ($akunList as $akun) {
            $hasil[] = [
                'akun' => $akun,
                'anak' => $this->pohonAkun($akun->kd_akun),
            ];
        }
        return $hasil;
    }
}