@extends('layouts.app')

{{-- Ini judul halaman yang bakal muncul di tab browser --}}
@section('title', 'Beranda')

@section('content')
    {{-- [NAVBAR] Header Dashboard yang nempel di atas (Fixed) --}}
    <div class="header-nav shadow-sm">
        <h1 class="mb-0 w-100 d-flex justify-content-between align-items-center">
            <div class="d-flex flex-column">
                <span style="font-size: 9px; letter-spacing: 1px; opacity: 0.6; font-weight: 500; text-uppercase: uppercase;">PKE COMPLAINT SYSTEM</span>
                <span class="fw-bold" style="font-size: 14px;">Halo, {{ explode(' ', trim(Auth::user()->name))[0] }}! 👋</span>
            </div>
            {{-- Ikon Switcher Tampilan (Desktop/Mobile) --}}
            <div id="dashboard-view-mode-toggle" class="bg-light p-2 rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
                 style="width: 38px; height: 38px; cursor: pointer;">
                <i id="dashboard-toggle-icon" class="fa-solid fa-desktop text-primary" style="font-size: 15px;"></i>
            </div>
        </h1>
        {{-- [BARU] Teks Berjalan (Marquee) biar sapaannya makin asik --}}
        <div class="marquee-container">
            <span class="marquee-text">Laporkan masalahmu dan kami segera atasi itu...🤝🔥</span>
        </div>
    </div>

    {{-- [KONTENUtama] Dibungkus biar gak ketutup Navbar di atas --}}
    <div class="content-wrapper p-1">
        {{-- Area buat space di atas biar gak mepet banget --}}
        <div class="mb-3"></div>
    
        {{-- [SEKSI] Kategori Masalah --}}
        <div class="mb-4">
            <div class="section-header">
                <span>Pilih Kategori</span>
            </div>
            {{-- List kategori yang bisa dipilih (Lampu, AC, dll) --}}
            {{-- Pakai justify-content-between biar dia nge-fit sejajar sama konten bawah (Gak ada sisa di kanan) --}}
            <div class="d-flex align-items-center justify-content-between py-2" id="category">
                @foreach ($categories as $category)
                    @if($category->name === 'Vicon') @continue @endif
                    <a href="{{route('report.index', ['category' => $category->name])}}" class="category">
                        <div class="icon">
                            <img src="{{ asset('storage/' . $category->image) }}" alt="icon">
                        </div>
                        <p>{{ $category->name }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- [SEKSI] Request Spesial Vicon --}}
        <div class="mb-4">
            <a href="{{ route('report.vicon') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 vicon-card" style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%); overflow: hidden;">
                    <div class="card-body d-flex align-items-center justify-content-between py-3 px-4 position-relative">
                        <div class="d-flex align-items-center gap-3" style="z-index: 2;">
                            <div class="vicon-icon-box">
                                <i class="fa-solid fa-video text-white"></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0">Operator Vicon</h6>
                                <p class="text-white-50 mb-0" style="font-size: 10px;">Butuh bantuan Zoom/Vicon? Klik di sini!</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-white opacity-50" style="z-index: 2;"></i>
                    </div>
                </div>
            </a>
        </div>

        {{-- [SEKSI] Daftar Laporan Terbaru --}}
        <div class="mb-5 pb-5">
            <div class="section-header">
                <span>Pengaduan Terbaru</span>
                <a href="{{route('report.index')}}">Lihat Semua</a>
            </div>

            <div class="d-flex flex-column gap-3">
                @foreach ($reports as $report)
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <a href="{{ route('report.show', $report->code) }}" class="text-decoration-none text-dark">
                            <div class="card-body p-0">
                                <div class="position-relative">
                                    <div style="width: 100%; height: 160px; overflow: hidden;">
                                        @if($report->kategoriLaporan->name === 'Vicon')
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" 
                                                 style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%);">
                                                <i class="fa-solid fa-video text-white fa-3x opacity-30"></i>
                                            </div>
                                        @else
                                            <img src="{{ asset('storage/' . $report->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                        @endif
                                    </div>
                                    
                                    {{-- Badge Status --}}
                                    <div class="position-absolute top-0 end-0 m-3">
                                        @php
                                            $status = $report->statusLaporan->last()->status;
                                            $badgeClass = ($status == 'delivered') ? 'bg-info' : (($status == 'progress') ? 'bg-warning' : (($status == 'completed') ? 'bg-success' : 'bg-danger'));
                                            $statusText = ($status == 'delivered') ? 'Diterima' : (($status == 'progress') ? 'Diproses' : (($status == 'completed') ? 'Selesai' : 'Ditolak'));
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 shadow-sm" style="font-size: 10px;">{{ $statusText }}</span>
                                    </div>
                                </div>

                                <div class="p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-1 text-muted" style="font-size: 11px;">
                                            <i class="fa-solid fa-location-dot text-primary"></i>
                                            <span>{{\Str::substr($report->address, 0, 20)}}...</span>
                                        </div>
                                        <span class="text-muted" style="font-size: 10px;">{{$report->created_at->diffForHumans()}}</span>
                                    </div>
                                    <h6 class="fw-bold mb-0 text-truncate">{{$report->title}}</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
