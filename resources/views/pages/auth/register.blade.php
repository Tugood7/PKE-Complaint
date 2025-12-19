@extends('layouts.no-nav')

{{-- Judul halaman pendaftaran --}}
@section('title', 'Register')

@section('content')
<h5 class="fw-bold mt-5">Daftar sebagai pengguna baru</h5>
<h7 class="fw-bold mt-5">Sobat PKE👋</h7>

        <p class="text-muted mt-2">Silahkan mengisi form dibawah ini untuk mendaftar</p>

        {{-- Form buat daftar akun baru --}}
        <form action="{{route('register.store')}}" method="POST" class="mt-4" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{old('email')}}">

                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{old('name')}}">

                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="avatar" class="form-label">Foto Profil</label>
                {{-- Input buat upload foto profil --}}
                <input type="file" class="form-control  @error('avatar') is-invalid @enderror" id="avatar" name="avatar">  

                @error('avatar')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="unit" class="form-label">Unit / Divisi</label>
                {{-- Pilihan divisi pegawai (Contoh: TU Teknik, Rektorat, dll) --}}
                <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit">
                    <option value="" selected disabled>Pilih Unit/Divisi</option>
                    <option value="TU Fakultas Teknik" {{ old('unit') == 'TU Fakultas Teknik' ? 'selected' : '' }}>TU Fakultas Teknik</option>
                    <option value="TU Fakultas Hukum" {{ old('unit') == 'TU Fakultas Hukum' ? 'selected' : '' }}>TU Fakultas Hukum</option>
                    <option value="TU Fakultas Ekonomi" {{ old('unit') == 'TU Fakultas Ekonomi' ? 'selected' : '' }}>TU Fakultas Ekonomi</option>
                    <option value="Rektorat" {{ old('unit') == 'Rektorat' ? 'selected' : '' }}>Rektorat</option>
                    <option value="Perpustakaan" {{ old('unit') == 'Perpustakaan' ? 'selected' : '' }}>Perpustakaan</option>
                    <option value="Lainnya" {{ old('unit') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>

                @error('unit')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">

                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
            </div>

            {{-- Tombol buat submit pendaftaran --}}
            <button class="btn btn-primary w-100 mt-2" type="submit" color="primary" id="btn-login">
                Daftar
            </button>

            <div class="d-flex justify-content-between mt-3">
                {{-- Link kalau ternyata sudah punya akun --}}
                <a href="{{route('login')}}" class="text-decoration-none text-primary">Sudah punya akun?</a>
            </div>
        </form>
@endsection