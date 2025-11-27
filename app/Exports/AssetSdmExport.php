<?php

namespace App\Exports;

use App\Models\AssetSdm;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetSdmExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = AssetSdm::query()
            ->with([
                'asset.lokasi',
                'asset.dinas',
                'unitKerja'
            ]);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Filter berdasarkan role
        if ($userRole === 'opd' && $user->dinas_id) {
            $query->whereHas('asset', function ($q) use ($user) {
                // $q->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
            });
        }

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->whereHas('asset', function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                  ->orWhere('nomor_seri', 'like', "%{$search}%")
                  ->orWhere('nama_asset', 'like', "%{$search}%");
            })->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('jabatan', 'like', "%{$search}%");
        }

        if ($this->request->filled('kategori')) {
            $query->whereHas('asset', function ($q) {
                $q->where('kategori', $this->request->get('kategori'));
            });
        }

        if ($this->request->filled('status')) {
            $query->whereHas('asset', function ($q) {
                $q->where('status', $this->request->get('status'));
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode BMD',
            'Nomor Seri',
            'Nama Asset',
            'Kategori',
            'Lokasi',
            'Dinas',
            'NIP',
            'Jabatan',
            'Unit Kerja',
            'Status',
            'Status Verifikasi',
            'Catatan',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($assetSdm): array
    {
        $asset = $assetSdm->asset;
        
        return [
            $assetSdm->id,
            $asset->kode_bmd ?? '-',
            $asset->nomor_seri ?? '-',
            $asset->nama_asset ?? '-',
            $asset->kategori ? ucfirst($asset->kategori) : '-',
            $asset->lokasi->nama ?? '-',
            $asset->dinas->nama ?? '-',
            $assetSdm->nip ?? '-',
            $assetSdm->jabatan ?? '-',
            $assetSdm->unitKerja->nama ?? '-',
            $asset->status ? ucfirst($asset->status) : '-',
            $asset->status_verifikasi ? ucfirst(str_replace('_', ' ', $asset->status_verifikasi)) : '-',
            $assetSdm->catatan ?? '-',
            $assetSdm->created_at ? \Carbon\Carbon::parse($assetSdm->created_at)->format('d-m-Y H:i:s') : '-',
            $assetSdm->updated_at ? \Carbon\Carbon::parse($assetSdm->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
