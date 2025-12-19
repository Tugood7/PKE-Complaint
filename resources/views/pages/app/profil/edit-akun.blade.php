@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('profile') }}" class="text-dark me-3">
        <i class="fa-solid fa-arrow-left fa-lg"></i>
    </a>
    <h4 class="mb-0">Pengaturan Akun</h4>
</div>

<form action="{{ route('profile.update-account') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    {{-- Bagian Upload Foto Profil --}}
    <div class="text-center mb-4">
        <label for="avatar" class="cursor-pointer">
            <div class="position-relative d-inline-block">
                <img src="{{ $user->pegawai ? asset('storage/' . $user->pegawai->avatar) : asset('assets/app/images/default-avatar.png') }}" 
                    alt="avatar" class="avatar-large" id="avatar-preview" 
                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%;">
                <div class="position-absolute bottom-0 end-0 bg-primary text-white p-2 rounded-circle shadow-sm" style="width: 35px; height: 35px; line-height: 18px;">
                    <i class="fa-solid fa-camera fa-xs"></i>
                </div>
            </div>
        </label>
        <input type="file" id="avatar" name="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
        @error('avatar')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
        <p class="text-muted small mt-2">Klik foto untuk ganti</p>
    </div>

    {{-- Input Nama Lengkap --}}
    <div class="mb-3">
        <label for="name" class="form-label text-secondary small">Nama Lengkap</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" 
            id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Pilihan Unit / Divisi Kerja (Pake Dropdown biar gak capek ngetik) --}}
    <div class="mb-4">
        <label for="unit" class="form-label text-secondary small">Unit / Divisi Kerja</label>
        <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>
            <option value="" disabled>Pilih Unit/Divisi</option>
            <option value="TU Fakultas Teknik" {{ old('unit', $user->pegawai->unit ?? '') == 'TU Fakultas Teknik' ? 'selected' : '' }}>TU Fakultas Teknik</option>
            <option value="TU Fakultas Hukum" {{ old('unit', $user->pegawai->unit ?? '') == 'TU Fakultas Hukum' ? 'selected' : '' }}>TU Fakultas Hukum</option>
            <option value="TU Fakultas Ekonomi" {{ old('unit', $user->pegawai->unit ?? '') == 'TU Fakultas Ekonomi' ? 'selected' : '' }}>TU Fakultas Ekonomi</option>
            <option value="Rektorat" {{ old('unit', $user->pegawai->unit ?? '') == 'Rektorat' ? 'selected' : '' }}>Rektorat</option>
            <option value="Perpustakaan" {{ old('unit', $user->pegawai->unit ?? '') == 'Perpustakaan' ? 'selected' : '' }}>Perpustakaan</option>
            <option value="Lainnya" {{ old('unit', $user->pegawai->unit ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
        SIMPAN PERUBAHAN
    </button>
</form>

<script>
    // Fungsi buat ngintip foto yang baru dipilih biar langsung muncul di layar
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
