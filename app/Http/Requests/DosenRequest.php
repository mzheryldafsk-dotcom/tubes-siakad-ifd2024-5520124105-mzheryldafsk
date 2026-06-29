<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $nidn = $this->route('dosen');

        return [
            'nidn' => ['required', 'max:10', Rule::unique('dosen', 'nidn')->ignore($nidn, 'nidn')],
            'nama' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.max' => 'NIDN maksimal 10 karakter.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
            'nama.required' => 'Nama dosen wajib diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
        ];
    }
}
