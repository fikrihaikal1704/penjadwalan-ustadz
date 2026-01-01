<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gambar' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:5120', // 5MB
                'dimensions:max_width=5000,max_height=5000',
            ],
            'judul' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:ustadz,masjid'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'gambar.required' => 'Foto harus diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, GIF, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 5MB.',
            'gambar.dimensions' => 'Dimensi gambar terlalu besar. Maksimal 5000x5000 piksel.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'type.required' => 'Tipe galeri harus dipilih.',
            'type.in' => 'Tipe galeri tidak valid.',
        ];
    }
}
