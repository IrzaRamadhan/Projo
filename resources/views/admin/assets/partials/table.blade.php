{{-- Meta info for JS updates (total count) --}}
<div id="assets-meta" data-total="{{ $assets->total() }}"></div>

@if($assets->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="">
                <tr>
                    <th class="text-center" width="4%">#</th>
                    <th width="12%">Kode BMD & No. Seri</th>
                    <th width="20%">Nama Asset</th>
                    <th width="8%">Kategori</th>
                    <th width="8%">Kondisi</th>
                    <th width="8%">Status</th>
                    <th width="12%">Nilai & Tgl. Perolehan</th>
                    <th class="text-center" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                <tr>
                    <td class="text-center">
                        <span class="fw-semibold text-muted">{{ $assets->firstItem() + $loop->index }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold text-primary">{{ $asset->kode_bmd ?? '-' }}</span>
                            @if($asset->nomor_seri)
                                <small class="text-muted">S/N: {{ $asset->nomor_seri }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold text-dark">{{ $asset->nama_aset }}</span>
                            {{-- <small class="text-muted">{{ $asset->subKategori->nama ?? '-' }}</small> --}}
                        </div>
                    </td>
                    <td>
                        <x-asset-status-badge type="kategori" :value="$asset->kategori" />
                    </td>

                    <td>
                        <x-asset-status-badge type="kondisi" :value="$asset->kondisi" />
                    </td>
                    <td>
                        <x-asset-status-badge type="status" :value="$asset->status" />
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold">{{ format_currency($asset->nilai_perolehan) }}</span>
                            <small class="text-muted">{{ format_date_id($asset->tanggal_perolehan) }}</small>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('assets.show', $asset->id) }}">
                                        <i class="ri-eye-line me-2"></i>Lihat Detail
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('assets.edit', $asset->id) }}">
                                        <i class="ri-edit-line me-2"></i>Edit
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" 
                                            class="dropdown-item text-danger delete-btn"
                                            data-delete-url="{{ route('assets.destroy', $asset->id) }}"
                                            data-asset-name="{{ $asset->nama_aset ?? 'Asset ID: '.$asset->id }}">
                                        <i class="ri-delete-bin-line me-2"></i>Hapus
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="ri-database-line fs-1 text-muted mb-2"></i>
                            <h6 class="text-muted">Tidak ada data asset</h6>
                            <p class="text-muted">Silakan tambah asset baru atau ubah filter pencarian</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Menampilkan {{ $assets->firstItem() ?? 0 }} sampai {{ $assets->lastItem() ?? 0 }} 
            dari {{ $assets->total() }} asset
        </div>
        <div>
            {{ $assets->appends(request()->query())->links() }}
        </div>
    </div>
@else
    <!-- Empty State -->
    <div class="text-center py-5">
        <div class="mb-3">
            <i class="ri-database-line display-4 text-muted"></i>
        </div>
        <h5 class="text-muted">Belum ada asset</h5>
        <p class="text-muted mb-4">Mulai dengan menambahkan asset pertama Anda</p>
        <a href="{{ route('assets.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i>Tambah Asset Pertama
        </a>
    </div>
@endif
