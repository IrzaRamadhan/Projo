<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization handled by middleware
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        // Rules untuk complete maintenance (submit form)
        if ($this->isMethod('POST') && $this->route()->named('assets.maintenance.complete')) {
            $rules = [
                // Data maintenance yang wajib
                'harga_pemeliharaan' => 'required|numeric|min:0',
                'keterangan_pemeliharaan' => 'required|string|max:1000',
                'bukti_pemeliharaan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // max 5MB
                
                // Data asset yang dapat diupdate (sesuai requirement)
                'nama_asset' => 'sometimes|string|max:255',
                'kode_bmd' => 'sometimes|string|max:100',
                'nomor_seri' => 'sometimes|string|max:100',
                'kategori' => 'sometimes|in:ti,non-ti',
                'lokasi_id' => 'sometimes|exists:lokasis,id',
                'dinas_id' => 'sometimes|exists:dinas,id',
                'periode_pemeliharaan' => 'sometimes|in:3,6,12',
            ];
        }

        // Rules untuk start maintenance (optional data)
        if ($this->isMethod('POST') && $this->route()->named('assets.maintenance.start')) {
            $rules = [
                'notes' => 'nullable|string|max:500',
            ];
        }

        return $rules;
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'harga_pemeliharaan' => 'Harga Pemeliharaan',
            'keterangan_pemeliharaan' => 'Keterangan Pemeliharaan',
            'bukti_pemeliharaan' => 'Bukti Pemeliharaan',
            'nama_asset' => 'Nama Asset',
            'kode_bmd' => 'Kode BMD',
            'nomor_seri' => 'Nomor Seri',
            'kategori' => 'Kategori',
            'lokasi_id' => 'Lokasi',
            'dinas_id' => 'Dinas',
            'periode_pemeliharaan' => 'Periode Pemeliharaan',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'harga_pemeliharaan.required' => 'Harga pemeliharaan wajib diisi.',
            'harga_pemeliharaan.numeric' => 'Harga pemeliharaan harus berupa angka.',
            'harga_pemeliharaan.min' => 'Harga pemeliharaan minimal 0.',
            'keterangan_pemeliharaan.required' => 'Keterangan pemeliharaan wajib diisi.',
            'keterangan_pemeliharaan.max' => 'Keterangan pemeliharaan maksimal 1000 karakter.',
            'bukti_pemeliharaan.file' => 'Bukti pemeliharaan harus berupa file.',
            'bukti_pemeliharaan.mimes' => 'Bukti pemeliharaan harus berformat jpg, jpeg, png, atau pdf.',
            'bukti_pemeliharaan.max' => 'Ukuran file bukti pemeliharaan maksimal 5MB.',
        ];
    }
}
