<?php

namespace App\Exports;

use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VendorExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Vendor::query();

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where('nama', 'like', "%{$search}%");
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Vendor',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($vendor): array
    {
        return [
            $vendor->id,
            $vendor->nama,
            $vendor->created_at ? \Carbon\Carbon::parse($vendor->created_at)->format('d-m-Y H:i:s') : '-',
            $vendor->updated_at ? \Carbon\Carbon::parse($vendor->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
