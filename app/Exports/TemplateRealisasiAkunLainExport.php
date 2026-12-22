<?php

namespace App\Exports;

use App\Models\AkunLain;
use App\Models\Entitas;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateRealisasiAkunLainExport implements WithMultipleSheets
{
    public function __construct(public string $kdEntitas) {}

    public function sheets(): array
    {
        return [
            'Realisasi' => new RealisasiAkunLainSheetTemplate($this->kdEntitas),
            'Petunjuk'  => new PetunjukAkunLainSheet($this->kdEntitas),
        ];
    }
}

class RealisasiAkunLainSheetTemplate implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function __construct(public string $kdEntitas) {}

    public function title(): string { return 'Realisasi'; }

    public function array(): array
    {
        return [[
            $this->kdEntitas,
            'AL-01',           // contoh kd_akun_lain
            '01/11/2026',
            1000000,
            950000,
        ]];
    }

    public function headings(): array
    {
        return ['kd_entitas', 'kd_akun_lain', 'tanggal', 'nilai_target', 'nilai_realisasi'];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}

class PetunjukAkunLainSheet implements FromArray, WithTitle
{
    public function __construct(public string $kdEntitas) {}

    public function title(): string { return 'Petunjuk'; }

    public function array(): array
    {
        $entitas   = Entitas::find($this->kdEntitas);
        $akunLain  = AkunLain::orderBy('kd_akun_lain')->get(['kd_akun_lain', 'nama_akun_lain']);

        $rows = [
            ['PETUNJUK IMPORT REALISASI AKUN LAIN'],
            [],
            ['Entitas', $this->kdEntitas . ' - ' . ($entitas->nama_entitas ?? '')],
            ['Format tanggal', 'dd/mm/yyyy (contoh: 01/11/2026)'],
            ['Nilai', 'Angka murni, tanpa Rp / titik / koma (contoh: 1000000)'],
            ['Kunci unik', '(kd_entitas, kd_akun_lain, tanggal) — jika sudah ada, di-update'],
            ['kd_akun_lain', 'HARUS ada di master Akun Lain (tidak ada hierarki)'],
            ['Keterangan', 'Otomatis diisi [IMPORT] email | tanggal saat import'],
            [],
            ['DAFTAR AKUN LAIN YANG VALID'],
            ['kd_akun_lain', 'nama_akun_lain'],
        ];

        foreach ($akunLain as $a) {
            $rows[] = [$a->kd_akun_lain, $a->nama_akun_lain];
        }

        return $rows;
    }
}