<?php

namespace App\Exports;

use App\Models\Lokasi;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LokasiExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Lokasi::query();

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Lokasi',
            'Alamat',
            'Latitude',
            'Longitude',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($lokasi): array
    {
        return [
            $lokasi->id,
            $lokasi->nama,
            $lokasi->alamat,
            $lokasi->latitude,
            $lokasi->longitude,
            $lokasi->created_at ? \Carbon\Carbon::parse($lokasi->created_at)->format('d-m-Y H:i:s') : '-',
            $lokasi->updated_at ? \Carbon\Carbon::parse($lokasi->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
