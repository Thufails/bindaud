<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('produk');
        return [
            'kd_produk'   => ['required', 'string', 'max:20', Rule::unique('produk', 'kd_produk')->ignore($id, 'kd_produk')],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
        ];
    }
}