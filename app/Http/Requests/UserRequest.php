<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $isUpdate = $user !== null;
        $userId = $isUpdate ? $user->id : null;

        return [
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'password'  => $isUpdate
                ? ['nullable', 'confirmed', Password::min(5)]
                : ['required', 'confirmed', Password::min(5)],
            'level'     => ['required', Rule::in(User::LEVELS)],
            'aktif'     => ['nullable', 'boolean'],
            'kd_entitas'=> ['nullable', 'array'],
            'kd_entitas.*' => ['string', 'exists:entitas,kd_entitas'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah dipakai user lain.',
            'level.in'     => 'Level tidak valid.',
        ];
    }
}