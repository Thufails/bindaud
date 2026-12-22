<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kd_entitas'   => ['required', 'string', 'max:10', 'unique:entitas,kd_entitas'],
            'nama_entitas' => ['required', 'string', 'max:100'],
            'induk'        => ['nullable', 'string', 'exists:entitas,kd_entitas'],
            'aktif'        => ['required', 'in:Y,N'],
        ];
    }

    public function messages(): array
    {
        return [
            'kd_entitas.unique' => 'Kode entitas sudah dipakai.',
            'induk.exists'      => 'Entitas induk tidak ditemukan.',
        ];
    }
}