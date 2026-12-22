<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\SettingGrafik;
use App\Models\TargetRealisasi;
use App\Services\AkunTreeService;
use App\Services\LabaRugiService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private AkunTreeService $tree,
        private LabaRugiService $labaRugi
    ) {}

    public function index(Request $request)
    {
        $tanggalAwal  = $request->get('tanggal_awal',  now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        if ($tanggalAkhir < $tanggalAwal) {
            [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
        }

        $kdEntitas = $request->get('kd_entitas');

        if (! $kdEntitas) {
            $kdEntitas = TargetRealisasi::where('nilai_realisasi', '>', 0)
                ->orderByDesc('nilai_realisasi')
                ->value('kd_entitas') ?? '101';
        }

        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $semuaAkun   = $this->tree->semuaAkunTerurut();

        $punyaAnak = Entitas::where('induk', $kdEntitas)->exists();

        $punyaDataSendiri = TargetRealisasi::where('kd_entitas', $kdEntitas)
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->where('nilai_realisasi', '>', 0)
            ->exists();

        if ($punyaAnak && ! $punyaDataSendiri) {
            $rollup = $this->tree->konsolidasiGroupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
        } else {
            $rollup = $this->tree->rollupRange($kdEntitas, $tanggalAwal, $tanggalAkhir);
        }

        $labaTarget      = $this->labaRugi->hitung($rollup, 'target');
        $labaRealisasi   = $this->labaRugi->hitung($rollup, 'realisasi');
        $detailTarget    = $this->labaRugi->detail($rollup, 'target');
        $detailRealisasi = $this->labaRugi->detail($rollup, 'realisasi');

        $detailTargetRoot    = array_values(array_filter($detailTarget,    fn($d) => ($d['is_root'] ?? false) === true));
        $detailRealisasiRoot = array_values(array_filter($detailRealisasi, fn($d) => ($d['is_root'] ?? false) === true));

        // Hitung depth hierarki
        $akunById = $semuaAkun->keyBy('kd_akun');

        $hitungDepth = function ($kdAkun) use ($akunById) {
            $depth   = 0;
            $current = $akunById->get($kdAkun);
            $guard   = 0;

            while ($current && $current->induk && $guard < 20) {
                $parent = $akunById->get($current->induk);
                if (! $parent) break;
                $depth++;
                $current = $parent;
                $guard++;
            }

            return $depth;
        };

        $baris = $semuaAkun->map(function ($akun) use ($rollup, $hitungDepth) {
            $t = $rollup[$akun->kd_akun]['target']    ?? 0;
            $r = $rollup[$akun->kd_akun]['realisasi'] ?? 0;
            $capaian = $t != 0 ? round(($r / $t) * 100, 2) : null;

            return [
                'akun'      => $akun,
                'target'    => $t,
                'realisasi' => $r,
                'capaian'   => $capaian,
                'depth'     => $hitungDepth($akun->kd_akun),
            ];
        });

        $settings = SettingGrafik::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        return view('dashboard', compact(
            'baris', 'labaTarget', 'labaRealisasi',
            'detailTarget', 'detailRealisasi',
            'detailTargetRoot', 'detailRealisasiRoot',
            'tanggalAwal', 'tanggalAkhir',
            'kdEntitas', 'entitasList', 'settings'
        ));
    }
}