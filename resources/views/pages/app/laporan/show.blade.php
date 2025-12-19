@extends ('layouts.app')

{{-- Judul halaman di tab browser --}}
@section('title', 'Detail Pengaduan')

@section('content')
        {{-- Header buat tombol balik ke beranda --}}
        <div class="header-nav">
            <a href="{{route('home')}}">
                <img src="{{asset('assets/app/images/icons/ArrowLeft.svg')}}" alt="arrow-left">
            </a>

            <h1>Detail Laporan {{$report -> title}}</h1>
        </div>

        {{-- Foto bukti laporan atau Banner Vicon --}}
        @if($report->kategoriLaporan->name === 'Vicon')
            {{-- [BARU] Banner header khusus Vicon biar cakep dan gak kosong --}}
            <div class="row mt-5">
                <div class="col-12">
                    <div class="w-100 d-flex align-items-center justify-content-center shadow-sm rounded-4" 
                         style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%); height: 180px;">
                        <i class="fa-solid fa-video text-white fa-4x opacity-50"></i>
                    </div>
                </div>
            </div>
        @else
            <img src="{{asset('storage/' . $report->image)}}" alt="" class="report-image mt-5">
        @endif

        {{-- Judul laporannya --}}
        <h1 class="report-title mt-3">{{$report->title}}</h1>

        {{-- Kartu informasi detail laporan --}}
        <div class="card card-report-information mt-4">
            <div class="card-body">
                <div class="card-title mb-4 fw-bold">Detail Informasi</div>

                <div class="row mb-3">
                    <div class="col-4 text-secondary">Code</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        <p>{{$report->code}}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-secondary">Tanggal Lapor</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        <p>{{\Carbon\Carbon::parse($report->created_at)->format('d M Y H:i')}}</p>
                    </div>
                </div>
                {{-- [BARU] Nampilin waktu pas kejadiannya terjadi --}}
                <div class="row mb-3">
                    <div class="col-4 text-secondary">Waktu Kejadian</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        <p>{{\Carbon\Carbon::parse($report->incident_date)->format('d M Y H:i')}}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-secondary">Kategori</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        <p>{{$report->kategoriLaporan->name}}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-secondary">Lokasi</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        <p>{{$report->address}}</p>
                    </div>
                </div>

                {{-- [BARU] Kalau ini laporan vicon, tampilin detail ruangannya --}}
                @if ($report->vicon_room)
                    <div class="row mb-3">
                        <div class="col-4 text-secondary">Ruang Rapat</div>
                        <div class="col-8 d-flex text-primary fw-bold">
                            <span class="me-2 text-secondary fw-normal">:</span>
                            <p>{{$report->vicon_room}}</p>
                        </div>
                    </div>
                @endif

                {{-- [BARU] Tombol GASS ZOOM kalau link sudah dikasih teknisi --}}
                @if ($report->vicon_link)
                    <div class="row mb-3">
                        <div class="col-12 mt-2">
                             <a href="{{ $report->vicon_link }}" target="_blank" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm py-2">
                                <i class="fa-solid fa-video me-2"></i> BUKA LINK RAPAT (ZOOM/VICON)
                             </a>
                        </div>
                    </div>
                @endif
                <div class="row mb-3">
                    <div class="col-4 text-secondary">Status</div>
                    <div class="col-8 d-flex">
                        <span class="me-2">:</span>
                        {{-- Cek status terakhir buat nentuin label yang muncul --}}
                         @if (optional($report->statusLaporan->last())->status == 'delivered')
                        <div class="badge-pending ">
                            <img src="{{asset('assets/app/images/icons/CircleNotch.svg')}}" alt="pending">
                            <p>Diterima</p>
                        </div>
                        @endif
                        @if (optional($report->statusLaporan->last())->status == 'progress')
                        <div class="badge-pending">
                            <img src="{{asset('assets/app/images/icons/CircleNotch.svg')}}" alt="pending">
                            <p>Diproses</p>
                        </div>
                        @endif
                        @if (optional($report->statusLaporan->last())->status == 'completed')
                        <div class="badge-success">
                            <img src="{{asset('assets/app/images/icons/Checks.svg')}}" alt="pending">
                            <p>Selesai</p>
                        </div>
                        @endif
                        @if (optional($report->statusLaporan->last())->status == 'rejected')
                        <div class="badge-danger">
                            <img src="{{asset('assets/app/images/icons/Xmark.svg')}}" alt="rejected">
                            <p>Ditolak</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian buat liat progres laporannya udah sampe mana aja --}}
        <div class="card card-report-information mt-4">
            <div class="card-body">
                <div class="card-title mb-4 fw-bold">Riwayat Perkembangan</div>

                <ul class="timeline">
                    {{-- Di-looping satu-satu riwayat progresnya dari yang terlama ke terbaru --}}
                    @foreach ($report->statusLaporan as $status)
                        <li class="timeline-item">
                            <div class="timeline-item-content">
                                {{-- Kalo ada fotonya, kita tampilin --}}
                                @if($status->image)
                                    <img src=" {{asset('storage/' . $status->image)}}" alt="status" class="img-fluid">
                                @endif
                                <span class="timeline-date">
                                    {{\Carbon\Carbon::parse($status->created_at)->format('d M Y H:i')}}
                                </span>
                                <span class="timeline-event">
                                    {{$status->description}}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
@endsection