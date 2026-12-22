<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTargetRealisasiAkunLainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $model = $this->route('targetRealisasiAkunLain');
        $akunSaatIni = $model?->kd_akun_lain;

        return [
            'kd_entitas'   => 'required|exists:entitas,kd_entitas',
            'kd_akun_lain' => [
                'required',
                Rule::exists('akun_lain', 'kd_akun_lain')->where(function ($q) use ($akunSaatIni) {
                    $q->where('aktif', 'Y')
                      ->orWhere('kd_akun_lain', $akunSaatIni);
                }),
            ],
            'tanggal'         => 'required|date',
            'nilai_target'    => 'nullable|numeric|min:0',
            'nilai_realisasi' => 'nullable|numeric|min:0',
            'keterangan'      => 'nullable|string|max:500',
        ];
    }
}