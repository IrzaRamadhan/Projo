<?php

namespace App\Exports;

use App\Models\AssetBarang;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetBarangExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = AssetBarang::query()
            ->with([
                'asset.lokasi',
                'asset.dinas',
                'subKategori',
                'penanggungJawab',
                'vendor'
            ]);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Filter berdasarkan role
        if ($userRole === 'opd' && $user->dinas_id) {
            $query->whereHas('asset', function ($q) use ($user) {
                // $q->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
            });
        } elseif ($userRole === 'verifikator') {
            if (!$this->request->filled('status_verifikasi')) {
                $query->whereHas('asset', function ($q) {
                    $q->whereIn('status_verifikasi', ['disetujui', 'ditolak']);
                });
            }
        }

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->whereHas('asset', function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                  ->orWhere('nomor_seri', 'like', "%{$search}%")
                  ->orWhere('nama_asset', 'like', "%{$search}%");
            });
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
            'Sub Kategori',
            'Lokasi',
            'Dinas',
            'Penanggung Jawab',
            'Vendor',
            'Kondisi',
            'Status',
            'Status Verifikasi',
            'Nilai Perolehan',
            'Tanggal Perolehan',
            'Tanggal Pemeliharaan',
            'Periode Pemeliharaan (Bulan)',
            'Lampiran Link',
            'Keterangan',
            'Is Parent',
            'Is Child',
            'Parent ID',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($assetBarang): array
    {
        $asset = $assetBarang->asset;
        
        return [
            $assetBarang->id,
            $asset->kode_bmd ?? '-',
            $asset->nomor_seri ?? '-',
            $asset->nama_asset ?? '-',
            $asset->kategori ? ucfirst($asset->kategori) : '-',
            $assetBarang->subKategori->nama ?? '-',
            $asset->lokasi->nama ?? '-',
            $asset->dinas->nama ?? '-',
            $assetBarang->penanggungJawab->name ?? '-',
            $assetBarang->vendor->nama ?? '-',
            ucfirst($assetBarang->kondisi ?? 'baik'),
            $asset->status ? ucfirst($asset->status) : '-',
            $asset->status_verifikasi ? ucfirst(str_replace('_', ' ', $asset->status_verifikasi)) : '-',
            $assetBarang->nilai_perolehan ? 'Rp ' . number_format($assetBarang->nilai_perolehan, 0, ',', '.') : '-',
            $assetBarang->tanggal_perolehan ? \Carbon\Carbon::parse($assetBarang->tanggal_perolehan)->format('d-m-Y') : '-',
            $asset->tanggal_pemeliharaan ? \Carbon\Carbon::parse($asset->tanggal_pemeliharaan)->format('d-m-Y') : '-',
            $asset->periode_pemeliharaan ?? '-',
            $assetBarang->lampiran_link ?? '-',
            $assetBarang->keterangan ?? '-',
            $assetBarang->is_parent ? 'Ya' : 'Tidak',
            $assetBarang->is_child ? 'Ya' : 'Tidak',
            $assetBarang->asset_parent_id ?? '-',
            $assetBarang->created_at ? \Carbon\Carbon::parse($assetBarang->created_at)->format('d-m-Y H:i:s') : '-',
            $assetBarang->updated_at ? \Carbon\Carbon::parse($assetBarang->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
