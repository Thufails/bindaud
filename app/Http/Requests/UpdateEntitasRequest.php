<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEntitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('entitas');
        return [
            'kd_entitas'   => ['required', 'string', 'max:10', Rule::unique('entitas', 'kd_entitas')->ignore($id, 'kd_entitas')],
            'nama_entitas' => ['required', 'string', 'max:100'],
            'induk'        => ['nullable', 'string', 'exists:entitas,kd_entitas', 'not_in:'.$id],
            'aktif'        => ['required', 'in:Y,N'],
        ];
    }
}