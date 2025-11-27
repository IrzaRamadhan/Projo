{{-- Meta info for JS updates (total count) --}}
<div id="sdm-meta" data-total="{{ $sdmList->total() }}"></div>

@if($sdmList->count() > 0)
    <div class="table-responsive" style="overflow-x: clip!important;">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="text-center" width="4%">#</th>
                    <th width="15%">Nama & NIP</th>
                    <th width="12%">Jabatan</th>
                    <th width="10%">Unit Kerja</th>
                    <th width="10%">Dinas</th>
                    <th width="10%">Status Kepegawaian</th>
                    <th width="8%">Status SDM</th>
                    <th width="8%">Tingkat Risiko</th>
                    <th width="12%">Tanggal Bergabung</th>
                    <th class="text-center" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sdmList as $sdm)
                <tr>
                    <td class="text-center">
                        <span class="fw-semibold text-muted">{{ $sdmList->firstItem() + $loop->index }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold text-primary">{{ $sdm->nama_sdm }}</span>
                            <small class="text-muted">{{ $sdm->nip ?: 'Non-ASN' }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="text-dark">{{ $sdm->jabatan }}</span>
                    </td>
                    <td>
                        <span class="text-dark">{{ $sdm->unit_kerja }}</span>
                    </td>
                    <td>
                        <span class="text-dark">{{ $sdm->dinas->name ?? '-' }}</span>
                    </td>
                    <td>
                        @php
                            $statusClass = match($sdm->status_kepegawaian) {
                                'ASN' => 'success',
                                'Non-ASN' => 'info',
                                'Kontrak' => 'warning',
                                'Magang' => 'secondary',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }}">{{ $sdm->status_kepegawaian }}</span>
                    </td>
                    <td>
                        @php
                            $statusSdmClass = match($sdm->status_sdm) {
                                'Aktif' => 'success',
                                'Tidak Aktif' => 'danger',
                                'Mutasi' => 'warning',
                                'Pensiun' => 'secondary',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusSdmClass }}">{{ $sdm->status_sdm }}</span>
                    </td>
                    <td>
                        @php
                            $risikoClass = match($sdm->tingkat_risiko_sdm) {
                                'High' => 'danger',
                                'Medium' => 'warning',
                                'Low' => 'success',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $risikoClass }}">{{ $sdm->tingkat_risiko_sdm }}</span>
                    </td>
                    <td>
                        <small class="text-muted">{{ $sdm->tanggal_bergabung->format('d M Y') }}</small>
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    type="button" 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('sdm.show', $sdm->sdm_id) }}">
                                        <i class="ri-eye-line me-2"></i>Detail
                                    </a>
                                </li>
                                @if(in_array(auth()->user()->role->nama, ['opd', 'diskominfo']))
                                <li>
                                    <a class="dropdown-item" href="{{ route('sdm.edit', $sdm->sdm_id) }}">
                                        <i class="ri-pencil-line me-2"></i>Edit
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger delete-btn" 
                                       href="#" 
                                       data-delete-url="{{ route('sdm.destroy', $sdm->sdm_id) }}"
                                       data-sdm-name="{{ $sdm->nama_sdm }}">
                                        <i class="ri-delete-bin-line me-2"></i>Hapus
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="text-muted">
                            <i class="ri-user-settings-line" style="font-size: 3rem;"></i>
                            <p class="mt-3 mb-0">Tidak ada data SDM</p>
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
            Menampilkan {{ $sdmList->firstItem() ?? 0 }} sampai {{ $sdmList->lastItem() ?? 0 }} 
            dari {{ $sdmList->total() }} SDM
        </div>
        <div>
            {{ $sdmList->appends(request()->query())->links() }}
        </div>
    </div>
@else
    <!-- Empty State -->
    <div class="text-center py-5">
        <div class="mb-3">
            <i class="ri-user-settings-line display-4 text-muted"></i>
        </div>
        <h5 class="text-muted">Belum ada SDM</h5>
        <p class="text-muted mb-4">
            @if(auth()->user()->role->nama === 'verifikator')
                Belum ada SDM yang perlu diverifikasi
            @else
                Mulai dengan menambahkan SDM pertama Anda
            @endif
        </p>
        @if(in_array(auth()->user()->role->nama, ['opd', 'diskominfo']))
        <a href="{{ route('sdm.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i>Tambah SDM Pertama
        </a>
        @endif
    </div>
@endif
