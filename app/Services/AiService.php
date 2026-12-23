<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    public function chat(string $prompt, array $options = []): array
    {
        $endpoint = config('services.ai.endpoint');
        $model    = $options['model'] ?? config('services.ai.model');
        $apiKey   = config('services.ai.api_key');
        $timeout  = (int) config('services.ai.timeout', 180);

        $payload = [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Anda adalah analis keuangan yang membantu menganalisis data target dan realisasi keuangan. Berikan analisis ringkas, jelas, dan actionable dalam Bahasa Indonesia.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => 0.7,
            'stream' => false,
        ];

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post($endpoint, $payload);

            if (! $response->successful()) {
                Log::error('AI request failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                throw new \RuntimeException('AI request failed: HTTP ' . $response->status());
            }

            $json = $response->json();
            $content = $json['choices'][0]['message']['content'] ?? null;

            if (! $content) {
                throw new \RuntimeException('AI response tidak mengandung konten.');
            }

            return [
                'content' => $content,
                'model'   => $model,
            ];
        } catch (\Throwable $e) {
            Log::error('AiService error: ' . $e->getMessage());
            throw $e;
        }
    }
}