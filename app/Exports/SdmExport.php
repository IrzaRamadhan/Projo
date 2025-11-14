<?php

namespace App\Exports;

use App\Models\Sdm;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SdmExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Sdm::query()->with('dinas');

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_sdm', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('unit_kerja', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'NIP',
            'Nama SDM',
            'Jabatan',
            'Unit Kerja',
            'Dinas',
            'Status Kepegawaian',
            'Tingkat Pendidikan',
            'Kompetensi',
            'Sertifikasi',
            'Pengalaman Kerja (Tahun)',
            'Peran Sistem',
            'Tingkat Risiko SDM',
            'Status SDM',
            'Tanggal Bergabung',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($sdm): array
    {
        return [
            $sdm->sdm_id,
            $sdm->nip ?? '-',
            $sdm->nama_sdm,
            $sdm->jabatan ?? '-',
            $sdm->unit_kerja ?? '-',
            $sdm->dinas->nama ?? '-',
            $sdm->status_kepegawaian ?? '-',
            $sdm->tingkat_pendidikan ?? '-',
            $sdm->kompetensi ?? '-',
            $sdm->sertifikasi ?? '-',
            $sdm->pengalaman_kerja ?? '-',
            $sdm->peran_sistem ?? '-',
            $sdm->tingkat_risiko_sdm ?? '-',
            $sdm->status_sdm ?? '-',
            $sdm->tanggal_bergabung ? \Carbon\Carbon::parse($sdm->tanggal_bergabung)->format('d-m-Y') : '-',
            $sdm->created_at ? \Carbon\Carbon::parse($sdm->created_at)->format('d-m-Y H:i:s') : '-',
            $sdm->updated_at ? \Carbon\Carbon::parse($sdm->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
