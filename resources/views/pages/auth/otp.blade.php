@extends('layouts.no-nav')

{{-- Judul halaman biar keren --}}
@section('title', 'Verifikasi Kode')

@section('content')
<div class="mt-5">
    <h3 class="fw-bold">Buka Gmail Bapak/Ibu! 🛡️</h3>
    <p class="text-muted">
        Kami baru saja mengirim kode rahasia 6 digit ke: <br>
        <strong>{{ $email }}</strong>
    </p>

    {{-- Alert kalau ada yang salah (misal kodenya ngaco) --}}
    @if($errors->has('code'))
        <div class="alert alert-danger border-0">
            {{ $errors->first('code') }}
        </div>
    @endif

    <form action="{{ route('otp.store') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-4">
            <label for="code" class="form-label fw-bold">Masukkan Kode OTP</label>
            <input type="text" 
                   class="form-control form-control-lg text-center fw-bold @error('code') is-invalid @enderror" 
                   id="code" 
                   name="code" 
                   maxlength="6" 
                   placeholder="------" 
                   style="letter-spacing: 12px; font-size: 2rem;" 
                   autofocus>
        </div>

        <button class="btn btn-primary w-100 py-3 fw-bold" type="submit">
            AKTIFKAN AKUN SAYA 🚀
        </button>

        <p class="text-center mt-4">
            Gak nerima email? Coba cek folder <strong>Spam</strong> <br>
            atau <a href="{{ route('register') }}" class="text-decoration-none text-primary">Daftar Ulang</a> saja.
        </p>
    </form>
</div>
@endsection
