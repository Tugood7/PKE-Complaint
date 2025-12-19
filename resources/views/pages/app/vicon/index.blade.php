@extends('layouts.app')

@section('title', 'Layanan Operator Vicon')

@section('content')
<div class="mb-4 text-center">
    <div class="icon-vicon mb-3">
        <img src="{{ asset('assets/app/images/icons/Video.png') }}" alt="Vicon Icon" style="width: 80px; height: 80px;">
    </div>
    <h4 class="fw-bold">Request Operator Vicon</h4>
    <p class="text-muted small">Layanan bantuan operator Video Conference (Zoom/GMeet/dll) dari Tim PKE Simfokom.</p>
</div>

{{-- EDUKASI VICON --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background-color: #f8fcf9;">
    <div class="card-body">
        <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-circle-info me-2"></i>Kenapa Butuh Operator?</h6>
        <p class="text-secondary small mb-3">
            Tim PKE (Simfokom) siap membantu Bapak/Ibu untuk mengelola jalannya rapat online agar lebih profesional. Kami akan membantu dalam:
        </p>
        <ul class="text-secondary small ps-3 mb-0">
            <li>Menjadi *Host* atau *Co-Host* rapat.</li>
            <li>Mengatur tampilan slide presentasi.</li>
            <li>Manajemen peserta (Mute/Unmute).</li>
            <li>Rekam kegiatan (*Recording*).</li>
        </ul>
    </div>
</div>

{{-- FORMULIR REQUEST --}}
<div class="mt-4">
    <h6 class="fw-bold mb-3">Isi Formulir Request</h6>
    <form action="{{ route('report.vicon.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="activity_name" class="form-label text-secondary small">Nama Kegiatan / Agenda</label>
            <input type="text" class="form-control @error('activity_name') is-invalid @enderror" 
                id="activity_name" name="activity_name" placeholder="Misal: Rapat Kerja Fakultas" required>
            @error('activity_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="incident_date" class="form-label text-secondary small">Waktu Pelaksanaan</label>
            <input type="datetime-local" class="form-control @error('incident_date') is-invalid @enderror" 
                id="incident_date" name="incident_date" required>
            @error('incident_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="vicon_room" class="form-label text-secondary small">Tempat / Ruangan</label>
            <input type="text" class="form-control @error('vicon_room') is-invalid @enderror" 
                id="vicon_room" name="vicon_room" placeholder="Misal: Gd. Rektorat Lt. 2 / Ruang TU" required>
            @error('vicon_room')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
            KIRIM PERMINTAAN 🚀
        </button>
    </form>
</div>

<div class="mt-4 pt-3 text-center">
    <a href="{{ route('home') }}" class="text-secondary text-decoration-none small">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
    </a>
</div>
@endsection
