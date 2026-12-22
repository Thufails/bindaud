<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAkunLainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kd_akun_lain'   => ['required', 'string', 'max:20', 'unique:akun_lain,kd_akun_lain'],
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