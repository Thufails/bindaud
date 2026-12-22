<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kd_akun'    => ['required', 'string', 'max:10', 'unique:akun,kd_akun'],
            'nama_akun'  => ['required', 'string', 'max:100'],
            'induk'      => ['nullable', 'string', 'exists:akun,kd_akun'],
            'urutan'     => ['required', 'string', 'regex:/^\d+(,\d+)*$/'],
            'operasi'    => ['required', 'in:+,-'],
            'group_akun' => ['nullable', 'string', 'max:50'],
            'aktif'      => ['required', 'in:Y,N'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'urutan.regex' => 'Format urutan harus angka dipisah koma, contoh: 1,2 atau 9,8.',
        ];
    }
}