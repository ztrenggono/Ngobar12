<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi input pas ngedit rombel.
class RombelUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rombel' => ['required', 'string', 'max:255', Rule::unique('rombels', 'rombel')->ignore($this->route('rombel'))],
        ];
    }
}
