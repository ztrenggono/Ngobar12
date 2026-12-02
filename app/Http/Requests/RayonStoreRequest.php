<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validasi input rayon baru.
class RayonStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rayon' => ['required', 'string', 'max:255', 'unique:rayons,rayon'],
        ];
    }
}
