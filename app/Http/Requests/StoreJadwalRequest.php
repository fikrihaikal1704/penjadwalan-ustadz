<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJadwalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMasjid();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'waktu' => ['required', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'ustadz_id.required' => 'Pilih Ustadz/Ustadzah terlebih dahulu.',
            'ustadz_id.exists' => 'Ustadz/Ustadzah yang dipilih tidak valid.',
            'kategori_id.required' => 'Pilih kategori tema ceramah terlebih dahulu.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal jadwal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'waktu.required' => 'Waktu jadwal harus diisi.',
            'waktu.date_format' => 'Format waktu tidak valid. Gunakan format HH:MM.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
