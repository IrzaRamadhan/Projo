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
                    Nama Sub Kategori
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
            <th scope="col">Jumlah Asset</th>
            <th scope="col">Dibuat</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($subKategoris as $subKategori)
            <tr>
                <th scope="row">
                    <div class="form-check">
                        <input class="form-check-input row-checkbox" type="checkbox" value="{{ $subKategori->id }}"
                            data-id="{{ $subKategori->id }}">
                    </div>
                </th>
                <td>{{ $subKategori->nama }}</td>
                <td>
                    <span class="badge bg-primary">{{ $subKategori->assetBarangs()->count() }}</span>
                </td>
                <td>{{ $subKategori->created_at?->format('d M Y H:i') }}</td>
                <td>
                    <div class="hstack gap-2">
                        <a href="{{ route('sub-kategori.show', $subKategori->id) }}">
                            <button type="button" class="btn btn-light-info icon-btn-sm" data-bs-toggle="tooltip"
                                data-bs-custom-class="tooltip-white" data-bs-placement="top"
                                data-bs-title="Detail Sub Kategori">
                                <i class="bi bi-eye"></i>
                            </button>
                        </a>
                        <a href="{{ route('sub-kategori.edit', $subKategori->id) }}">
                            <button type="button" class="btn btn-light-primary icon-btn-sm" data-bs-toggle="tooltip"
                                data-bs-custom-class="tooltip-white" data-bs-placement="top"
                                data-bs-title="Edit Sub Kategori">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                        </a>
                        <form id="delete-form-{{ $subKategori->id }}"
                            action="{{ route('sub-kategori.destroy', $subKategori->id) }}" method="POST"
                            style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn btn-light-danger icon-btn-sm delete-sub-kategori-btn"
                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white" data-bs-placement="top"
                            data-bs-title="Hapus Sub Kategori" data-form-id="delete-form-{{ $subKategori->id }}"
                            data-sub-kategori-name="{{ $subKategori->nama }}">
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
        Showing {{ $subKategoris->firstItem() }} - {{ $subKategoris->lastItem() }} of {{ $subKategoris->total() }}
        Entries
    </div>
    <div class="ms-auto">
        {{ $subKategoris->appends(request()->query())->links('custom-pagination') }}
    </div>
</div>
