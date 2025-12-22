@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4">
            {{-- Kartu Foto Profil --}}
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <img src="{{ $resident && $resident->avatar ? asset('storage/' . $resident->avatar) : asset('assets/admin/img/undraw_profile.svg') }}" 
                         alt="avatar" class="rounded-circle img-fluid shadow-sm mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <h5 class="font-weight-bold text-primary mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-0">{{ $resident->position ?? 'Teknisi PKE' }}</p>
                    <p class="text-muted small">{{ $user->email }}</p>
                    <hr>
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary btn-sm mx-1">
                            <i class="fas fa-edit mr-1"></i> Edit Profil
                        </a>
                        <a href="{{ route('admin.profile.password') }}" class="btn btn-outline-secondary btn-sm mx-1">
                            <i class="fas fa-key mr-1"></i> Ganti Password
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            {{-- Detail Informasi --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Informasi</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold">Nama Lengkap</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $user->name }}
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold">Email</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $user->email }}
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold">Jabatan</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $resident->position ?? '-' }}
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold">Unit / Divisi</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $resident->unit ?? 'PKE (Pusat Komputer & Elektronik)' }}
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold">Bio/Profil Singkat</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $resident->bio ?? 'Belum ada profil singkat.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
