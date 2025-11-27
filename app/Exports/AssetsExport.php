<?php

namespace App\Exports;

use App\Models\Asset;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Asset::query()
            ->with([
                'lokasi',
                'dinas',
                'assetBarang.subKategori',
                'assetBarang.penanggungJawab',
                'assetBarang.vendor',
                'assetSdm.unitKerja'
            ]);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Filter berdasarkan role
        if ($userRole === 'opd' && $user->dinas_id) {
            // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        } elseif ($userRole === 'verifikator') {
            if (!$this->request->filled('status_verifikasi')) {
                $query->whereIn('status_verifikasi', ['disetujui', 'ditolak']);
            }
        }

        // Apply filters dari request
        if ($this->request->filled('search')) {
            $search = $this->request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                ->orWhere('nomor_seri', 'like', "%{$search}%")
                ->orWhere('nama_asset', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($this->request->filled('kategori')) {
            $query->where('kategori', $this->request->get('kategori'));
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->get('status'));
        }

        if ($this->request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $this->request->get('status_verifikasi'));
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
            'Jenis Asset',
            'Sub Kategori',
            'Dinas',
            'Lokasi',
            'Penanggung Jawab',
            'Vendor',
            'Kondisi',
            'Status',
            'Status Verifikasi',
            'Periode Pemeliharaan (Bulan)',
            'Tanggal Pemeliharaan Berikutnya',
            'Catatan Verifikasi',
            'Tanggal Verifikasi',
            'Fase Siklus Hidup',
            'Dapat Digunakan',
            'Dibuat Pada',
            'Diupdate Pada',
        ];
    }

    public function map($asset): array
    {
        // Get type-specific data
        $subKategori = '-';
        $penanggungJawab = '-';
        $vendor = '-';
        $kondisi = '-';
        
        if ($asset->assetBarang) {
            $subKategori = $asset->assetBarang->subKategori->nama ?? '-';
            $penanggungJawab = $asset->assetBarang->penanggungJawab->name ?? '-';
            $vendor = $asset->assetBarang->vendor->nama ?? '-';
            $kondisi = ucfirst($asset->assetBarang->kondisi ?? 'baik');
        } elseif ($asset->assetSdm) {
            $penanggungJawab = $asset->assetSdm->jabatan ?? '-';
        }
        
        return [
            $asset->id,
            $asset->kode_bmd ?? '-',
            $asset->nomor_seri ?? '-',
            $asset->nama_asset ?? '-',
            $asset->kategori ? ucfirst($asset->kategori) : '-',
            $asset->jenis_asset ? ucfirst($asset->jenis_asset) : '-',
            $subKategori,
            $asset->dinas->nama ?? '-',
            $asset->lokasi->nama ?? '-',
            $penanggungJawab,
            $vendor,
            $kondisi,
            $asset->status ? ucfirst($asset->status) : '-',
            $asset->status_verifikasi ? ucfirst(str_replace('_', ' ', $asset->status_verifikasi)) : '-',
            $asset->periode_pemeliharaan ?? '-',
            $asset->tanggal_pemeliharaan ? \Carbon\Carbon::parse($asset->tanggal_pemeliharaan)->format('d-m-Y') : '-',
            $asset->catatan_verifikasi ?? '-',
            $asset->tanggal_verifikasi ? \Carbon\Carbon::parse($asset->tanggal_verifikasi)->format('d-m-Y H:i:s') : '-',
            $asset->fase_siklus_hidup ? ucfirst($asset->fase_siklus_hidup) : '-',
            $asset->dapat_digunakan ? 'Ya' : 'Tidak',
            $asset->created_at ? \Carbon\Carbon::parse($asset->created_at)->format('d-m-Y H:i:s') : '-',
            $asset->updated_at ? \Carbon\Carbon::parse($asset->updated_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
