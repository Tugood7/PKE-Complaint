@extends('layouts.app')

{{-- Judul halaman di tab browser --}}
@section('title', 'Laporan Saya')

@section('content')
    {{-- Menu Tab buat milih status laporan yang mau diliat (Terkirim, Diproses, dsb) --}}
    <ul class="nav nav-tabs" id="filter-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link {{request('status')==='delivered' ? 'active' : ''}}"
                href="{{url()->current()}}?status=delivered" id="terkirim-tab" role="tab">
                Terkirim</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{request('status')==='progress' ? 'active' : ''}}"
                href="{{url()->current()}}?status=progress" id="terkirim-tab" role="tab">
                Diproses</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{request('status')==='completed' ? 'active' : ''}}"
                href="{{url()->current()}}?status=completed" id="terkirim-tab" role="tab">
                Selesai</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{request('status')==='rejected' ? 'active' : ''}}"
                href="{{url()->current()}}?status=rejected" id="terkirim-tab" role="tab">
                Ditolak</a>
            </li>
        </ul>

        {{-- Isi dari tiap tab --}}
        <div class="tab-content" id="myTabContent">
            {{-- Bagian buat nampilin daftar laporan (semua tab pake ini) --}}
            <div class="tab-pane fade show active" id="terkirim-tab-pane" role="tabpanel" aria-labelledby="terkirim-tab"
                tabindex="0">
                <div class="d-flex flex-column gap-3 mt-3">
                    {{-- Kita looping laporannya satu-satu --}}
                    @forelse ($reports as $report)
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
                    {{-- Kalau ternyata laporannya kosong (gak ada data) --}}
                    @empty
                        <div class="d-flex flex-column justify-content-center align-items-center" style="height: 75vh;"
                        id="no-reports">
                        {{-- Animasi Lottie biar gak sepi --}}
                        <div id="lottie"></div>
                        <h5 class="mt-3">Belum ada laporan</h5>
                        <a href="{{route('report.create')}}" class="btn btn-primary py-2 px-4 mt-3">
                            Buat Laporan
                        </a>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Tab lain (Diproses, Selesai, Ditolak) isinya sama aja sebenernya --}}
            {{-- Note: Karena script-nya udah di-handle controller berdasarkan query 'status', 
                 isi dari tab-pane ini sebenernya bisa disimpen di satu tempat aja biar gak repot. 
                 Tapi buat sekarang kita biarin dulu ya biar gak ngerusak struktur aslinya. --}}
        </div>
@endsection

@section('scripts')
    {{-- Script buat ngejalanin animasi Lottie "Data Gak Ada" --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var animation = bodymovin.loadAnimation({
                container: document.getElementById('lottie'),
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: "{{ asset('assets/app/lottie/not-found.json') }}"
            });
        });
    </script>
@endsection
