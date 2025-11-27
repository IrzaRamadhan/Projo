<table class="table text-nowrap align-middle mb-0">
    <thead>
        <tr>
            <th scope="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                </div>
            </th>
            <th scope="col" class="sortable">
                <a href="#" data-sort="pertanyaan" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Pertanyaan
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'pertanyaan')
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
            <th scope="col">Jawaban</th>
            <th scope="col" class="sortable">
                <a href="#" data-sort="kategori" class="text-decoration-none text-dark d-inline-flex align-items-center sort-link">
                    Kategori
                    <span class="sort-icon ms-1">
                        @if(request('sort') === 'kategori')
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
            <th scope="col">Urutan</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
        <tr>
            <th scope="row">
                <div class="form-check">
                    <input class="form-check-input row-checkbox" type="checkbox"
                        value="{{ $item->id }}" data-id="{{ $item->id }}">
                </div>
            </th>
            <td>{{ Str::limit($item->pertanyaan, 50, '...') }}</td>
            <td>{!! Str::limit(strip_tags($item->jawaban), 75, '...') !!}</td>
            <td class="font-uppercase">
                <span class="badge bg-primary-subtle text-primary">{{ $item->kategori }}</span>
            </td>
            <td class="text-center">{{ $item->urutan ?? 0 }}</td>
            <td>
                <div class="hstack gap-2">
                    <a href="{{  route('admin.faq-bantuan.show', $item->id) }}">
                        <button type="button" class="btn btn-light-primary icon-btn-sm"
                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                            data-bs-placement="top" data-bs-title="Edit FAQ & Bantuan">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </a>
                    <button type="button" class="btn btn-light-danger icon-btn-sm delete-faq-btn"
                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                        data-bs-placement="top" data-bs-title="Delete FAQ & Bantuan"
                        data-faq-id="{{ $item->id }}" data-faq-title="{{ $item->pertanyaan }}">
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
        Showing {{ $data->firstItem() }} - {{ $data->lastItem() }} of {{ $data->total() }} Entries
    </div>
    <div class="ms-auto">
        {{ $data->appends(request()->query())->links('custom-pagination') }}
    </div>
</div>
