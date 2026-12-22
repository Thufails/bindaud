<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\TargetRealisasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RealisasiImportService
{
    /**
     * Parse & validasi file Excel yang sudah dibaca Maatwebsite.
     *
     * @return array{valid: array, errors: array, total: int}
     */
    public function parse(Collection $rows, string $kdEntitas): array
    {
        if (! Entitas::where('kd_entitas', $kdEntitas)->exists()) {
            return [
                'valid'  => [],
                'errors' => [[
                    'baris' => 0,
                    'error' => "Entitas '{$kdEntitas}' tidak ditemukan.",
                    'data'  => [],
                ]],
                'total'  => 0,
            ];
        }

        $valid  = [];
        $errors = [];
        $seen   = [];

        // Cache master akun
        $akunMap = Akun::all()->keyBy('kd_akun');
        $leafMap = $akunMap->filter(fn($a) =>
            ! $akunMap->contains(fn($x) => $x->induk === $a->kd_akun)
        );

        $baris = 0;
        foreach ($rows as $row) {
            $baris++;

            // Skip baris kosong (tidak ada kd_akun & tanggal)
            if (empty(trim((string) ($row['kd_akun'] ?? '')))
                && empty($row['tanggal'] ?? '')) {
                continue;
            }

            $rowErrors = [];

            // ============ Validasi kd_akun ============
            $kdAkun = trim((string) ($row['kd_akun'] ?? ''));
            if ($kdAkun === '') {
                $rowErrors[] = 'kd_akun wajib diisi.';
            } elseif (! $akunMap->has($kdAkun)) {
                $rowErrors[] = "kd_akun '{$kdAkun}' tidak ditemukan di master akun.";
            } elseif (! $leafMap->has($kdAkun)) {
                $rowErrors[] = "kd_akun '{$kdAkun}' bukan leaf (punya anak).";
            } elseif ($akunMap[$kdAkun]->aktif !== 'Y') {
                $rowErrors[] = "kd_akun '{$kdAkun}' tidak aktif.";
            }

            // ============ Validasi tanggal ============
            $tanggal = null;
            $tanggalRaw = trim((string) ($row['tanggal'] ?? ''));
            if ($tanggalRaw === '') {
                $rowErrors[] = 'tanggal wajib diisi.';
            } else {
                foreach (['d/m/Y', 'Y-m-d', 'd-m-Y'] as $format) {
                    try {
                        $try = Carbon::createFromFormat($format, $tanggalRaw);
                        if ($try && $try->format($format) === $tanggalRaw) {
                            $tanggal = $try;
                            break;
                        }
                    } catch (\Throwable $e) {
                        $tanggal = null;
                    }
                }
                if (! $tanggal) {
                    $rowErrors[] = "Format tanggal '{$tanggalRaw}' tidak valid. Gunakan dd/mm/yyyy.";
                }
            }

            // ============ Validasi nilai ============
            $target    = $this->parseAngka($row['nilai_target']    ?? null);
            $realisasi = $this->parseAngka($row['nilai_realisasi'] ?? null);

            if ($target === false && ($row['nilai_target'] ?? '') !== '') {
                $rowErrors[] = "nilai_target '{$row['nilai_target']}' bukan angka valid.";
            }
            if ($realisasi === false && ($row['nilai_realisasi'] ?? '') !== '') {
                $rowErrors[] = "nilai_realisasi '{$row['nilai_realisasi']}' bukan angka valid.";
            }
            if ($target === null && $realisasi === null) {
                $rowErrors[] = 'Minimal isi nilai_target atau nilai_realisasi.';
            }

            // ============ Duplikat dalam file ============
            if ($kdAkun !== '' && $tanggal instanceof Carbon) {
                $key = $kdAkun . '|' . $tanggal->toDateString();
                if (isset($seen[$key])) {
                    $rowErrors[] = "Duplikat dengan baris {$seen[$key]}.";
                } else {
                    $seen[$key] = $baris;
                }
            }

            $data = [
                'kd_entitas'      => $kdEntitas,
                'kd_akun'         => $kdAkun,
                'tanggal'         => $tanggal instanceof Carbon ? $tanggal->toDateString() : null,
                'nilai_target'    => $target === false ? null : $target,
                'nilai_realisasi' => $realisasi === false ? null : $realisasi,
            ];

            if (empty($rowErrors)) {
                $valid[] = ['baris' => $baris, 'data' => $data];
            } else {
                $errors[] = [
                    'baris' => $baris,
                    'data'  => $data,
                    'error' => implode(' | ', $rowErrors),
                ];
            }
        }

        return ['valid' => $valid, 'errors' => $errors, 'total' => $baris];
    }

    /**
     * Simpan baris valid dalam 1 transaksi (atomic).
     * Menulis stempel [IMPORT] email | dd/mm/yyyy H:i ke kolom `keterangan`.
     */
    public function simpan(array $validRows, string $userEmail): array
    {
        $inserted = 0;
        $updated  = 0;
        $stempel  = '[IMPORT] ' . $userEmail . ' | ' . now()->format('d/m/Y H:i');

        DB::transaction(function () use ($validRows, $stempel, &$inserted, &$updated) {
            foreach ($validRows as $row) {
                $data = $row['data'];
                if (! $data['tanggal']) continue;

                $existing = TargetRealisasi::where('kd_entitas', $data['kd_entitas'])
                    ->where('kd_akun', $data['kd_akun'])
                    ->where('tanggal', $data['tanggal'])
                    ->first();

                if ($existing) {
                    // Update: timpa nilai + keterangan dengan stempel import
                    $payload = ['keterangan' => $stempel];
                    if ($data['nilai_target']    !== null) $payload['nilai_target']    = $data['nilai_target'];
                    if ($data['nilai_realisasi'] !== null) $payload['nilai_realisasi'] = $data['nilai_realisasi'];

                    $existing->update($payload);
                    $updated++;
                } else {
                    TargetRealisasi::create([
                        'kd_entitas'      => $data['kd_entitas'],
                        'kd_akun'         => $data['kd_akun'],
                        'tanggal'         => $data['tanggal'],
                        'nilai_target'    => $data['nilai_target']    ?? 0,
                        'nilai_realisasi' => $data['nilai_realisasi'] ?? 0,
                        'keterangan'      => $stempel,
                    ]);
                    $inserted++;
                }
            }
        });

        return ['inserted' => $inserted, 'updated' => $updated];
    }

    /**
     * Parse angka dari berbagai format Excel.
     * Return false jika invalid, null jika kosong.
     */
    private function parseAngka($value): float|false|null
    {
        if ($value === null || $value === '') return null;
        if (is_numeric($value)) return (float) $value;

        $str = trim((string) $value);
        if ($str === '') return null;

        $str = preg_replace('/[Rp\s]/i', '', $str);
        $str = str_replace('.', '', $str);
        $str = str_replace(',', '.', $str);

        if (! is_numeric($str)) return false;
        return (float) $str;
    }
}