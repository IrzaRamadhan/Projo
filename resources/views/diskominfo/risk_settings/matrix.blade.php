@extends('partials.layouts.master')

@section('title', 'Matriks Analisis Risiko | Arise Digital App')
@section('title-sub', 'Manajemen Risiko')
@section('pagetitle', 'Matriks Analisis Risiko')

@section('css')
    <style>
        .matrix-cell {
            width: 120px;
            height: 100px;
            text-align: center;
            vertical-align: middle;
            position: relative;
            border: 3px solid #dee2e6;
        }

        .matrix-input {
            width: 60px;
            text-align: center;
            font-weight: bold;
            border: 2px solid #dee2e6;
            background: white;
            font-size: 1.1rem;
            padding: 5px;
            border-radius: 4px;
        }

        .risk-very-low {
            background-color: #93c5fd !important;
            border-color: #3b82f6 !important;
        }

        .risk-low {
            background-color: #86efac !important;
            border-color: #22c55e !important;
        }

        .risk-medium {
            background-color: #fde047 !important;
            border-color: #eab308 !important;
        }

        .risk-high {
            background-color: #fdba74 !important;
            border-color: #f97316 !important;
        }

        .risk-very-high {
            background-color: #f87171 !important;
            border-color: #ef4444 !important;
        }

        .matrix-cell small {
            font-size: 0.75rem;
            font-weight: 600;
            display: block;
            margin-top: 8px;
        }

        .table-bordered> :not(caption)>*>* {
            border-width: 2px;
        }

        /* Updated styles */
        .bg-white-with-border {
            background-color: white !important;
            border: 1px solid #dee2e6 !important;
            /* Add a light border */
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1">Matriks Analisis Risiko</h6>
                        <p class="text-muted mb-0 small">Konfigurasi hubungan Level Kemungkinan × Level Dampak = Besaran
                            Risiko</p>
                    </div>
                    <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('diskominfo.risk-settings.update-matrix') }}">
                    @csrf
                    @method('PUT')

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered text-center align-middle">
                            <thead class="bg-white">
                                <tr>
                                    <th rowspan="2" class="align-middle bg-white-with-border" style="width: 100px;">
                                        <div class="text-info fw-semibold">Level Kemungkinan</div>
                                        <div class="text-muted small">↓</div>
                                    </th>
                                    <th colspan="5" class="bg-white-with-border">
                                        <div class="text-danger fw-semibold">Level Dampak →</div>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="bg-white-with-border" style="width: 120px;">1</th>
                                    <th class="bg-white-with-border" style="width: 120px;">2</th>
                                    <th class="bg-white-with-border" style="width: 120px;">3</th>
                                    <th class="bg-white-with-border" style="width: 120px;">4</th>
                                    <th class="bg-white-with-border" style="width: 120px;">5</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($possibility = 1; $possibility <= 5; $possibility++)
                                    <tr>
                                        <th class="bg-white-with-border">{{ $possibility }}</th>
                                        @for ($impact = 1; $impact <= 5; $impact++)
                                            @php
                                                $index = ($possibility - 1) * 5 + ($impact - 1);
                                                $cell = $matrixGrid[$index];
                                            @endphp
                                            <td class="matrix-cell {{ $cell['risk_class'] }}">
                                                <input type="hidden"
                                                    name="matrix[{{ $index }}][level_kemungkinan_id]"
                                                    value="{{ $possibility }}">
                                                <input type="hidden" name="matrix[{{ $index }}][level_dampak_id]"
                                                    value="{{ $impact }}">
                                                <input type="number" name="matrix[{{ $index }}][besaran]"
                                                    class="form-control form-control-sm matrix-input mx-auto"
                                                    value="{{ $cell['besaran'] }}" min="1" max="25" required
                                                    onchange="updateRiskCategory(this, {{ $index }})" disabled>
                                                <small class="text-dark d-block mt-1 fw-semibold"
                                                    id="risk-category-{{ $index }}">
                                                    {{ $cell['klasifikasi'] }}
                                                </small>
                                            </td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border">
                        <h6 class="mb-3">Keterangan Kategori Risiko:</h6>
                        <div class="row g-2">
                            <div class="col-md-2">
                                <div class="p-2 rounded risk-very-low border">
                                    <strong>Sangat Rendah:</strong> 1-5
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="p-2 rounded risk-low border">
                                    <strong>Rendah:</strong> 6-10
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-2 rounded risk-medium border">
                                    <strong>Sedang:</strong> 11-15
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="p-2 rounded risk-high border">
                                    <strong>Tinggi:</strong> 16-20
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-2 rounded risk-very-high border">
                                    <strong>Sangat Tinggi:</strong> 21-25
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-light">
                            <i class="ri-close-line me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i>Simpan Matriks
                        </button>
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function updateRiskCategory(input, index) {
            const value = parseInt(input.value);
            const categoryElement = document.getElementById('risk-category-' + index);
            const cell = input.closest('td');

            // Remove all risk classes
            cell.classList.remove('risk-very-low', 'risk-low', 'risk-medium', 'risk-high', 'risk-very-high');

            // Determine category and class
            let category, riskClass;
            if (value >= 1 && value <= 5) {
                category = 'Sangat Rendah';
                riskClass = 'risk-very-low';
            } else if (value >= 6 && value <= 10) {
                category = 'Rendah';
                riskClass = 'risk-low';
            } else if (value >= 11 && value <= 15) {
                category = 'Sedang';
                riskClass = 'risk-medium';
            } else if (value >= 16 && value <= 20) {
                category = 'Tinggi';
                riskClass = 'risk-high';
            } else if (value >= 21 && value <= 25) {
                category = 'Sangat Tinggi';
                riskClass = 'risk-very-high';
            } else {
                category = 'Invalid';
                riskClass = '';
            }

            // Update display
            categoryElement.textContent = category;
            if (riskClass) {
                cell.classList.add(riskClass);
            }
        }
    </script>
@endsection
