<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRealisasiAkunLainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kd_entitas'   => 'required|exists:entitas,kd_entitas',
            'kd_akun_lain' => [
                'required',
                Rule::exists('akun_lain', 'kd_akun_lain')->where('aktif', 'Y'),
            ],
            'tanggal_awal'        => 'required|date',
            'tanggal_akhir'       => 'required|date|after_or_equal:tanggal_awal',
            'mode'                => 'required|in:harian,bulanan',
            'nilai_realisasi'     => 'required|numeric|min:0',
            'nilai_per_tanggal'   => 'required|array',
            'nilai_per_tanggal.*' => 'numeric|min:0',
            'keterangan'          => 'nullable|string|max:500',
        ];
    }
}