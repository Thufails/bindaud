<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kd_produk'   => ['required', 'string', 'max:20', 'unique:produk,kd_produk'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'kd_produk.unique' => 'Kode produk sudah dipakai.',
        ];
    }
}