<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'tanggal'      => ['required', 'date'],
            'kd_entitas'   => ['required', 'exists:entitas,kd_entitas'],
            'kd_produk'    => ['required', 'exists:produk,kd_produk'],
            'qty'          => ['required', 'numeric', 'min:0.01'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'keterangan'   => ['nullable', 'string', 'max:500'],
        ];
    }
}