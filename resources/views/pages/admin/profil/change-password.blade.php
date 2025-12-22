@extends('layouts.admin')

@section('title', 'Ganti Password')

@section('content')
<div class="container-fluid">
    <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>

    <div class="card shadow mb-4" style="max-width: 600px;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Ganti Kata Sandi</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Password Sekarang</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                           id="current_password" name="current_password" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-key mr-1"></i> Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
