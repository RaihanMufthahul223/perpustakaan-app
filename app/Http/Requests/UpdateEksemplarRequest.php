<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEksemplarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kondisi_fisik' => ['required', 'string', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'lokasi_rak' => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kondisi_fisik.required' => 'Kondisi fisik wajib dipilih.',
            'kondisi_fisik.in' => 'Kondisi fisik tidak valid.',
            'lokasi_rak.required' => 'Lokasi rak wajib diisi.',
        ];
    }
}
