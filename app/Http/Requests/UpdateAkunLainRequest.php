<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAkunLainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // Ambil model dari route binding (parameter: akunLain)
        $akunLain = $this->route('akunLain');

        // Kalau route binding mengembalikan objek model
        $id = $akunLain instanceof \App\Models\AkunLain
            ? $akunLain->kd_akun_lain
            : $akunLain;   // fallback kalau string

        return [
            'kd_akun_lain'   => [
                'required', 'string', 'max:20',
                Rule::unique('akun_lain', 'kd_akun_lain')->ignore($id, 'kd_akun_lain'),
            ],
            'nama_akun_lain' => ['required', 'string', 'max:150'],
            'keterangan'     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'kd_akun_lain.unique' => 'Kode akun lain sudah dipakai.',
        ];
    }
}