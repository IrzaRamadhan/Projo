<?php

namespace App\Exports;

use App\Models\SubKategori;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\Request;

class SubKategoriExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = SubKategori::query();

        // Apply search filter if provided
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where('nama', 'like', "%{$search}%");
        }

        // Apply sorting
        $sortField = $this->request->get('sort', 'created_at');
        $sortDirection = $this->request->get('direction', 'desc');

        $allowedSortFields = ['nama', 'created_at'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Sub Kategori',
            'Jumlah Asset Barang',
            'Tanggal Dibuat',
            'Tanggal Diperbarui',
        ];
    }

    /**
     * @param mixed $subKategori
     * @return array
     */
    public function map($subKategori): array
    {
        static $counter = 0;
        $counter++;

        return [
            $counter,
            $subKategori->nama,
            $subKategori->assetBarangs()->count(),
            $subKategori->created_at ? $subKategori->created_at->format('d/m/Y H:i') : '-',
            $subKategori->updated_at ? $subKategori->updated_at->format('d/m/Y H:i') : '-',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as a header
            1 => ['font' => ['bold' => true]],
        ];
    }
}
