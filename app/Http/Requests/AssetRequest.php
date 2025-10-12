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
            'kategori' => ['required', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'required|exists:sub_kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggungjawab' => 'required|exists:users,id',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'vendor_id' => 'required|exists:vendors,id',
            'tanggal_perolehan' => 'required|date|before_or_equal:today',
            'nilai_perolehan' => 'required|numeric|min:0',
            'kondisi' => ['required', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['required', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus'])],
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url|max:255',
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
            'kategori.required' => 'Kategori asset wajib dipilih.',
            'kategori.in' => 'Kategori asset harus berupa TI atau Non-TI.',
            'sub_kategori_id.required' => 'Sub kategori wajib dipilih.',
            'sub_kategori_id.exists' => 'Sub kategori yang dipilih tidak valid.',
            'lokasi_id.required' => 'Lokasi wajib dipilih.',
            'lokasi_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'penanggungjawab.required' => 'Penanggung jawab wajib dipilih.',
            'penanggungjawab.exists' => 'Penanggung jawab yang dipilih tidak valid.',
            'unit_kerja_id.required' => 'Unit kerja wajib dipilih.',
            'unit_kerja_id.exists' => 'Unit kerja yang dipilih tidak valid.',
            'vendor_id.required' => 'Vendor wajib dipilih.',
            'vendor_id.exists' => 'Vendor yang dipilih tidak valid.',
            'tanggal_perolehan.required' => 'Tanggal perolehan wajib diisi.',
            'tanggal_perolehan.date' => 'Tanggal perolehan harus berupa tanggal yang valid.',
            'tanggal_perolehan.before_or_equal' => 'Tanggal perolehan tidak boleh melebihi hari ini.',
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
            'kategori' => 'kategori',
            'sub_kategori_id' => 'sub kategori',
            'lokasi_id' => 'lokasi',
            'penanggungjawab' => 'penanggung jawab',
            'unit_kerja_id' => 'unit kerja',
            'vendor_id' => 'vendor',
            'tanggal_perolehan' => 'tanggal perolehan',
            'nilai_perolehan' => 'nilai perolehan',
            'kondisi' => 'kondisi',
            'status' => 'status',
            'lampiran_file' => 'lampiran file',
            'lampiran_link' => 'lampiran link',
        ];
    }
}
