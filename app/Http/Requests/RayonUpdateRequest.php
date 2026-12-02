<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi input pas ngedit rayon.
class RayonUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rayon' => ['required', 'string', 'max:255', Rule::unique('rayons', 'rayon')->ignore($this->route('rayon'))],
        ];
    }
}
