<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKomplainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal'   => ['required', 'date'],
            'uraian'    => ['required', 'string', 'max:225'],
            'kategori'  => ['required', 'string', 'max:25'],
            'prioritas' => ['required', 'string', 'max:15'],
            'sumber'    => ['required', 'string', 'max:25'],
            'status'    => ['required', 'integer', 'in:0,1,2,3'],
        ];
    }
}