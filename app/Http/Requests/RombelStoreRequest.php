<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validasi input rombel baru.
class RombelStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rombel' => ['required', 'string', 'max:255', 'unique:rombels,rombel'],
        ];
    }
}
