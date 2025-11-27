@extends('partials.layouts.master')

@section('title', 'Profile User | Arise Digital App')

@section('title-sub', 'Profile')
@section('pagetitle', 'Profile User')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">
        <!-- Profile Header Card -->
        <div class="card overflow-hidden mb-4">
            <div class="card-body h-176px"
                style="background-image: url('{{ asset('assets/images/background.png') }}');background-repeat: no-repeat;background-position: right;">
            </div>
            <div class="mt-2">
                <div class="card-body p-5">
                    <div class="d-flex flex-wrap align-items-start gap-5">
                        <div class="mt-n12 flex-shrink-0">
                            <div class="position-relative d-inline-block">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar Image"
                                        class="h-128px w-128px shadow-lg rounded-circle" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="Avatar Image"
                                        class="h-128px w-128px  shadow-lg rounded-circle">
                                @endif
                                <span class="position-absolute profile-dot bg-success rounded-circle">
                                    <span class="visually-hidden">online</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-4">
                                <h5 class="mb-1">{{ $user->name }} 
                                    <!-- @if($user->email_verified_at)
                                        <i class="bi bi-patch-check-fill fs-16 ms-1 text-info"></i>
                                    @endif -->
                                </h5>
                                <p class="text-muted fs-12 mb-0">
                                    {{ $user->role ? $user->role->nama : 'User' }} 
                                    @if($user->unitKerja)
                                        - {{ $user->unitKerja->nama }}
                                    @endif
                                </p>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-person fs-16"></i>
                                        <p class="text-muted mb-0 small">Username</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->username }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-envelope fs-16"></i>
                                        <p class="text-muted mb-0 small">Email</p>
                                    </div>
                                    <h6 class="mb-0 text-break">{{ $user->email }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-building fs-16"></i>
                                        <p class="text-muted mb-0 small">Dinas</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->unitKerja ? $user->unitKerja->nama : '-' }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-shield-check fs-16"></i>
                                        <p class="text-muted mb-0 small">Status</p>
                                    </div>
                                    <h6 class="mb-0">
                                        <span class="badge bg-{{ $user->status == 'aktif' ? 'success' : 'secondary' }}-subtle text-{{ $user->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($user->status ?? 'Active') }}
                                        </span>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Profile Information</h5>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-medium">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name', $user->name) }}" 
                                           placeholder="Enter your name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="username" class="form-label fw-medium">Username</label>
                                    <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                           id="username" name="username" 
                                           value="{{ old('username', $user->username) }}" 
                                           placeholder="Enter your username" required>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-medium">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" 
                                           value="{{ old('email', $user->email) }}" 
                                           placeholder="Enter your email" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="dinas_id" class="form-label fw-medium">Dinas</label>
                                    <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                            id="dinas_id" name="dinas_id">
                                        <option value="">Pilih Dinas</option>
                                        @foreach(\App\Models\Dinas::all() as $dinas)
                                            <option value="{{ $dinas->id }}" 
                                                // {{ old('dinas_id', $user->dinas_id) == $dinas->id ? 'selected' : '' }}> // TODO: Field removed from migration
                                                {{ $dinas->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dinas_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="alamat" class="form-label fw-medium">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" 
                                              rows="3"
                                              placeholder="Masukkan alamat lengkap Anda">{{ old('alamat', $user->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="avatar" class="form-label fw-medium">Profile Image</label>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                                             alt="Current Avatar" 
                                             class="rounded-circle" 
                                             style="width: 80px; height: 80px; object-fit: cover;"
                                             id="avatar-preview">
                                    @else
                                        <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" 
                                             alt="Default Avatar" 
                                             class="rounded-circle" 
                                             style="width: 80px; height: 80px; object-fit: cover;"
                                             id="avatar-preview">
                                    @endif
                                </div>
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                       id="avatar" name="avatar" 
                                       accept="image/*"
                                       onchange="previewImage(event)">
                                <small class="text-muted">Accepted formats: JPG, PNG, GIF. Max size: 2MB</small>
                                @error('avatar')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i>SAVE CHANGES
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->
@endsection

@section('js')
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('avatar-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection