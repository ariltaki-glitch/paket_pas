<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BandingkanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alt' => ['required', 'array', 'max:5'],
            'alt.*.nama' => ['nullable', 'string', 'max:30'],
            'alt.*.kuota' => ['nullable', 'integer'],
            'alt.*.harga' => ['nullable', 'integer'],
            'alt.*.masa_aktif' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'alt.required' => 'Isi minimal 2 alternatif.',
            'alt.max' => 'Maksimal 5 alternatif.',
            'alt.*.nama.max' => 'Nama alternatif maksimal 30 karakter.',
            'alt.*.kuota.integer' => 'Kuota harus berupa bilangan bulat (tanpa titik).',
            'alt.*.harga.integer' => 'Harga harus berupa bilangan bulat (tanpa titik).',
            'alt.*.masa_aktif.integer' => 'Masa aktif harus berupa bilangan bulat.',
        ];
    }
}
