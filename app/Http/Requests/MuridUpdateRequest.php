<?php

namespace App\Http\Requests;

use App\Enums\JenisKelamin;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi input pas ngedit murid; NIS boleh sama dengan milik sendiri.
class MuridUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $raw = trim((string) $this->input('no_telp'));

        if (preg_match('/[^0-9+\s().-]/', $raw)) {
            return;
        }

        $this->merge(['no_telp' => PhoneNumber::normalize($raw)]);
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'digits_between:1,20', Rule::unique('murids', 'nis')->ignore($this->route('murid'))],
            'nama' => ['required', 'string', 'max:255'],
            'rombel_id' => ['required', 'integer', 'exists:rombels,id'],
            'rayon_id' => ['required', 'integer', 'exists:rayons,id'],
            'alamat' => ['required', 'string'],
            'no_telp' => ['required', 'string', 'max:16', 'regex:/^\+628[0-9]{7,11}$/'],
            'jenis_kelamin' => ['required', Rule::enum(JenisKelamin::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits_between' => 'NIS hanya boleh berisi angka, maksimal 20 digit.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'rombel_id.required' => 'Rombel wajib dipilih.',
            'rombel_id.exists' => 'Rombel yang dipilih tidak valid.',
            'rayon_id.required' => 'Rayon wajib dipilih.',
            'rayon_id.exists' => 'Rayon yang dipilih tidak valid.',
            'no_telp.required' => 'No. telepon wajib diisi.',
            'no_telp.regex' => 'No. telepon harus diawali angka 8 dan maksimal 12 digit, contoh: 81234567890.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
        ];
    }
}
