@extends('layouts.app')

{{-- Judul halaman di tab browser --}}
@section('title', 'Daftar Pengaduan')

@section('content')
<div class="py-3" id="reports">
            <div class="d-flex justify-content-between align-items-center">
                {{-- Nampilin jumlah total laporan yang sesuai sama filter/kategori --}}
                <p class="text-muted">{{$reports->count()}} Pengaduan Di </p>

                {{-- Tombol filter (buat milih-milih laporan) --}}
                <button class="btn btn-filter" type="button">
                    <i class="fa-solid fa-filter me-2"></i>
                    Filter
                </button>

            </div>
                {{-- Kalo lagi nge-filter berdasarkan kategori, nampilin nama kategorinya --}}
                @if(request()->category)
                    Kategori {{request()->category}}
                @endif

            {{-- List laporannya --}}
            <div class="d-flex flex-column gap-3 mt-3">
                @foreach ($reports as $report)
                <div class="card card-report border-0 shadow-none">
                    {{-- Tiap card bisa diklik buat liat detail laporannya --}}
                    <a href="{{route('report.show', $report->code)}}" class="text-decoration-none text-dark">
                        <div class="card-body p-0">
                            {{-- Foto laporan (Logic Vicon: Ikon, Laporan Biasa: Foto) --}}
                            <div class="card-report-image position-relative mb-2">
                                @if($report->kategoriLaporan->name === 'Vicon')
                                    <div class="w-100 d-flex align-items-center justify-content-center shadow-sm rounded-3" 
                                         style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%); height: 200px;">
                                        <i class="fa-solid fa-video text-white fa-4x opacity-50"></i>
                                    </div>
                                @else
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="" class="w-100 h-auto rounded-3" style="object-fit: cover; height: 200px;">
                                @endif
                                
                                {{-- Nampilin status terakhir laporan pake label warna-warni --}}
                                @if ($report->statusLaporan->last()->status == 'delivered')
                                    <div class="badge-status accepted">Diterima</div>
                                @endif
                                @if ($report->statusLaporan->last()->status == 'progress')
                                    <div class="badge-status on-process">Diproses</div>
                                @endif
                                @if ($report->statusLaporan->last()->status == 'completed')
                                    <div class="badge-status done">Selesai</div>
                                @endif
                                @if ($report->statusLaporan->last()->status == 'rejected')
                                    <div class="badge-status rejected" style="background-color: #FF0000">Ditolak</div>
                                @endif 
                            </div>

                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <div class="d-flex align-items-center">
                                    {{-- Lokasi laporannya (alamat lengkap) --}}
                                    <img src="{{ asset('assets/app/images/icons/MapPin.png') }}" alt="map pin" class="icon me-2">
                                    <p class="text-primary city">{{ $report->address }}</p>
                                </div>
                                {{-- Kapan laporan ini dibikin --}}
                                <p class="text-secondary date">{{\Carbon\Carbon::parse($report->created_at)->format('d M Y H:i')}}</p>
                            </div>

                            {{-- Judul laporannya --}}
                            <h1 class="card-title">{{$report->title}}</h1>
                        </div> {{-- Tutup card-body --}}
                    </a> {{-- Tutup anchor --}}
                </div> {{-- Tutup card --}}
                @endforeach
            </div>
        </div>
    </div>
@endsection