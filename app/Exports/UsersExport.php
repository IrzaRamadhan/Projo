<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = User::query()->with(['role', 'dinas']);

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($this->request->filled('role')) {
            $query->where('role_id', $this->request->get('role'));
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->get('status'));
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Username',
            'Email',
            'Role',
            'Dinas',
            'Status',
            'Status Verifikasi',
            'Jenis Aksi',
            'Dibuat Pada',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->username,
            $user->email,
            $user->role->nama ?? '-',
            $user->dinas->name ?? '-',
            $user->status,
            ucfirst(str_replace('_', ' ', $user->status_verifikasi ?? '-')),
            ucfirst(str_replace('_', ' ', $user->aksi_type ?? '-')),
            $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
