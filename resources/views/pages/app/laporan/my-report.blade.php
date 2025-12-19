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
                <div class="card card-report border-0 shadow-none">
                    <a href="{{ route('report.show', $report->code) }}" class="text-decoration-none text-dark">
                        <div class="card-body p-0">
                            {{-- Foto laporan (Disesuaikan buat Vicon biar gak jelek) --}}
                            <div class="card-report-image position-relative mb-2">
                                @if($report->kategoriLaporan->name === 'Vicon')
                                    <div class="w-100 d-flex align-items-center justify-content-center shadow-sm rounded-3" 
                                         style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%); height: 200px;">
                                        <i class="fa-solid fa-video text-white fa-4x opacity-50"></i>
                                    </div>
                                @else
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="" class="w-100 h-auto rounded-3" style="object-fit: cover; height: 200px;">
                                @endif
                                
                                {{-- Nampilin status pake label --}}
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
                                    {{-- Lokasi laporannya (dipotong dikit) --}}
                                    <img src="{{ asset('assets/app/images/icons/MapPin.png') }}" alt="map pin" class="icon me-2">
                                    <p class="text-primary city">{{\Str::substr($report->address, 0, 25)}}.....</p>
                                </div>
                                <p class="text-secondary date">{{\Carbon\Carbon::parse($report->created_at)->format('d M Y H:i')}}</p>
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
