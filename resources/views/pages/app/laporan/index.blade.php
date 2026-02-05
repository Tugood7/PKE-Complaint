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
                <div class="card card-report border-0">
                    <a href="{{ route('report.show', $report->code) }}" class="text-decoration-none text-dark">
                        <div class="card-report-image position-relative">
                            @if($report->kategoriLaporan->name === 'Vicon')
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" 
                                     style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%);">
                                    <i class="fa-solid fa-video text-white fa-3x opacity-50"></i>
                                </div>
                            @elseif($report->image)
                                <img src="{{ asset('storage/' . $report->image) }}" alt="">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                    <i class="fa-solid fa-image text-muted fa-3x opacity-25"></i>
                                </div>
                            @endif
                            
                            {{-- Status Badge --}}
                            @php
                                $status = $report->statusLaporan->last()->status;
                                $statusName = [
                                    'delivered' => 'Diterima',
                                    'progress' => 'Diproses',
                                    'completed' => 'Selesai',
                                    'rejected' => 'Ditolak'
                                ][$status] ?? $status;
                            @endphp
                            <div class="badge-status {{ $status }}">{{ $statusName }}</div>
                        </div>

                        <div class="card-body p-0 mt-2">
                             <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="city">
                                    <i class="fa-solid fa-location-dot me-1"></i> {{\Str::limit($report->address, 20)}}
                                </span>
                                <span class="date">
                                    <i class="fa-regular fa-calendar-days me-1"></i> {{\Carbon\Carbon::parse($report->created_at)->translatedFormat('d M Y')}}
                                </span>
                            </div>
                            <h1 class="card-title">{{$report->title}}</h1>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection