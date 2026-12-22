<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ErrorRealisasiExport implements FromArray, WithHeadings
{
    public function __construct(public array $errors) {}

    public function headings(): array
    {
        return ['baris', 'kd_entitas', 'kd_akun', 'tanggal', 'nilai_target', 'nilai_realisasi', 'error'];
    }

    public function array(): array
    {
        return collect($this->errors)->map(fn($e) => [
            $e['baris']                   ?? '',
            $e['data']['kd_entitas']      ?? '',
            $e['data']['kd_akun']         ?? '',
            $e['data']['tanggal']         ?? '',
            $e['data']['nilai_target']    ?? '',
            $e['data']['nilai_realisasi'] ?? '',
            $e['error']                   ?? '',
        ])->toArray();
    }
}