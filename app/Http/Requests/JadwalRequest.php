<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_matakuliah' => ['required', 'exists:matakuliah,kode_matakuliah'],
            'nidn' => ['required', 'exists:dosen,nidn'],
            'kelas' => ['required', 'max:1', 'in:A,B,C,D'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam' => ['required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Mata kuliah wajib dipilih.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
            'nidn.required' => 'Dosen wajib dipilih.',
            'nidn.exists' => 'Dosen tidak ditemukan.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'kelas.in' => 'Kelas harus A, B, C, atau D.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari tidak valid.',
            'jam.required' => 'Jam wajib diisi.',
            'jam.date_format' => 'Format jam harus HH:MM.',
        ];
    }
}
