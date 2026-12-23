<?php

namespace App\Http\Controllers;

use App\Models\GrafikAnalisis;
use App\Models\SettingGrafik;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GrafikAnalisisController extends Controller
{
    public function __construct(private AiService $ai) {}

    // GET: ambil analisis tersimpan untuk setting + periode
    public function show(Request $request, SettingGrafik $settingGrafik)
    {
        $tglAwal  = $request->get('tanggal_awal');
        $tglAkhir = $request->get('tanggal_akhir');

        $analisis = GrafikAnalisis::where('setting_grafik_id', $settingGrafik->id)
            ->when($tglAwal,  fn($q) => $q->whereDate('tanggal_awal', $tglAwal))
            ->when($tglAkhir, fn($q) => $q->whereDate('tanggal_akhir', $tglAkhir))
            ->latest('id')
            ->first();

        return response()->json([
            'analisis'        => $analisis?->analisis ?? '',
            'ai_generated_at' => $analisis?->ai_generated_at?->toIso8601String(),
            'ai_model'        => $analisis?->ai_model,
            'laporan_id'      => $analisis?->laporan_id,
        ]);
    }

    // POST: simpan textarea manual
    public function save(Request $request, SettingGrafik $settingGrafik)
    {
        $validated = $request->validate([
            'analisis'      => ['nullable', 'string'],
            'tanggal_awal'  => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date'],
            'laporan_id'    => ['nullable', 'integer', 'exists:laporan,id'],
        ]);

        $analisis = GrafikAnalisis::updateOrCreate(
            [
                'setting_grafik_id' => $settingGrafik->id,
                'tanggal_awal'      => $validated['tanggal_awal'] ?? null,
                'tanggal_akhir'     => $validated['tanggal_akhir'] ?? null,
            ],
            [
                'analisis'   => $validated['analisis'] ?? '',
                'laporan_id' => $validated['laporan_id'] ?? null,
                'user_id'    => Auth::id(),
            ]
        );

        return response()->json([
            'ok'         => true,
            'analisis'   => $analisis->analisis,
            'laporan_id' => $analisis->laporan_id,
            'updated_at' => $analisis->updated_at?->toIso8601String(),
        ]);
    }

    // POST: generate via AI
    public function generateAi(Request $request, SettingGrafik $settingGrafik)
    {
        $validated = $request->validate([
            'chart_data'    => ['required', 'array'],
            'tanggal_awal'  => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date'],
            'laporan_id'    => ['nullable', 'integer', 'exists:laporan,id'],
        ]);

        $chartData = $validated['chart_data'];
        $labels    = $chartData['labels'] ?? [];
        $datasets  = $chartData['datasets'] ?? [];

        $prompt  = "Analisis grafik berikut:\n";
        $prompt .= "Judul: {$settingGrafik->judul}\n";
        $prompt .= "Kode: {$settingGrafik->kode}\n";
        $prompt .= "Jenis: {$settingGrafik->jenis_grafik}\n";
        $prompt .= "Mode: {$settingGrafik->mode_perbandingan}\n";
        $prompt .= "Periode: {$settingGrafik->periode}\n";

        if (! empty($validated['tanggal_awal']) || ! empty($validated['tanggal_akhir'])) {
            $prompt .= "Rentang: "
                . ($validated['tanggal_awal'] ?? 'awal')
                . " s/d "
                . ($validated['tanggal_akhir'] ?? 'akhir') . "\n";
        }

        $prompt .= "\nData:\n";
        $prompt .= "Labels: " . json_encode($labels) . "\n";

        foreach ($datasets as $ds) {
            $prompt .= "Dataset '{$ds['label']}': " . json_encode($ds['data'] ?? []) . "\n";
        }

        $prompt .= "\nBerikan analisis:\n";
        $prompt .= "1. Ringkasan tren/komposisi\n";
        $prompt .= "2. Poin penting (capaian, gap, anomali)\n";
        $prompt .= "3. Rekomendasi tindakan\n";
        $prompt .= "Gunakan format poin-poin yang ringkas.";

        try {
            $result = $this->ai->chat($prompt);

            $analisis = GrafikAnalisis::updateOrCreate(
                [
                    'setting_grafik_id' => $settingGrafik->id,
                    'tanggal_awal'      => $validated['tanggal_awal'] ?? null,
                    'tanggal_akhir'     => $validated['tanggal_akhir'] ?? null,
                ],
                [
                    'analisis'        => $result['content'],
                    'laporan_id'      => $validated['laporan_id'] ?? null,
                    'ai_model'        => $result['model'],
                    'ai_generated_at' => now(),
                    'user_id'         => Auth::id(),
                ]
            );

            return response()->json([
                'ok'           => true,
                'analisis'     => $analisis->analisis,
                'laporan_id'   => $analisis->laporan_id,
                'model'        => $analisis->ai_model,
                'generated_at' => $analisis->ai_generated_at?->toIso8601String(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => 'Gagal generate AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}