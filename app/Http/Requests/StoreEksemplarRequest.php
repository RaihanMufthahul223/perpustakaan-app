<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEksemplarRequest extends FormRequest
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
            'jumlah_eksemplar' => ['required', 'integer', 'min:1', 'max:100'],
            'lokasi_rak' => ['nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksemplar.integer' => 'Jumlah eksemplar harus berupa angka.',
            'jumlah_eksemplar.min' => 'Jumlah eksemplar minimal 1.',
            'jumlah_eksemplar.max' => 'Jumlah eksemplar maksimal 100 per penambahan.',
        ];
    }
}
