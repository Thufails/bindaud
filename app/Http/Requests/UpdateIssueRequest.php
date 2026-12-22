<?php
// app/Http/Requests/StoreIssueRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kd_user' => ['nullable', 'exists:users,id'],
            'tanggal' => ['required', 'date'],
            'uraian'  => ['required', 'string', 'max:255'],
            'status'  => ['required', 'integer', 'in:0,1,2,3'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal issue wajib diisi.',
            'uraian.required'  => 'Uraian issue wajib diisi.',
            'status.required'  => 'Status wajib dipilih.',
        ];
    }
}