<?php

namespace App\Http\Controllers;

use App\Services\AiAnalisisService;
use Illuminate\Http\Request;

class AiAnalisisController extends Controller
{
    public function __construct(private AiAnalisisService $ai) {}

    public function analisis(Request $request)
    {
        $validated = $request->validate([
            'prompt'      => ['required', 'string', 'max:2000'],
            'konteks'     => ['nullable', 'string', 'max:1000'],
            'data_grafik' => ['required', 'array'],
            'data_grafik.judul'    => ['nullable', 'string'],
            'data_grafik.periode'  => ['nullable', 'string'],
            'data_grafik.kd_entitas' => ['nullable', 'string'],
            'data_grafik.labels'   => ['required', 'array'],
            'data_grafik.datasets' => ['required', 'array'],
        ]);

        $hasil = $this->ai->analisis(
            $validated['data_grafik'],
            $validated['prompt'],
            $validated['konteks'] ?? ''
        );

        return response()->json($hasil);
    }
}