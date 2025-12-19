@extends('layouts.app')

@section('title', 'Ganti Kata Sandi')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('profile') }}" class="text-dark me-3">
        <i class="fa-solid fa-arrow-left fa-lg"></i>
    </a>
    <h4 class="mb-0">Ganti Kata Sandi</h4>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <p class="text-muted small mb-0">
            <i class="fa-solid fa-circle-info me-1"></i> 
            Pilih kata sandi yang kuat dan jangan kasih tau siapa-siapa ya Pak/Bu!
        </p>
    </div>
</div>

<form action="{{ route('profile.update-password') }}" method="POST">
    @csrf
    
    {{-- Kata Sandi Sekarang --}}
    <div class="mb-3">
        <label for="current_password" class="form-label text-secondary small">Kata Sandi Sekarang</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-key text-muted"></i></span>
            <input type="password" class="form-control border-start-0 @error('current_password') is-invalid @enderror" 
                id="current_password" name="current_password" placeholder="Ketik sandi saat ini" required>
            @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4">

    {{-- Kata Sandi Baru --}}
    <div class="mb-3">
        <label for="new_password" class="form-label text-secondary small">Kata Sandi Baru</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
            <input type="password" class="form-control border-start-0 @error('new_password') is-invalid @enderror" 
                id="new_password" name="new_password" placeholder="Minimal 8 karakter" required>
            @error('new_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Konfirmasi Kata Sandi Baru --}}
    <div class="mb-4">
        <label for="new_password_confirmation" class="form-label text-secondary small">Ulangi Kata Sandi Baru</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-check-double text-muted"></i></span>
            <input type="password" class="form-control border-start-0" 
                id="new_password_confirmation" name="new_password_confirmation" placeholder="Ketik ulang sandi baru" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
        UPDATE KATA SANDI 🛡️
    </button>
</form>
@endsection
