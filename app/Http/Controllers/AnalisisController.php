<?php

namespace App\Http\Controllers;

use App\Exports\AnalisisExport;
use App\Models\Entitas;
use App\Services\AkunTreeService;
use App\Services\AnalisisLanjutanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AnalisisController extends Controller
{
    public function __construct(
        private AnalisisLanjutanService $analisis,
        private AkunTreeService $tree
    ) {}

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'tren');

        $tglAwal  = $request->get('tanggal_awal', now()->subMonths(11)->startOfMonth()->toDateString());
        $tglAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        if ($tglAkhir < $tglAwal) {
            [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
        }

        $kdEntitas = $request->get('kd_entitas');
        if (! $kdEntitas) {
            $kdEntitas = \App\Models\TargetRealisasi::where('nilai_realisasi', '>', 0)
                ->orderByDesc('nilai_realisasi')
                ->value('kd_entitas') ?? '101';
        }

        $entitasList = Entitas::orderBy('kd_entitas')->get();

        // Default semua variabel = null (agar tidak error jika tab lain)
        $tren          = null;
        $momYoy        = null;
        $perbandingan  = null;
        $perAkun       = null;
        $drilldown     = null;
        $anomali       = null;
        $proyeksi      = null;
        $heatmap       = null;

        switch ($tab) {
            case 'perbandingan':
                $perbandingan = $this->analisis->perbandinganEntitas($tglAwal, $tglAkhir);
                break;

            case 'per-akun':
                $perAkun = $this->analisis->perAkun($kdEntitas, $tglAwal, $tglAkhir);
                break;

            case 'mom-yoy':
                $momYoy = $this->analisis->momYoy($kdEntitas, $tglAwal, $tglAkhir);
                break;

            case 'drilldown':
                $drilldown = $this->analisis->drillDownAkun($kdEntitas, $tglAwal, $tglAkhir);
                break;

            case 'anomali':
                $anomali = $this->analisis->deteksiAnomali($kdEntitas, $tglAwal, $tglAkhir);
                break;

            case 'proyeksi':
                $proyeksi = $this->analisis->proyeksiAkhirBulan($kdEntitas, $tglAwal, $tglAkhir);
                break;

            case 'heatmap':
                $heatmap = $this->analisis->heatmapEntitasBulan($tglAwal, $tglAkhir);
                break;

            case 'tren':
            default:
                $tren = $this->analisis->trenBulanan($kdEntitas, $tglAwal, $tglAkhir);
                break;
        }

        return view('analisis.index', compact(
            'tab', 'kdEntitas', 'tglAwal', 'tglAkhir', 'entitasList',
            'tren', 'momYoy', 'perbandingan', 'perAkun', 'drilldown',
            'anomali', 'proyeksi', 'heatmap'
        ));
    }

    public function exportExcel(Request $request)
    {
        [$data, $headers, $judul] = $this->siapkanExportData($request);

        return Excel::download(
            new AnalisisExport($data, $judul, $headers),
            strtolower(str_replace(' ', '-', $judul)) . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        [$data, $headers, $judul] = $this->siapkanExportData($request);

        $pdf = Pdf::loadView('analisis.pdf', [
            'judul'      => $judul,
            'headers'    => $headers,
            'data'       => $data,
            'kdEntitas'  => $request->get('kd_entitas', '-'),
            'tglAwal'    => $request->get('tanggal_awal', '-'),
            'tglAkhir'   => $request->get('tanggal_akhir', '-'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(strtolower(str_replace(' ', '-', $judul)) . '.pdf');
    }

    private function siapkanExportData(Request $request): array
    {
        $tab = $request->get('tab', 'tren');
        $tglAwal  = $request->get('tanggal_awal', now()->subMonths(11)->startOfMonth()->toDateString());
        $tglAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());
        $kdEntitas = $request->get('kd_entitas', '101');

        switch ($tab) {
            case 'perbandingan':
                $data = $this->analisis->perbandinganEntitas($tglAwal, $tglAkhir);
                $rows = array_map(fn($e) => [
                    $e['kd_entitas'], $e['nama_entitas'],
                    $e['target'], $e['realisasi'], $e['capaian'] ?? '-',
                ], $data);
                return [$rows, ['Kode', 'Nama Entitas', 'Target', 'Realisasi', 'Capaian (%)'], 'Perbandingan Entitas'];

            case 'per-akun':
                $data = $this->analisis->perAkun($kdEntitas, $tglAwal, $tglAkhir);
                $rows = array_map(fn($a) => [
                    $a['kd_akun'], $a['nama_akun'],
                    $a['target'], $a['realisasi'],
                    $a['capaian'] ?? '-', $a['kontribusi'] . '%',
                ], $data);
                return [$rows, ['Kode', 'Nama Akun', 'Target', 'Realisasi', 'Capaian (%)', 'Kontribusi'], 'Analisis Per Akun'];

            case 'anomali':
                $data = $this->analisis->deteksiAnomali($kdEntitas, $tglAwal, $tglAkhir);
                $rows = array_map(fn($a) => [
                    $a['tanggal'], $a['kd_akun'], $a['nama_akun'],
                    $a['nilai'], $a['rata_rata'], $a['z_score'], $a['tipe'],
                ], $data);
                return [$rows, ['Tanggal', 'Kode', 'Nama Akun', 'Nilai', 'Rata-rata', 'Z-Score', 'Tipe'], 'Deteksi Anomali'];

            case 'mom-yoy':
                $data = $this->analisis->momYoy($kdEntitas, $tglAwal, $tglAkhir);
                $rows = [];
                foreach ($data['labels'] as $i => $label) {
                    $rows[] = [
                        $label,
                        $data['target'][$i],
                        $data['realisasi'][$i],
                        $data['capaian'][$i] ?? '-',
                        $data['mom'][$i] ?? '-',
                        $data['yoy'][$i] ?? '-',
                    ];
                }
                return [$rows, ['Bulan', 'Target', 'Realisasi', 'Capaian (%)', 'MoM (%)', 'YoY (%)'], 'Analisis MoM & YoY'];

            case 'drilldown':
                $data = $this->analisis->drillDownAkun($kdEntitas, $tglAwal, $tglAkhir);
                $rows = array_map(fn($a) => [
                    str_repeat('  ', $a['level']) . $a['kd_akun'],
                    $a['nama_akun'],
                    $a['target'], $a['realisasi'],
                    $a['capaian'] ?? '-', $a['kontribusi'] ?? '-',
                ], $data);
                return [$rows, ['Kode', 'Nama Akun', 'Target', 'Realisasi', 'Capaian (%)', 'Kontribusi (%)'], 'Drill-Down Per Akun'];

            case 'tren':
            default:
                $data = $this->analisis->trenBulanan($kdEntitas, $tglAwal, $tglAkhir);
                $rows = [];
                foreach ($data['labels'] as $i => $label) {
                    $rows[] = [
                        $label, $data['target'][$i], $data['realisasi'][$i], $data['capaian'][$i] ?? '-',
                    ];
                }
                return [$rows, ['Bulan', 'Target', 'Realisasi', 'Capaian (%)'], 'Tren Bulanan'];
        }
    }
}