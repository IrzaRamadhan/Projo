<?php

namespace App\Exports;

use App\Models\FaqBantuan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FaqBantuanExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = FaqBantuan::query()->with('role');

        // Apply filters dari request
        if ($search = $this->request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('jawaban', 'like', "%{$search}%");
            });
        }

        if ($roleId = $this->request->get('role')) {
            $query->where('role_id', $roleId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul',
            'Jawaban',
            'Role',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($faq): array
    {
        return [
            $faq->id,
            $faq->judul,
            strip_tags($faq->jawaban), // Remove HTML tags for clean export
            $faq->role->name ?? '-',
            $faq->created_at ? \Carbon\Carbon::parse($faq->created_at)->format('d-m-Y H:i:s') : '-',
            $faq->updated_at ? \Carbon\Carbon::parse($faq->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
