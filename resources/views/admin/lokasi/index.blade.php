@extends('partials.layouts.master')

@section('title', 'Lokasi | Arise Digital App')

@section('title-sub', 'Master Data')
@section('pagetitle', 'Lokasi')
@section('css')
    <!-- Picker CSS -->
    <link rel="stylesheet" href="{{  asset('assets/libs/air-datepicker/air-datepicker.css') }}">
    <!-- Selector Css -->
    <link rel="stylesheet" href="{{  asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <!-- Sweet Alert css-->
    <link href="{{  asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                Lokasi <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $lokasis->total() }}</span>
                            </h6>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <div class="dropdown">
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="javascript:void(0)">Newest</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">Date Added</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">A - Z</a></li>
                                    </ul>
                                </div>
                                <a href="{{ route('lokasi.create') }}" class="btn btn-light-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-box table-responsive">
                            <table class="table text-nowrap align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="flexCheckDefault"
                                                    id="flexCheckDefault">
                                            </div>
                                        </th>
                                        <th scope="col">Nama</th>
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
                                                <input class="form-check-input" type="checkbox" value="flexCheckDefault1"
                                                    id="flexCheckDefault1">
                                            </div>
                                        </th>
                                        <td>{{ $lokasi->nama }}</td>
                                        <td>{{ $lokasi->alamat }}</td>
                                        <td>
                                            <i class="bi bi-geo-alt me-2 text-muted"></i>
                                            {{ $lokasi->latitude }}, {{ $lokasi->longitude }}
                                        </td>
                                        <td>
                                            <div class="hstack gap-2">
                                                <a href="{{ route('lokasi.show', $lokasi) }}" class="btn btn-light-secondary icon-btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                    data-bs-placement="top" data-bs-title="Detail Lokasi">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('lokasi.edit', $lokasi) }}">
                                                    <button type="button" class="btn btn-light-primary icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Edit Lokasi">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </a>
                                                <form id="delete-form-{{ $lokasi->id }}" action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-light-danger icon-btn-sm delete-lokasi-btn"
                                                    data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                    data-bs-placement="top" data-bs-title="Hapus Lokasi"
                                                    data-form-id="delete-form-{{ $lokasi->id }}" data-lokasi-name="{{ $lokasi->nama }}">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>   
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap gap-3 align-items-center m-5">
                            <div class="fw-medium"> 
                                Showing {{ $lokasis->firstItem() }} - {{ $lokasis->lastItem() }} of {{ $lokasis->total() }} Entries
                            </div>
                            <div class="ms-auto">
                                {{ $lokasis->links('custom-pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')

    <!-- Datepicker Js -->
    <script src="{{ asset('assets/libs/air-datepicker/air-datepicker.js') }}"></script>
    <!-- Selector Js -->
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{  asset('assets/js/app.js') }}"></script>
    
    <!-- Password Toggle Script -->
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Toast Mixin Setup
        const ToastMixin = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        // Delete Lokasi Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-lokasi-btn');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const formId = this.getAttribute('data-form-id');
                    const lokasiName = this.getAttribute('data-lokasi-name');
                    
                    // Show SweetAlert confirmation
                    Swal.fire({
                        title: 'Yakin hapus?',
                        html: `Anda akan menghapus lokasi <strong>"${lokasiName}"</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        }
                    });
                });
            });
        });

        // Show success/error toast based on session flash messages
        @if(session('success'))
            const successMessage = @json(session('success'));
            ToastMixin.fire({
                icon: 'success',
                title: successMessage
            });
        @endif

        @if(session('error'))
            const errorMessage = @json(session('error'));
            ToastMixin.fire({
                icon: 'error',
                title: errorMessage
            });
        @endif
    </script>
@endsection
