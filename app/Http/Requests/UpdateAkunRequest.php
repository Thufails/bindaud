<?php

namespace App\Http\Requests;

use App\Models\Akun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('akun');
        return [
            'kd_akun'    => ['required', 'string', 'max:10', Rule::unique('akun', 'kd_akun')->ignore($id, 'kd_akun')],
            'nama_akun'  => ['required', 'string', 'max:100'],
            'induk'      => ['nullable', 'string', 'exists:akun,kd_akun', 'not_in:'.$id],
            'urutan'     => ['required', 'string', 'regex:/^\d+(,\d+)*$/'],
            'operasi'    => ['required', 'in:+,-'],
            'group_akun' => ['nullable', 'string', 'max:50'],
            'aktif'      => ['required', 'in:Y,N'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $id = $this->route('akun');
            $induk = $this->input('induk');
            if ($induk && $this->isCircular($id, $induk)) {
                $v->errors()->add('induk', 'Induk tidak boleh dirinya sendiri atau turunannya.');
            }
        });
    }

    private function isCircular(string $id, string $induk): bool
    {
        if ($id === $induk) return true;
        $current = $induk;
        $guard = 0;
        while ($current && $guard++ < 100) {
            $akun = Akun::find($current);
            if (! $akun || ! $akun->induk) return false;
            if ($akun->induk === $id) return true;
            $current = $akun->induk;
        }
        return false;
    }
}