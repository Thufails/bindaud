<?php

namespace App\Exports;

use App\Models\Akun;
use App\Models\Entitas;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateRealisasiExport implements WithMultipleSheets
{
    public function __construct(public string $kdEntitas) {}

    public function sheets(): array
    {
        return [
            'Realisasi' => new RealisasiSheetTemplate($this->kdEntitas),
            'Petunjuk'  => new PetunjukSheet($this->kdEntitas),
        ];
    }
}

class RealisasiSheetTemplate implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function __construct(public string $kdEntitas) {}

    public function title(): string { return 'Realisasi'; }

    public function array(): array
    {
        return [[
            $this->kdEntitas,
            '1.1.1',
            '01/11/2026',
            1000000,
            950000,
        ]];
    }

    public function headings(): array
    {
        return ['kd_entitas', 'kd_akun', 'tanggal', 'nilai_target', 'nilai_realisasi'];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}

class PetunjukSheet implements FromArray, WithTitle
{
    public function __construct(public string $kdEntitas) {}

    public function title(): string { return 'Petunjuk'; }

    public function array(): array
    {
        $entitas  = Entitas::find($this->kdEntitas);
        $akunLeaf = Akun::where('aktif', 'Y')
            ->whereNotIn('kd_akun', Akun::pluck('induk')->filter()->all())
            ->orderBy('urutan')
            ->get(['kd_akun', 'nama_akun']);

        $rows = [
            ['PETUNJUK IMPORT REALISASI'],
            [],
            ['Entitas', $this->kdEntitas . ' - ' . ($entitas->nama_entitas ?? '')],
            ['Format tanggal', 'dd/mm/yyyy (contoh: 01/11/2026)'],
            ['Nilai', 'Angka murni, tanpa Rp / titik / koma (contoh: 1000000)'],
            ['Kunci unik', '(kd_entitas, kd_akun, tanggal) — jika sudah ada, di-update'],
            ['kd_akun', 'HARUS leaf (tidak punya anak) & aktif'],
            ['Keterangan', 'Otomatis diisi [IMPORT] email | tanggal saat import'],
            [],
            ['DAFTAR AKUN LEAF YANG VALID'],
            ['kd_akun', 'nama_akun'],
        ];

        foreach ($akunLeaf as $a) {
            $rows[] = [$a->kd_akun, $a->nama_akun];
        }

        return $rows;
    }
}