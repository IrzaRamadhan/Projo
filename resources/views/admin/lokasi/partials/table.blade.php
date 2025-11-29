<table class="table text-nowrap align-middle mb-0">
    <thead>
        <tr>
            <th scope="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                </div>
            </th>
            <th scope="col" class="sortable">
                <a href="#" data-sort="nama"
                    class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Nama
                    <span class="sort-icon ms-1">
                        @if (request('sort') === 'nama')
                            @if (request('direction') === 'asc')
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
            <th scope="col">Alamat</th>
            <th scope="col">Koordinat</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lokasis as $lokasi)
            <tr>
                <th scope="row">
                    <div class="form-check">
                        <input class="form-check-input row-checkbox" type="checkbox" value="{{ $lokasi->id }}"
                            data-id="{{ $lokasi->id }}">
                    </div>
                </th>
                <td>{{ $lokasi->nama }}</td>
                <td>
                    <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ $lokasi->alamat }}"
                        data-bs-custom-class="tooltip-white">
                        {{ Str::limit($lokasi->alamat, 50) }}
                    </span>
                </td>
                <td>
                    <i class="bi bi-geo-alt me-2 text-muted"></i>
                    {{ $lokasi->latitude }}, {{ $lokasi->longitude }}
                </td>
                <td>
                    <div class="hstack gap-2">
                        <a href="{{ route('lokasi.edit', $lokasi) }}">
                            <button type="button" class="btn btn-light-primary icon-btn-sm" data-bs-toggle="tooltip"
                                data-bs-custom-class="tooltip-white" data-bs-placement="top"
                                data-bs-title="Edit Lokasi">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                        </a>
                        <form id="delete-form-{{ $lokasi->id }}" action="{{ route('lokasi.destroy', $lokasi) }}"
                            method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn btn-light-danger icon-btn-sm delete-lokasi-btn"
                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white" data-bs-placement="top"
                            data-bs-title="Hapus Lokasi" data-form-id="delete-form-{{ $lokasi->id }}"
                            data-lokasi-name="{{ $lokasi->nama }}">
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
        Showing {{ $lokasis->firstItem() }} - {{ $lokasis->lastItem() }} of {{ $lokasis->total() }} Entries
    </div>
    <div class="ms-auto">
        {{ $lokasis->appends(request()->query())->links('custom-pagination') }}
    </div>
</div>
