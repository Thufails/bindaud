<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'uraian'  => ['required', 'string', 'max:255'],
            'status'  => ['required', 'integer', 'in:0,1,2,3'],
        ];
    }
}