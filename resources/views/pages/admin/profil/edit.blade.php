@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="container-fluid">
    <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Profil</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="position">Jabatan / Posisi</label>
                            <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                   id="position" name="position" value="{{ old('position', $resident->position) }}" 
                                   placeholder="Contoh: Teknisi Jaringan, Kasubag PKE, dll">
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="avatar">Foto Profil</label>
                            <div class="mb-2">
                                <img src="{{ $resident && $resident->avatar ? asset('storage/' . $resident->avatar) : asset('assets/admin/img/undraw_profile.svg') }}" 
                                     alt="preview" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                            <input type="file" class="form-control-file @error('avatar') is-invalid @enderror" 
                                   id="avatar" name="avatar">
                            <small class="form-text text-muted">Format: JPG, PNG, JPEG. Maks: 2MB</small>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bio">Bio / Profil Singkat</label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                      id="bio" name="bio" rows="4" placeholder="Ceritakan sedikit tentang Anda...">{{ old('bio', $resident->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
