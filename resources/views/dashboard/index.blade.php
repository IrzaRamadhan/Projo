@extends('partials.layouts.master')

@section('title', 'Dashboard | Arise')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- Header Section (Optional, if needed to match "MAIN HERE" or similar) -->
        <!-- <div class="row mb-3">
            <div class="col-12">
                <h4 class="fw-bold">Dashboard</h4>
            </div>
        </div> -->

        <!-- Row 1: Summary Cards -->
        <div class="row">
            <!-- Card 1: Total Aset Aktif -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-medium mb-1">Total Aset Aktif</p>
                                <h2 class="fw-bold mb-2">{{ number_format($totalAktif) }}</h2>
                                <p class="text-muted mb-3">Semua Aset Aktif</p>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <h5 class="mb-0 fw-bold">{{ number_format($totalAktifTi) }}</h5>
                                        <small class="text-muted">TI</small>
                                    </div>
                                    <div class="vr mx-2"></div>
                                    <div class="ms-2">
                                        <h5 class="mb-0 fw-bold">{{ number_format($totalAktifNonTi) }}</h5>
                                        <small class="text-muted">Non TI</small>
                                    </div>
                                </div>
                            </div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                    <i class="ri-macbook-line text-info"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Due Maintenance -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-medium mb-1">Due Maintenance</p>
                                <h2 class="fw-bold mb-2">{{ number_format($dueMaintenance) }}</h2>
                                <p class="text-muted mb-3">Semua Aset</p>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <h5 class="mb-0 fw-bold">{{ number_format($dueMaintenanceTi) }}</h5>
                                        <small class="text-muted">TI</small>
                                    </div>
                                    <div class="vr mx-2"></div>
                                    <div class="ms-2">
                                        <h5 class="mb-0 fw-bold">{{ number_format($dueMaintenanceNonTi) }}</h5>
                                        <small class="text-muted">Non TI</small>
                                    </div>
                                </div>
                            </div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-warning-subtle rounded-circle fs-2">
                                    <i class="ri-tools-line text-warning"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Residual Risk -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-medium mb-1">Residual Risk</p>
                                <h2 class="fw-bold mb-2">{{ number_format($residualRisk) }}</h2>
                                <p class="text-muted mb-3">Semua Aset</p>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <h5 class="mb-0 fw-bold">{{ number_format($residualRiskTi) }}</h5>
                                        <small class="text-muted">TI</small>
                                    </div>
                                    <div class="vr mx-2"></div>
                                    <div class="ms-2">
                                        <h5 class="mb-0 fw-bold">{{ number_format($residualRiskNonTi) }}</h5>
                                        <small class="text-muted">Non TI</small>
                                    </div>
                                </div>
                            </div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-primary-subtle rounded-circle fs-2">
                                    <i class="ri-file-list-3-line text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: End-of-Life / Non Aktif -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-medium mb-1">End-of-Life / Non Aktif</p>
                                <h2 class="fw-bold mb-2">{{ number_format($eolTotal) }}</h2>
                                <p class="text-muted mb-3">Semua Aset</p>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <h5 class="mb-0 fw-bold">{{ number_format($eolTi) }}</h5>
                                        <small class="text-muted">TI</small>
                                    </div>
                                    <div class="vr mx-2"></div>
                                    <div class="ms-2">
                                        <h5 class="mb-0 fw-bold">{{ number_format($eolNonTi) }}</h5>
                                        <small class="text-muted">Non TI</small>
                                    </div>
                                </div>
                            </div>
                            <!-- No icon in design for this one, or maybe hidden? Keeping consistent layout -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Charts & Lists -->
        <div class="row">
            <!-- Chart: Tren Pemeliharaan -->
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header border-0 align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Tren Pemeliharaan Kondisi Aset</h4>
                    </div>
                    <div class="card-body">
                        <div id="maintenance_trend_chart" class="apex-charts" dir="ltr"></div>
                        <div class="mt-3">
                            <small class="text-muted">Ada opsi, utk pilih line chart dengan periode (1W, 1B, triwulan, quartal, semester, 1 tahun)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List: Due Maintenance -->
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header border-0 align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Daftar Aset Paling Dekat Dengan Due Maintenance (Top 10 / Filter Dinas)</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm table-centered align-middle table-nowrap mb-0">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col">Kode</th>
                                        <th scope="col">Nama Aset</th>
                                        <th scope="col">Dinas</th>
                                        <th scope="col">Lokasi</th>
                                        <th scope="col">Kondisi</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topDueMaintenance as $item)
                                        <tr>
                                            <td>{{ $item->kode_bmd ?? $item->id }}</td>
                                            <td>{{ $item->nama_asset }}</td>
                                            <td>{{ $item->unitKerja->nama ?? '-' }}</td>
                                            <td>{{ $item->assetBarang->lokasi->nama ?? '-' }}</td>
                                            <td>{{ $item->assetBarang->kondisi ?? '-' }}</td>
                                            <td>{{ $item->status }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Tidak ada aset yang mendekati jadwal pemeliharaan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Heatmap & Risk List -->
        <div class="row mt-4">
            <!-- Chart: Heatmap Risiko -->
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header border-0 align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Heatmap Risiko (Probabilitas x Dampak)</h4>
                    </div>
                    <div class="card-body">
                        <div id="risk_heatmap_chart" class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div>

            <!-- List: Risk Priority -->
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header border-0 align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Daftar Risiko Prioritas (Top 10)</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm table-centered align-middle table-nowrap mb-0">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Judul Risiko</th>
                                        <th scope="col">Dinas</th>
                                        <th scope="col">Level</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topRisks as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->kejadian }}</td>
                                            <td>{{ $item->asset->unitKerja->nama ?? '-' }}</td>
                                            <td>{{ $item->risk_score }} ({{ $item->levelDampak->nama ?? '' }} x {{ $item->levelKemungkinan->nama ?? '' }})</td>
                                            <td>{!! $item->kategori_risiko_badge !!}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Tidak ada data risiko.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 4: Map -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-0 align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Peta Lokasi Aset</h4>
                    </div>
                    <div class="card-body">
                        <div id="assets-map" style="height: 400px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- End Page-content -->

@endsection

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('js')
<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // --- Maintenance Trend Chart (Real Data) ---
        var optionsTrend = {
            series: [
                { name: "Maintenance", data: @json($trendData) }
            ],
            chart: {
                height: 350,
                type: 'line',
                zoom: { enabled: false },
                toolbar: { show: false }
            },
            colors: ['#f06548'],
            dataLabels: { enabled: false },
            stroke: { width: 3, curve: 'smooth' },
            grid: { row: { colors: ['transparent', 'transparent'], opacity: 0.2 }, borderColor: '#f1f1f1' },
            xaxis: { categories: @json($trendMonths) },
            legend: { position: 'top', horizontalAlign: 'right' }
        };
        var chartTrend = new ApexCharts(document.querySelector("#maintenance_trend_chart"), optionsTrend);
        chartTrend.render();

        // --- Risk Heatmap Chart (Real Data) ---
        var optionsHeatmap = {
            series: @json($heatmapData),
            chart: { height: 350, type: 'heatmap', toolbar: { show: false } },
            plotOptions: {
                heatmap: {
                    shadeIntensity: 0.5,
                    colorScale: {
                        ranges: [
                            { from: 0, to: 0, color: '#f3f6f9', name: 'None' },
                            { from: 1, to: 10, color: '#0ab39c', name: 'Low' },
                            { from: 11, to: 50, color: '#f7b84b', name: 'Medium' },
                            { from: 51, to: 100, color: '#f06548', name: 'High' }
                        ]
                    }
                }
            },
            dataLabels: { enabled: true },
            title: { text: '' }
        };
        var chartHeatmap = new ApexCharts(document.querySelector("#risk_heatmap_chart"), optionsHeatmap);
        chartHeatmap.render();

        // --- Map Initialization ---
        var map = L.map('assets-map').setView([-6.200000, 106.816666], 13); // Default Jakarta
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add markers from data
        var assets = @json($mapAssets);
        assets.forEach(function(asset) {
            if(asset.lat && asset.long) {
                L.marker([asset.lat, asset.long])
                    .addTo(map)
                    .bindPopup("<b>" + asset.nama_asset + "</b><br>" + asset.status);
            }
        });
    });
</script>
@endsection
