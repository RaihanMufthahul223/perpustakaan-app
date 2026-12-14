<?php

namespace App\Http\Requests;

use App\Models\Buku;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBukuRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:200'],
            'pengarang' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'sumber_dana' => ['required', 'string', Rule::in(Buku::SUMBER_DANA)],
            'lokasi_rak_default' => ['required', 'string', 'max:30'],
            'jumlah_eksemplar' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul buku wajib diisi.',
            'pengarang.required' => 'Pengarang wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'sumber_dana.required' => 'Sumber dana wajib dipilih.',
            'sumber_dana.in' => 'Sumber dana tidak valid.',
            'lokasi_rak_default.required' => 'Lokasi rak wajib diisi.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksemplar.integer' => 'Jumlah eksemplar harus berupa angka.',
            'jumlah_eksemplar.min' => 'Jumlah eksemplar minimal 1.',
            'jumlah_eksemplar.max' => 'Jumlah eksemplar maksimal 100 per pengadaan.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'lokasi_rak_default' => 'lokasi rak',
            'jumlah_eksemplar' => 'jumlah eksemplar',
            'sumber_dana' => 'sumber dana',
        ];
    }
}
