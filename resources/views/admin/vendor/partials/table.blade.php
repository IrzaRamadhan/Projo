<table class="table text-nowrap align-middle mb-0">
    <thead>
        <tr>
            <th scope="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                </div>
            </th>
            <th scope="col" class="sortable">
                <a href="#" data-sort="nama" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Nama Vendor
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'nama')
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
            <th scope="col">Dibuat</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($vendors as $vendor)
        <tr>
            <th scope="row">
                <div class="form-check">
                    <input class="form-check-input row-checkbox" type="checkbox" value="{{ $vendor->id }}" data-id="{{ $vendor->id }}">
                </div>
            </th>
            <td>{{ $vendor->nama }}</td>
            <td>{{ $vendor->created_at?->format('d M Y H:i') }}</td>
            <td>
                <div class="hstack gap-2">
                    <a href="{{ route('vendor.edit', $vendor->id) }}">
                        <button type="button" class="btn btn-light-primary icon-btn-sm"
                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                            data-bs-placement="top" data-bs-title="Edit Vendor">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </a>
                    <form id="delete-form-{{ $vendor->id }}" action="{{ route('vendor.destroy', $vendor->id) }}" method="POST" style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>
                    <button type="button" class="btn btn-light-danger icon-btn-sm delete-vendor-btn"
                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                        data-bs-placement="top" data-bs-title="Hapus Vendor"
                        data-form-id="delete-form-{{ $vendor->id }}" data-vendor-name="{{ $vendor->nama }}">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex flex-wrap gap-3 align-items-center m-5">
    <div class="fw-medium"> 
        Showing {{ $vendors->firstItem() }} - {{ $vendors->lastItem() }} of {{ $vendors->total() }} Entries
    </div>
    <div class="ms-auto">
        {{ $vendors->appends(request()->query())->links('custom-pagination') }}
    </div>
</div>
