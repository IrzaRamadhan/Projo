<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'kode_bmd' => 'nullable|string|max:50|unique:assets,kode_bmd,' . ($this->route('asset') ? $this->route('asset') : 'NULL'),
            'nomor_seri' => 'nullable|string|max:100|unique:assets,nomor_seri,' . ($this->route('asset') ? $this->route('asset') : 'NULL'),
            'nama_aset' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'required|exists:sub_kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggungjawab' => 'required|exists:users,id',
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'vendor_id' => 'required|exists:vendors,id',
            'tanggal_perolehan' => 'required|date|before_or_equal:today',
            // 'tanggal_pemeliharaan' => 'required|date|before_or_equal:today',
            'periode_pemeliharaan' => ['required', Rule::in(['3', '6', '12'])],
            'nilai_perolehan' => 'required|numeric|min:0',
            'kondisi' => ['required', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['nullable', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus', 'pending', 'ditolak'])], // Made nullable, auto-set by system
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url|max:255',
            'keterangan' => 'nullable|string',
        ];

        // Add remove_file validation rule for update requests
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['remove_file'] = 'nullable|boolean';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_bmd.string' => 'Kode BMD harus berupa teks.',
            'kode_bmd.max' => 'Kode BMD tidak boleh lebih dari 50 karakter.',
            'kode_bmd.unique' => 'Kode BMD sudah digunakan untuk asset lain.',
            'nomor_seri.string' => 'Nomor seri harus berupa teks.',
            'nomor_seri.max' => 'Nomor seri tidak boleh lebih dari 100 karakter.',
            'nomor_seri.unique' => 'Nomor seri sudah digunakan untuk asset lain.',
            'nama_aset.required' => 'Nama asset wajib diisi.',
            'nama_aset.string' => 'Nama asset harus berupa teks.',
            'nama_aset.max' => 'Nama asset tidak boleh lebih dari 255 karakter.',
            'kategori.required' => 'Kategori asset wajib dipilih.',
            'kategori.in' => 'Kategori asset harus berupa TI atau Non-TI.',
            'sub_kategori_id.required' => 'Sub kategori wajib dipilih.',
            'sub_kategori_id.exists' => 'Sub kategori yang dipilih tidak valid.',
            'lokasi_id.required' => 'Lokasi wajib dipilih.',
            'lokasi_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'penanggungjawab.required' => 'Penanggung jawab wajib dipilih.',
            'penanggungjawab.exists' => 'Penanggung jawab yang dipilih tidak valid.',
            'dinas_id.required' => 'Dinas wajib dipilih.',
            'dinas_id.exists' => 'Dinas yang dipilih tidak valid.',
            'vendor_id.required' => 'Vendor wajib dipilih.',
            'vendor_id.exists' => 'Vendor yang dipilih tidak valid.',
            'tanggal_perolehan.required' => 'Tanggal perolehan wajib diisi.',
            'tanggal_perolehan.date' => 'Tanggal perolehan harus berupa tanggal yang valid.',
            'tanggal_perolehan.before_or_equal' => 'Tanggal perolehan tidak boleh melebihi hari ini.',
            'tanggal_pemeliharaan.required' => 'Tanggal pemeliharaan wajib diisi.',
            'tanggal_pemeliharaan.date' => 'Tanggal pemeliharaan harus berupa tanggal yang valid.',
            'tanggal_pemeliharaan.before_or_equal' => 'Tanggal pemeliharaan tidak boleh melebihi hari ini.',
            'periode_pemeliharaan.required' => 'Periode pemeliharaan wajib dipilih.',
            'periode_pemeliharaan.in' => 'Periode pemeliharaan harus 3, 6, atau 12 bulan.',
            'nilai_perolehan.required' => 'Nilai perolehan wajib diisi.',
            'nilai_perolehan.numeric' => 'Nilai perolehan harus berupa angka.',
            'nilai_perolehan.min' => 'Nilai perolehan tidak boleh kurang dari 0.',
            'kondisi.required' => 'Kondisi asset wajib dipilih.',
            'kondisi.in' => 'Kondisi asset harus berupa baik, rusak ringan, atau rusak berat.',
            'status.required' => 'Status asset wajib dipilih.',
            'status.in' => 'Status asset harus berupa aktif, maintenance, end-of-life, atau akan dihapus.',
            'lampiran_file.file' => 'Lampiran harus berupa file.',
            'lampiran_file.mimes' => 'Lampiran harus berformat: jpg, jpeg, png, pdf, doc, docx.',
            'lampiran_file.max' => 'Ukuran lampiran tidak boleh lebih dari 2MB.',
            'lampiran_link.url' => 'Link lampiran harus berupa URL yang valid.',
            'lampiran_link.max' => 'Link lampiran tidak boleh lebih dari 255 karakter.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'kode_bmd' => 'kode BMD',
            'nomor_seri' => 'nomor seri',
            'nama_aset' => 'nama asset',
            'kategori' => 'kategori',
            'sub_kategori_id' => 'sub kategori',
            'lokasi_id' => 'lokasi',
            'penanggungjawab' => 'penanggung jawab',
            'dinas_id' => 'dinas',
            'vendor_id' => 'vendor',
            'tanggal_perolehan' => 'tanggal perolehan',
            'tanggal_pemeliharaan' => 'tanggal pemeliharaan',
            'periode_pemeliharaan' => 'periode pemeliharaan',
            'nilai_perolehan' => 'nilai perolehan',
            'kondisi' => 'kondisi',
            'status' => 'status',
            'lampiran_file' => 'lampiran file',
            'lampiran_link' => 'lampiran link',
            'keterangan' => 'keterangan',
        ];
    }
}
