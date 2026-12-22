<?php
// app/Http/Controllers/SettingGrafikController.php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Entitas;
use App\Models\SettingGrafik;
use App\Models\TargetRealisasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingGrafikController extends Controller
{
    // ============================================================
    // LIST
    // ============================================================
    public function index()
    {
        $settings = SettingGrafik::orderBy('urutan')->paginate(20);
        return view('setting.grafik.index', compact('settings'));
    }

    // ============================================================
    // FORM CREATE
    // ============================================================
    public function create()
    {
        $akunList    = Akun::orderBy('urutan')->get();
        $groupList   = Akun::distinct()->pluck('group_akun')->filter()->values();
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $jenisList   = $this->jenisGrafikList();
        $periodeList = $this->periodeList();
        $modeList    = $this->modePerbandinganList();

        return view('setting.grafik.create', compact(
            'akunList', 'groupList', 'entitasList',
            'jenisList', 'periodeList', 'modeList'
        ));
    }

    // ============================================================
    // SIMPAN
    // ============================================================
    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        $validated['opsi']         = $validated['opsi'] ?? [];
        $validated['akun_dipilih'] = $validated['akun_dipilih'] ?? [];   // 🔽 BARU
        $validated['aktif']        = $request->boolean('aktif', true);

        if (! empty($validated['group_akun'])) {
            $validated['kd_akun'] = null;
        }

        $setting = SettingGrafik::create($validated);

        return redirect()
            ->route('setting-grafik.index')
            ->with('success', "Grafik '{$setting->judul}' berhasil ditambahkan.");
    }

    // ============================================================
    // FORM EDIT
    // ============================================================
    public function edit(SettingGrafik $settingGrafik)
    {
        $akunList    = Akun::orderBy('urutan')->get();
        $groupList   = Akun::distinct()->pluck('group_akun')->filter()->values();
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $jenisList   = $this->jenisGrafikList();
        $periodeList = $this->periodeList();
        $modeList    = $this->modePerbandinganList();

        return view('setting.grafik.edit', [
            'setting'     => $settingGrafik,
            'akunList'    => $akunList,
            'groupList'   => $groupList,
            'entitasList' => $entitasList,
            'jenisList'   => $jenisList,
            'periodeList' => $periodeList,
            'modeList'    => $modeList,
        ]);
    }

    // ============================================================
    // UPDATE
    // ============================================================
    public function update(Request $request, SettingGrafik $settingGrafik)
    {
        $validated = $this->validasi($request, $settingGrafik->id);

        $validated['opsi']         = $validated['opsi'] ?? [];
        $validated['akun_dipilih'] = $validated['akun_dipilih'] ?? [];   // 🔽 BARU
        $validated['aktif']        = $request->boolean('aktif', true);

        if (! empty($validated['group_akun'])) {
            $validated['kd_akun'] = null;
        }

        $settingGrafik->update($validated);

        return redirect()
            ->route('setting-grafik.index')
            ->with('success', "Grafik '{$settingGrafik->judul}' berhasil diperbarui.");
    }

    // ============================================================
    // HAPUS
    // ============================================================
    public function destroy(SettingGrafik $settingGrafik)
    {
        $judul = $settingGrafik->judul;
        $settingGrafik->delete();

        return redirect()
            ->route('setting-grafik.index')
            ->with('success', "Grafik '{$judul}' berhasil dihapus.");
    }

    // ============================================================
    // TOGGLE AKTIF
    // ============================================================
    public function toggleAktif(SettingGrafik $settingGrafik)
    {
        $settingGrafik->update(['aktif' => ! $settingGrafik->aktif]);

        return back()->with('success',
            "Status grafik '{$settingGrafik->judul}' diubah menjadi " .
            ($settingGrafik->aktif ? 'AKTIF' : 'NONAKTIF') . '.'
        );
    }

    // ============================================================
    // API DATA — CABANG PER MODE
    // ============================================================
    public function apiData(Request $request, SettingGrafik $settingGrafik)
    {
        $request->validate([
            'tanggal_awal'  => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
            'kd_entitas'    => ['nullable', 'string', 'max:10'],
        ]);

        try {
            $tglAwal  = $request->tanggal_awal  ?? now()->startOfMonth()->toDateString();
            $tglAkhir = $request->tanggal_akhir ?? now()->toDateString();
            $kdEnt    = $request->kd_entitas ?: ($settingGrafik->kd_entitas ?? null);

            $query = TargetRealisasi::query()
                ->whereBetween('tanggal', [$tglAwal, $tglAkhir]);

            if ($kdEnt) {
                $query->where('kd_entitas', $kdEnt);
            }

            // Filter akun (kalau bukan mode perbandingan_akun)
            if ($settingGrafik->mode_perbandingan !== 'perbandingan_akun') {
                if ($settingGrafik->kd_akun) {
                    $query->where('kd_akun', $settingGrafik->kd_akun);
                } elseif ($settingGrafik->group_akun) {
                    $akunIds = Akun::where('group_akun', $settingGrafik->group_akun)
                        ->pluck('kd_akun');
                    $query->whereIn('kd_akun', $akunIds);
                }
            }

            // ========================================================
            // CABANG MODE
            // ========================================================
            switch ($settingGrafik->mode_perbandingan) {
                case 'perbandingan_akun':
                    return $this->apiPerbandinganAkun($query, $settingGrafik);

                case 'pie_antar_entitas':
                    return $this->apiPieAntarEntitas($query, $settingGrafik);

                case 'pie_antar_akun':
                    return $this->apiPieAntarAkun($query, $settingGrafik);

                case 'pie_target_realisasi':
                    return $this->apiPieTargetRealisasi($query, $settingGrafik);

                case 'antar_entitas':
                    return $this->apiAntarEntitas($query, $settingGrafik);

                case 'hierarki_anak':
                    return $this->apiHierarkiAnak($query, $settingGrafik);

                case 'single':
                default:
                    return $this->apiSingle($query, $settingGrafik);
            }
        } catch (\Throwable $e) {
            \Log::error('apiData error: ' . $e->getMessage(), [
                'setting_id' => $settingGrafik->id,
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error'   => 'Gagal memuat data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // ============================================================
    // MODE: single — time series target vs realisasi
    // ============================================================
    protected function apiSingle($query, SettingGrafik $setting)
    {
        $rows = $query->orderBy('tanggal')->get();

        [$labels, $targetArr, $realisasiArr] = $this->agregasiPeriode(
            $rows,
            $setting->periode
        );

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => [
                ['label' => 'Target',    'data' => $targetArr],
                ['label' => 'Realisasi', 'data' => $realisasiArr],
            ],
        ]);
    }

    // ============================================================
    // MODE: perbandingan_akun — multi-select akun dinamis
    // ============================================================
    protected function apiPerbandinganAkun($query, SettingGrafik $setting)
    {
        $akunDipilih = $setting->akun_dipilih ?? [];

        if (empty($akunDipilih)) {
            return response()->json([
                'setting'  => $this->settingMeta($setting),
                'labels'   => [],
                'datasets' => [],
                'warning'  => 'Belum ada akun dipilih di setting.',
            ]);
        }

        // Ambil baris, filter akun yang dipilih
        $rows = $query->whereIn('kd_akun', $akunDipilih)
            ->orderBy('tanggal')
            ->get();

        // Kelompokkan per periode: [periodeKey => [kd_akun => total realisasi]]
        $groups = [];
        foreach ($rows as $r) {
            $tgl = $r->tanggal instanceof \Carbon\Carbon
                ? $r->tanggal
                : \Carbon\Carbon::parse($r->tanggal);

            $key = match ($setting->periode) {
                'mingguan' => $tgl->format('o-\WW'),
                'bulanan'  => $tgl->format('Y-m'),
                'tahunan'  => $tgl->format('Y'),
                default    => $tgl->toDateString(),
            };

            if (! isset($groups[$key])) {
                $groups[$key] = [];
            }
            if (! isset($groups[$key][$r->kd_akun])) {
                $groups[$key][$r->kd_akun] = 0.0;
            }
            $groups[$key][$r->kd_akun] += (float) $r->nilai_realisasi;
        }

        ksort($groups);
        $labels = array_keys($groups);

        // Buat dataset per akun
        $namaMap = Akun::pluck('nama_akun', 'kd_akun');
        $datasets = [];
        foreach ($akunDipilih as $kdAkun) {
            $data = [];
            foreach ($labels as $key) {
                $data[] = $groups[$key][$kdAkun] ?? 0.0;
            }
            $datasets[] = [
                'label'   => ($namaMap[$kdAkun] ?? $kdAkun) . ' (' . $kdAkun . ')',
                'data'    => $data,
                'kd_akun' => $kdAkun,
            ];
        }

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => $datasets,
        ]);
    }

    // ============================================================
    // MODE: pie_antar_entitas — 1 slice = 1 entitas
    // ============================================================
    protected function apiPieAntarEntitas($query, SettingGrafik $setting)
    {
        $rows = $query
            ->selectRaw('kd_entitas, SUM(nilai_realisasi) as total_realisasi')
            ->groupBy('kd_entitas')
            ->orderByDesc('total_realisasi')
            ->get();

        if ($setting->top_n) {
            $rows = $rows->take($setting->top_n);
        }

        $namaMap = Entitas::pluck('nama_entitas', 'kd_entitas');

        $labels    = [];
        $realisasi = [];
        foreach ($rows as $r) {
            $labels[]    = $namaMap[$r->kd_entitas] ?? $r->kd_entitas;
            $realisasi[] = (float) $r->total_realisasi;
        }

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => [
                ['label' => 'Realisasi', 'data' => $realisasi],
            ],
        ]);
    }

    // ============================================================
    // MODE: pie_antar_akun — 1 slice = 1 akun
    // ============================================================
    protected function apiPieAntarAkun($query, SettingGrafik $setting)
    {
        $rows = $query
            ->selectRaw('kd_akun, SUM(nilai_realisasi) as total_realisasi')
            ->groupBy('kd_akun')
            ->orderByDesc('total_realisasi')
            ->get();

        if ($setting->top_n) {
            $rows = $rows->take($setting->top_n);
        }

        $namaMap = Akun::pluck('nama_akun', 'kd_akun');

        $labels    = [];
        $realisasi = [];
        foreach ($rows as $r) {
            $labels[]    = $namaMap[$r->kd_akun] ?? $r->kd_akun;
            $realisasi[] = (float) $r->total_realisasi;
        }

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => [
                ['label' => 'Realisasi', 'data' => $realisasi],
            ],
        ]);
    }

    // ============================================================
    // MODE: pie_target_realisasi — 2 slice: Target vs Realisasi
    // ============================================================
    protected function apiPieTargetRealisasi($query, SettingGrafik $setting)
    {
        $row = $query
            ->selectRaw('SUM(nilai_target) as total_target, SUM(nilai_realisasi) as total_realisasi')
            ->first();

        $target    = (float) ($row->total_target ?? 0);
        $realisasi = (float) ($row->total_realisasi ?? 0);

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => ['Target', 'Realisasi'],
            'datasets' => [
                ['label' => 'Nilai', 'data' => [$target, $realisasi]],
            ],
        ]);
    }

    // ============================================================
    // MODE: antar_entitas — bar perbandingan antar entitas
    // ============================================================
    protected function apiAntarEntitas($query, SettingGrafik $setting)
    {
        $rows = $query
            ->selectRaw('kd_entitas, SUM(nilai_target) as total_target, SUM(nilai_realisasi) as total_realisasi')
            ->groupBy('kd_entitas')
            ->orderByDesc('total_realisasi')
            ->get();

        if ($setting->top_n) {
            $rows = $rows->take($setting->top_n);
        }

        $namaMap = Entitas::pluck('nama_entitas', 'kd_entitas');

        $labels    = [];
        $targets   = [];
        $realisasi = [];
        foreach ($rows as $r) {
            $labels[]    = $namaMap[$r->kd_entitas] ?? $r->kd_entitas;
            $targets[]   = (float) $r->total_target;
            $realisasi[] = (float) $r->total_realisasi;
        }

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => [
                ['label' => 'Target',    'data' => $targets],
                ['label' => 'Realisasi', 'data' => $realisasi],
            ],
        ]);
    }

    // ============================================================
    // MODE: hierarki_anak — induk vs anak
    // ============================================================
    protected function apiHierarkiAnak($query, SettingGrafik $setting)
    {
        $induk = $setting->kd_entitas;

        if (! $induk) {
            return response()->json([
                'setting'  => $this->settingMeta($setting),
                'labels'   => [],
                'datasets' => [],
                'warning'  => 'Mode hierarki butuh kd_entitas induk di setting.',
            ]);
        }

        // 🔽 FIX: kolom di tabel entitas adalah 'induk', bukan 'kd_entitas_induk'
        $anakIds = Entitas::where('induk', $induk)
            ->pluck('kd_entitas')
            ->all();

        $allIds = array_merge([$induk], $anakIds);

        $rows = $query
            ->whereIn('kd_entitas', $allIds)
            ->selectRaw('kd_entitas, SUM(nilai_target) as total_target, SUM(nilai_realisasi) as total_realisasi')
            ->groupBy('kd_entitas')
            ->get();

        $namaMap = Entitas::pluck('nama_entitas', 'kd_entitas');

        $labels    = [];
        $targets   = [];
        $realisasi = [];
        foreach ($rows as $r) {
            $labels[]    = $namaMap[$r->kd_entitas] ?? $r->kd_entitas;
            $targets[]   = (float) $r->total_target;
            $realisasi[] = (float) $r->total_realisasi;
        }

        return response()->json([
            'setting'  => $this->settingMeta($setting),
            'labels'   => $labels,
            'datasets' => [
                ['label' => 'Target',    'data' => $targets],
                ['label' => 'Realisasi', 'data' => $realisasi],
            ],
        ]);
    }

    // ============================================================
    // HELPER: meta setting untuk response
    // ============================================================
    protected function settingMeta(SettingGrafik $setting): array
    {
        return [
            'kode'         => $setting->kode,
            'judul'        => $setting->judul,
            'jenis_grafik' => $setting->jenis_grafik,
            'periode'      => $setting->periode,
            'mode'         => $setting->mode_perbandingan,
            'akun_dipilih' => $setting->akun_dipilih ?? [],   // 🔽 BARU
        ];
    }

    // ============================================================
    // HELPER: Validasi
    // ============================================================
    protected function validasi(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kode' => [
                'required', 'string', 'max:50',
                $ignoreId
                    ? Rule::unique('setting_grafik', 'kode')->ignore($ignoreId)
                    : Rule::unique('setting_grafik', 'kode'),
            ],
            'judul'             => ['required', 'string', 'max:150'],
            'jenis_grafik'      => ['required', 'string', 'in:' . implode(',', array_keys($this->jenisGrafikList()))],
            'mode_perbandingan' => ['nullable', 'string', 'in:' . implode(',', array_keys($this->modePerbandinganList()))],
            'group_akun'        => ['nullable', 'string', 'max:50'],
            'kd_akun'           => ['nullable', 'string', 'max:20', 'exists:akun,kd_akun'],
            'akun_dipilih'      => ['nullable', 'array'],                      // 🔽 BARU
            'akun_dipilih.*'    => ['string', 'exists:akun,kd_akun'],          // 🔽 BARU
            'kd_entitas'        => ['nullable', 'string', 'max:10', 'exists:entitas,kd_entitas'],
            'periode'           => ['required', 'string', 'in:' . implode(',', array_keys($this->periodeList()))],
            'top_n'             => ['nullable', 'integer', 'min:1'],
            'opsi'              => ['nullable', 'array'],
            'opsi.*'            => ['string', 'max:50'],
            'urutan'            => ['required', 'integer', 'min:0'],
            'aktif'             => ['nullable', 'boolean'],
        ], [
            'kode.unique'         => 'Kode grafik sudah dipakai. Gunakan kode lain.',
            'jenis_grafik.in'     => 'Jenis grafik tidak valid.',
            'periode.in'          => 'Periode tidak valid.',
            'kd_akun.exists'      => 'Akun tidak ditemukan.',
            'akun_dipilih.*.exists' => 'Salah satu akun yang dipilih tidak ditemukan.',
            'kd_entitas.exists'   => 'Entitas tidak ditemukan.',
        ]);
    }

    // ============================================================
    // HELPER: Daftar jenis grafik
    // ============================================================
    protected function jenisGrafikList(): array
    {
        return [
            'line'     => 'Line',
            'bar'      => 'Bar',
            'area'     => 'Area',
            'pie'      => 'Pie',
            'doughnut' => 'Doughnut',
        ];
    }

    // ============================================================
    // HELPER: Daftar periode
    // ============================================================
    protected function periodeList(): array
    {
        return [
            'harian'   => 'Harian',
            'mingguan' => 'Mingguan',
            'bulanan'  => 'Bulanan',
            'tahunan'  => 'Tahunan',
        ];
    }

    // ============================================================
    // HELPER: Daftar mode perbandingan
    // ============================================================
    protected function modePerbandinganList(): array
    {
        return [
            'single'               => 'Single (1 entitas, time series)',
            'antar_entitas'        => 'Antar Entitas (bar perbandingan)',
            'pie_antar_entitas'    => 'Pie Antar Entitas (proporsi antar cabang)',
            'pie_antar_akun'       => 'Pie Antar Akun (proporsi antar jenis biaya)',
            'pie_target_realisasi' => 'Pie Target vs Realisasi (2 slice)',
            'hierarki_anak'        => 'Hierarki Anak dari Induk',
            'perbandingan_akun'    => 'Perbandingan Akun (pilih akun dinamis)',
        ];
    }

    // ============================================================
    // HELPER: Agregasi per periode
    // ============================================================
    protected function agregasiPeriode($rows, string $periode): array
    {
        $groups = [];

        foreach ($rows as $r) {
            $tgl = $r->tanggal instanceof \Carbon\Carbon
                ? $r->tanggal
                : \Carbon\Carbon::parse($r->tanggal);

            $key = match ($periode) {
                'mingguan' => $tgl->format('o-\WW'),
                'bulanan'  => $tgl->format('Y-m'),
                'tahunan'  => $tgl->format('Y'),
                default    => $tgl->toDateString(),
            };

            if (! isset($groups[$key])) {
                $groups[$key] = ['target' => 0.0, 'realisasi' => 0.0];
            }
            $groups[$key]['target']    += (float) ($r->nilai_target ?? 0);
            $groups[$key]['realisasi'] += (float) ($r->nilai_realisasi ?? 0);
        }

        ksort($groups);

        return [
            array_keys($groups),
            array_map(fn($g) => $g['target'],    $groups),
            array_map(fn($g) => $g['realisasi'], $groups),
        ];
    }
}