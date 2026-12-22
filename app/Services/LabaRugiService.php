<?php

namespace App\Services;

use App\Models\Akun;
use Illuminate\Support\Collection;

class LabaRugiService
{
    public function __construct(private AkunTreeService $tree) {}

    /**
     * Hitung laba bersih & NPM dari rollup — DINAMIS.
     *
     * Prinsip:
     *  1. Klasifikasi akun berdasarkan group_akun (OMZET, HPP, BIAYA, dll.)
     *  2. Akun dengan group_akun NULL dianggap "root group" → dihitung dari anaknya (rollup sudah menangani)
     *  3. Laba = Σ (tanda × nilai akun root group yang relevan)
     *
     * Return: array dengan detail per group + laba_bersih + npm
     */
    public function hitung(array $rollup, string $kolom = 'realisasi'): array
    {
        $semuaAkun = Akun::all()->keyBy('kd_akun');

        // Root (induk = null)
        $roots = $semuaAkun->filter(fn($a) => $a->induk === null);

        // Kelompokkan nilai per group_akun (dari root)
        $perGroup = [];
        foreach ($roots as $root) {
            $nilai = (float) ($rollup[$root->kd_akun][$kolom] ?? 0);
            $group = $root->group_akun ?: $root->nama_akun;
            $perGroup[$group] = ($perGroup[$group] ?? 0) + $nilai;
        }

        // Laba bersih = Σ (tanda operasi root × nilai root)
        $labaBersih = 0.0;
        foreach ($roots as $root) {
            $tanda = ($root->operasi === '-') ? -1 : 1;
            $nilai = (float) ($rollup[$root->kd_akun][$kolom] ?? 0);
            $labaBersih += $tanda * $nilai;
        }

        // Omzet neto (dari root group OMZET)
        $omzet = 0.0;
        foreach ($roots as $root) {
            $group = $root->group_akun ?: $root->nama_akun;
            if (strtoupper($group) === 'OMZET') {
                $tanda = ($root->operasi === '-') ? -1 : 1;
                $omzet += $tanda * (float) ($rollup[$root->kd_akun][$kolom] ?? 0);
            }
        }

        // 🔽 Omzet kotor: jumlah semua anak 00 OMZET (abaikan operasi)
        $omsetKotor = 0.0;
        $anakOmset = $semuaAkun->filter(fn($a) => $a->induk === '00');
        foreach ($anakOmset as $anak) {
            $omsetKotor += (float) ($rollup[$anak->kd_akun][$kolom] ?? 0);
        }

        $npm = $omzet != 0 ? ($labaBersih / $omzet) * 100 : 0;

        return [
            'per_group'    => $perGroup,
            'omzet'        => $this->tree->bulatkan($omzet),
            'omset_kotor'  => $this->tree->bulatkan($omsetKotor),  // 🔽 baru
            'laba_bersih'  => $this->tree->bulatkan($labaBersih),
            'npm'          => round($npm, 2),
        ];
    }

    /**
     * Detail laba rugi per akun root (untuk tampilan).
     * Return: array of ['kd_akun', 'nama_akun', 'group', 'operasi', 'nilai', 'nilai_bertanda']
     */
    public function detail(array $rollup, string $kolom = 'realisasi'): array
    {
        $semuaAkun = Akun::all()->keyBy('kd_akun');

        // 🔽 Ambil SEMUA akun terurut (root → anak → cucu)
        $terurut = $this->tree->semuaAkunTerurut();

        $hasil = [];
        foreach ($terurut as $akun) {
            $nilai = (float) ($rollup[$akun->kd_akun][$kolom] ?? 0);
            $tanda = ($akun->operasi === '-') ? -1 : 1;

            // Hitung level indentasi
            $level = 0;
            $induk = $akun->induk;
            while ($induk) {
                $level++;
                $induk = $semuaAkun[$induk]->induk ?? null;
            }

            $hasil[] = [
                'kd_akun'        => $akun->kd_akun,
                'nama_akun'      => $akun->nama_akun,
                'group'          => $akun->group_akun ?: $akun->nama_akun,
                'operasi'        => $akun->operasi,
                'nilai'          => $this->tree->bulatkan($nilai),
                'nilai_bertanda' => $this->tree->bulatkan($tanda * $nilai),
                'level'          => $level,        // 🔽 baru
                'is_root'        => $akun->induk === null,  // 🔽 baru
            ];
        }
        return $hasil;
    }
}