<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PilihPaketRequest extends FormRequest
{
    /**
     * Semua pengunjung boleh memakai fitur ini tanpa login.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi hanya memeriksa tipe data. Pengecekan rentang 1-60 GB
     * dilakukan oleh PaketService.
     */
    public function rules(): array
    {
        return ['gb' => ['required', 'integer']];
    }

    public function messages(): array
    {
        return [
            'gb.required' => 'Kebutuhan kuota wajib diisi.',
            'gb.integer' => 'Kebutuhan kuota harus berupa bilangan bulat (contoh: 12).',
        ];
    }
}
