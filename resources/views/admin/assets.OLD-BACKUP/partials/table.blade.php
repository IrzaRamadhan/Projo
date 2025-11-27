{{-- Meta info for JS updates (total count) --}}
<div id="assets-meta" data-total="{{ $assets->total() }}"></div>

@if($assets->count() > 0)
    <div class="table-responsive" style="overflow-x: clip!important;">
        <table class="table table-hover align-middle">
            <thead class="">
                <tr>
                    <th class="text-center" width="4%">#</th>
                    <th width="12%" class="sortable">
                        <div class="dropdown">
                            <a href="#" class="text-decoration-none text-dark d-flex align-items-center justify-content-between" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <span>
                                    Kode BMD & No. Seri
                                    @if(request('sort') === 'kode_bmd')
                                        <small class="text-primary d-block" style="font-size: 0.7rem; font-weight: normal;">
                                            ({{ request('direction') === 'asc' ? 'A → Z' : 'Z → A' }})
                                        </small>
                                    @elseif(request('sort') === 'nomor_seri')
                                        <small class="text-primary d-block" style="font-size: 0.7rem; font-weight: normal;">
                                            ({{ request('direction') === 'asc' ? 'A → Z' : 'Z → A' }})
                                        </small>
                                    @endif
                                </span>
                                <span class="sort-icon ms-1">
                                    @if(request('sort') === 'kode_bmd' || request('sort') === 'nomor_seri')
                                        @if(request('direction') === 'asc')
                                            <i class="ri-arrow-up-line"></i>
                                        @else
                                            <i class="ri-arrow-down-line"></i>
                                        @endif
                                    @else
                                        <i class="ri-arrow-up-down-line text-muted"></i>
                                    @endif
                                </span>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-4" 
                                       href="#" 
                                       data-sort="kode_bmd"
                                       title="Klik untuk sort berdasarkan Kode BMD">
                                        <span>
                                            <i class="ri-barcode-line me-2"></i>Sort by Kode BMD
                                        </span>
                                        @if(request('sort') === 'kode_bmd')
                                            <span class="badge bg-primary">
                                                {{ request('direction') === 'asc' ? '↑ A → Z' : '↓ Z → A' }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-4" 
                                       href="#" 
                                       data-sort="nomor_seri"
                                       title="Klik untuk sort berdasarkan Nomor Seri">
                                        <span>
                                            <i class="ri-hashtag me-2"></i>Sort by No. Seri
                                        </span>
                                        @if(request('sort') === 'nomor_seri')
                                            <span class="badge bg-primary">
                                                {{ request('direction') === 'asc' ? '↑ A → Z' : '↓ Z → A' }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li class="px-3 py-2">
                                    <small class="text-muted d-block">
                                        <i class="ri-information-line"></i> Klik sekali lagi untuk balik urutan
                                    </small>
                                </li>
                            </ul>
                        </div>
                    </th>
                    <th width="20%" class="sortable">
                        <a href="#" class="text-decoration-none text-dark d-flex align-items-center justify-content-between" 
                           data-sort="nama_aset">
                            Nama Asset
                            <span class="sort-icon ms-1">
                                @if(request('sort') === 'nama_aset')
                                    @if(request('direction') === 'asc')
                                        <i class="ri-arrow-up-line"></i>
                                    @else
                                        <i class="ri-arrow-down-line"></i>
                                    @endif
                                @else
                                    <i class="ri-arrow-up-down-line text-muted"></i>
                                @endif
                            </span>
                        </a>
                    </th>
                    <th width="8%">Kategori</th>
                    <th width="8%">Kondisi</th>
                    <th width="8%">Status</th>
                    <th width="12%">Status Verifikasi</th>
                    <th width="12%" class="sortable">
                        <div class="dropdown">
                            <a href="#" class="text-decoration-none text-dark d-flex align-items-center justify-content-between" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <span>
                                    <p class="mb-1">Nilai & Tgl. Perolehan</p>
                                    @if(request('sort') === 'nilai_perolehan')
                                        <small class="text-primary d-block" style="font-size: 0.7rem; font-weight: normal;">
                                            ({{ request('direction') === 'asc' ? 'Kecil → Besar' : 'Besar → Kecil' }})
                                        </small>
                                    @elseif(request('sort') === 'tanggal_perolehan')
                                        <small class="text-primary d-block" style="font-size: 0.7rem; font-weight: normal;">
                                            ({{ request('direction') === 'asc' ? 'Lama → Baru' : 'Baru → Lama' }})
                                        </small>
                                    @endif
                                </span>
                                <span class="sort-icon ms-1">
                                    @if(request('sort') === 'nilai_perolehan' || request('sort') === 'tanggal_perolehan')
                                        @if(request('direction') === 'asc')
                                            <i class="ri-arrow-up-line"></i>
                                        @else
                                            <i class="ri-arrow-down-line"></i>
                                        @endif
                                    @else
                                        <i class="ri-arrow-up-down-line text-muted"></i>
                                    @endif
                                </span>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-4" 
                                       href="#" 
                                       data-sort="nilai_perolehan"
                                       title="Klik untuk sort berdasarkan nilai perolehan">
                                        <span>
                                            <i class="ri-money-dollar-circle-line me-2"></i>Sort by Nilai
                                        </span>
                                        @if(request('sort') === 'nilai_perolehan')
                                            <span class="badge bg-primary ml-4">
                                                {{ request('direction') === 'asc' ? '↑ Kecil → Besar' : '↓ Besar → Kecil' }}
                                            </span>
                                        @else
                                            <!-- <small class="text-muted">Klik untuk sort</small> -->
                                        @endif
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-4" 
                                       href="#" 
                                       data-sort="tanggal_perolehan"
                                       title="Klik untuk sort berdasarkan tanggal perolehan">
                                        <span>
                                            <i class="ri-calendar-line me-2"></i>Sort by Tanggal
                                        </span>
                                        @if(request('sort') === 'tanggal_perolehan')
                                            <span class="badge bg-primary ml-4">
                                                {{ request('direction') === 'asc' ? '↑ Lama → Baru' : '↓ Baru → Lama' }}
                                            </span>
                                        @else
                                            <!-- <small class="text-muted">Klik untuk sort</small> -->
                                        @endif
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li class="px-3 py-2">
                                    <small class="text-muted d-block">
                                        <i class="ri-information-line"></i> Klik sekali lagi untuk balik urutan
                                    </small>
                                </li>
                            </ul>
                        </div>
                    </th>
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
                            <span class="fw-semibold text-dark">{{ $asset->nama_asset }}</span>
                            {{-- <small class="text-muted">{{ $asset->subKategori->nama ?? '-' }}</small> --}}
                        </div>
                    </td>
                    <td>
                        <x-asset-status-badge type="kategori" :value="$asset->kategori" />
                    </td>

                    <td>
                        <x-asset-status-badge type="kondisi" :value="$asset->assetBarang?->kondisi ?? 'N/A'" />
                    </td>
                    <td>
                        <x-asset-status-badge type="status" :value="$asset->status" />
                    </td>
                    <td>
                        @if($asset->status_verifikasi === 'draft')
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                <i class="ri-draft-line me-1"></i>Draft
                            </span>
                        @elseif($asset->status_verifikasi === 'menunggu_verifikasi')
                            <span class="badge rounded-pill bg-warning-subtle text-warning">
                                <i class="ri-time-line me-1"></i>Menunggu Verifikasi
                            </span>
                        @elseif($asset->status_verifikasi === 'disetujui')
                            <span class="badge rounded-pill bg-success-subtle text-success">
                                <i class="ri-checkbox-circle-line me-1"></i>Disetujui
                            </span>
                        @elseif($asset->status_verifikasi === 'ditolak')
                            <span class="badge rounded-pill bg-danger-subtle text-danger">
                                <i class="ri-close-circle-line me-1"></i>Ditolak
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold">{{ format_currency($asset->nilai_perolehan) }}</span>
                            <small class="text-muted">{{ format_date_id($asset->tanggal_perolehan) }}</small>
                        </div>
                    </td>
                    <td class="text-center">
                        @php
                            $userRole = auth()->user()->role->nama ?? null;
                            $userDinasId = auth()->user()->dinas_id;
                            $assetDinasId = $asset->dinas_id;
                            
                            // SPRINT-2 Permission checks
                            $canEdit = in_array($userRole, ['diskominfo', 'admin dinas', 'opd']) && 
                                      ($userRole === 'diskominfo' || $assetDinasId === $userDinasId);
                            
                            $canDelete = in_array($userRole, ['diskominfo', 'admin dinas', 'opd']) && 
                                        ($userRole === 'diskominfo' || $assetDinasId === $userDinasId);
                            
                            $canApprove = in_array($userRole, ['diskominfo', 'admin dinas', 'verifikator']) && 
                                         ($userRole === 'diskominfo' || $userRole === 'verifikator' || $assetDinasId === $userDinasId) &&
                                         $asset->status === 'pending';
                            
                            $canMaintenance = in_array($userRole, ['diskominfo', 'admin dinas', 'opd']) && 
                                             ($userRole === 'diskominfo' || $assetDinasId === $userDinasId);
                        @endphp
                        
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('assets.show', $asset->id) }}">
                                        <i class="ri-eye-line me-2"></i>Lihat Detail
                                    </a>
                                </li>
                                
                                @if($canEdit)
                                <li>
                                    <a class="dropdown-item" href="{{ route('assets.edit', $asset->id) }}">
                                        <i class="ri-edit-line me-2"></i>Edit
                                    </a>
                                </li>
                                @endif
                                
                                {{-- Approval Actions --}}
                                @if($canApprove)
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header">Verifikasi</li>
                                    <li>
                                        <form action="{{ route('assets.approve', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success" 
                                                    onclick="return confirm('Setujui asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-checkbox-line me-2"></i>Setujui
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <button type="button" 
                                                class="dropdown-item text-warning reject-asset-btn"
                                                data-asset-id="{{ $asset->id }}"
                                                data-asset-name="{{ $asset->nama_asset }}">
                                            <i class="ri-close-line me-2"></i>Tolak
                                        </button>
                                    </li>
                                @endif
                                
                                {{-- Maintenance Actions --}}
                                @if($canMaintenance && $asset->status === 'aktif')
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header">Pemeliharaan</li>
                                    <li>
                                        <form action="{{ route('assets.maintenance.start', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-info" 
                                                    onclick="return confirm('Mulai pemeliharaan asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-tools-line me-2"></i>Mulai Maintenance
                                            </button>
                                        </form>
                                    </li>
                                @endif
                                
                                @if($canMaintenance && $asset->status === 'pemeliharaan')
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header">Pemeliharaan</li>
                                    <li>
                                        <form action="{{ route('assets.maintenance.complete', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success" 
                                                    onclick="return confirm('Selesaikan pemeliharaan asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-checkbox-circle-line me-2"></i>Selesai Maintenance
                                            </button>
                                        </form>
                                    </li>
                                @endif
                                
                                @if($canDelete)
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" 
                                            class="dropdown-item text-danger delete-btn"
                                            data-delete-url="{{ route('assets.destroy', $asset->id) }}"
                                            data-asset-name="{{ $asset->nama_asset ?? 'Asset ID: '.$asset->id }}">
                                        <i class="ri-delete-bin-line me-2"></i>Hapus
                                    </button>
                                </li>
                                @endif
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
        <p class="text-muted mb-4">
            @if(auth()->user()->role->nama === 'verifikator')
                Belum ada asset yang perlu diverifikasi
            @else
                Mulai dengan menambahkan asset pertama Anda
            @endif
        </p>
        @if(in_array(auth()->user()->role->nama, ['opd', 'diskominfo']))
        <a href="{{ route('assets.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i>Tambah Asset Pertama
        </a>
        @endif
    </div>
@endif
