<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalisisService
{
    /**
     * Kirim prompt + data grafik ke AI, return teks respons.
     */
    public function analisis(array $dataGrafik, string $promptUser, string $konteks = ''): array
    {
        $endpoint = config('services.ai.endpoint') ?? env('AI_ENDPOINT');
        $model    = config('services.ai.model')    ?? env('AI_MODEL', 'llama3.2');
        $timeout  = (int) (config('services.ai.timeout') ?? env('AI_TIMEOUT', 120));
        $apiKey   = config('services.ai.api_key')  ?? env('AI_API_KEY', '');

        if (! $endpoint) {
            return [
                'success' => false,
                'error'   => 'AI endpoint belum dikonfigurasi di .env (AI_ENDPOINT).',
            ];
        }

        // Susun prompt final — sertakan data grafik & konteks
        $promptFinal = $this->susunPrompt($dataGrafik, $promptUser, $konteks);

        try {
            $isOllama = str_contains($endpoint, '/api/generate') || str_contains($endpoint, '/api/chat');

            if ($isOllama) {
                $payload = [
                    'model'  => $model,
                    'prompt' => $promptFinal,
                    'stream' => false,
                    'options' => [
                        'temperature' => 0.3,
                        'num_predict' => 1024,
                    ],
                ];
            } else {
                // OpenAI-compatible
                $payload = [
                    'model'    => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'Anda adalah analis keuangan yang membantu menganalisis target dan realisasi. Jawab dalam bahasa Indonesia, ringkas, dan actionable.'],
                        ['role' => 'user',   'content' => $promptFinal],
                    ],
                    'temperature' => 0.3,
                    'max_tokens'  => 1024,
                ];
            }

            $http = Http::timeout($timeout)
            ->acceptJson()
            ->withOptions([
                'verify' => storage_path('app/ai-ca.pem'),
            ]);

            if ($apiKey) {
                $http = $http->withHeaders(['Authorization' => 'Bearer ' . $apiKey]);
            }

            $response = $http->post($endpoint, $payload);

            if (! $response->successful()) {
                Log::error('AI request failed: ' . $response->status(), ['body' => $response->body()]);
                return [
                    'success' => false,
                    'error'   => 'AI merespons dengan status ' . $response->status(),
                ];
            }

            $json = $response->json();

            // Ekstrak teks respons
            $teks = $json['response']
                ?? $json['message']['content']
                ?? $json['choices'][0]['message']['content']
                ?? null;

            if (! $teks) {
                return [
                    'success' => false,
                    'error'   => 'Respons AI tidak dikenali.',
                    'raw'     => $json,
                ];
            }

            return [
                'success' => true,
                'teks'    => trim($teks),
                'model'   => $model,
            ];

        } catch (\Throwable $e) {
            Log::error('AI exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => 'Gagal menghubungi AI: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Susun prompt final — sisipkan data grafik & konteks.
     */
    private function susunPrompt(array $dataGrafik, string $promptUser, string $konteks): string
    {
        $teksData = $this->formatDataGrafik($dataGrafik);

        return <<<PROMPT
Anda adalah analis keuangan yang membantu menganalisis data target dan realisasi.

{$konteks}

DATA GRAFIK:
{$teksData}

PERTANYAAN / INSTRUKSI USER:
{$promptUser}

Jawab dalam bahasa Indonesia, ringkas, dan berikan insight yang actionable.
PROMPT;
    }

    /**
     * Format data grafik jadi teks tabel yang mudah dibaca AI.
     */
    private function formatDataGrafik(array $dataGrafik): string
    {
        $lines = [];
        $judul = $dataGrafik['judul'] ?? 'Grafik';
        $periode = $dataGrafik['periode'] ?? '-';
        $entitas = $dataGrafik['kd_entitas'] ?? '-';

        $lines[] = "Judul: {$judul}";
        $lines[] = "Entitas: {$entitas}";
        $lines[] = "Periode: {$periode}";
        $lines[] = '';

        $labels = $dataGrafik['labels'] ?? [];
        $datasets = $dataGrafik['datasets'] ?? [];

        if (empty($labels) || empty($datasets)) {
            $lines[] = '(Tidak ada data)';
            return implode("\n", $lines);
        }

        // Header tabel
        $header = ['Label'];
        foreach ($datasets as $ds) {
            $header[] = $ds['label'] ?? '-';
        }
        $lines[] = implode(' | ', $header);
        $lines[] = str_repeat('-', 60);

        // Baris data
        foreach ($labels as $i => $label) {
            $row = [$label];
            foreach ($datasets as $ds) {
                $val = $ds['data'][$i] ?? 0;
                $row[] = is_numeric($val) ? number_format((float) $val, 0, ',', '.') : $val;
            }
            $lines[] = implode(' | ', $row);
        }

        return implode("\n", $lines);
    }
}