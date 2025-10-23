<table class="table text-nowrap align-middle mb-0">
    <thead>
        <tr>
            <th scope="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                </div>
            </th>
            <th scope="col" class="sortable">
                <a href="#" data-sort="name" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Name
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'name')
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
            <th scope="col" class="sortable">
                <a href="#" data-sort="email" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Email
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'email')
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
            <th scope="col" class="sortable">
                <a href="#" data-sort="role" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Role
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'role')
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
            <th scope="col">Status</th>
            <th scope="col">Status Verifikasi</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $user)
        <tr>
            <th scope="row">
                <div class="form-check">
                    <input class="form-check-input row-checkbox" type="checkbox" value="{{ $user->id }}" data-id="{{ $user->id }}">
                </div>
            </th>
            <td>{{ $user->name }}</td>
            <td><i class="bi bi-envelope me-2 text-muted"></i>{{ $user->email }}</td>
            <td class="font-uppercase">{{ $user->role->name }}</td>
            <td>
                <span @class([
                    'badge', 
                    'rounded-pill',
                    'badge bg-success-subtle text-success' => $user->status === 'Active',
                    'badge bg-danger-subtle text-danger' => $user->status === 'Inactive',
                    'badge bg-warning-subtle text-warning' => $user->status === 'Suspended'
                ])>
                    {{ $user->status }}
                </span>
            </td>
            <td>
                @if($user->status_verifikasi === 'menunggu_verifikasi')
                    <span class="badge rounded-pill bg-warning-subtle text-warning">
                        <i class="ri-time-line me-1"></i>Menunggu Verifikasi
                    </span>
                @elseif($user->status_verifikasi === 'disetujui')
                    <span class="badge rounded-pill bg-success-subtle text-success">
                        <i class="ri-checkbox-circle-line me-1"></i>Disetujui
                    </span>
                @elseif($user->status_verifikasi === 'ditolak')
                    <span class="badge rounded-pill bg-danger-subtle text-danger">
                        <i class="ri-close-circle-line me-1"></i>Ditolak
                    </span>
                @endif
                
                @if($user->aksi_type)
                    <small class="d-block text-muted mt-1">{{ ucfirst($user->aksi_type) }}</small>
                @endif
            </td>
            <td>
                <div class="hstack gap-2">
                    <!-- View/Edit button - only for diskominfo -->
                    @if(auth()->user()->role->name === 'diskominfo')
                    <a href="{{  route('admin.account-management.show', $user->id) }}">
                        <button type="button" class="btn btn-light-primary icon-btn-sm"
                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                            data-bs-placement="top" data-bs-title="Edit Contact">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </a>
                    
                    <!-- Approve/Reject buttons - only for diskominfo with pending status -->
                    @if($user->status_verifikasi === 'menunggu_verifikasi')
                        <button type="button" class="btn btn-sm btn-success approve-account-btn"
                            data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Setujui">
                            <i class="ri-checkbox-line"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger reject-account-btn"
                            data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Tolak">
                            <i class="ri-close-line"></i>
                        </button>
                    @endif
                    
                    <!-- Delete button - only for diskominfo -->
                    <button type="button" class="btn btn-light-danger icon-btn-sm delete-account-btn"
                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                        data-bs-placement="top" data-bs-title="Delete Contact"
                        data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                    @endif
                </div>
            </td>
        </tr>   
        @endforeach
    </tbody>
</table>
<div class="d-flex flex-wrap gap-3 align-items-center m-5">
    <div class="fw-medium"> 
        Showing {{ $data->firstItem() }} - {{ $data->lastItem() }} of {{ $data->total() }} Entries
    </div>
    <div class="ms-auto">
        {{ $data->appends(request()->query())->links('custom-pagination') }}
    </div>
</div>
