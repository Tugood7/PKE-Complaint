@extends('layouts.admin')

{{-- Judul halaman detail laporan --}}
@section('title', 'Detail Laporan')

@section('content')
    {{-- Tombol balik ke daftar laporan --}}
    <a href="{{ route('admin.laporan.index') }}" class="btn btn-danger mb-3">Kembali</a>

    {{-- Bagian detail informasi laporan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Laporan</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                {{-- Baris Kode Laporan --}}
                <tr>
                    <td>Kode Laporan</td>
                    <td>{{ $report->code }}</td>
                </tr>
                {{-- Informasi Akun Pelapor --}}
                <tr>
                    <td>Email</td>
                    <td>{{ $report->pegawai->user->email }}</td>
                </tr>
                <tr>
                    <td>Pelapor</td>
                    <td>{{ $report->pegawai->user->name }}</td>
                </tr>
                {{-- Jenis Masalahnya apa --}}
                <tr>
                    <td>Kategori Laporan</td>
                    <td>{{ $report->kategoriLaporan->name }}</td>
                </tr>
                {{-- Isian Laporan --}}
                <tr>
                    <td>Judul</td>
                    <td>{{ $report->title }}</td>
                </tr>
                <tr>
                    <td>Deskripsi Laporan</td>
                    <td>{{ $report->description }}</td>
                </tr>
                {{-- [BARU] Biar tau siapa yang ngerjain --}}
                <tr>
                    <td>Petugas yang Menangani</td>
                    <td>
                        @if($report->teknisi)
                            <span class="badge badge-primary px-3 py-2">
                                <i class="fa-solid fa-user-check me-1"></i> {{ $report->teknisi->user->name }}
                            </span>
                        @else
                            <span class="badge badge-secondary px-3 py-2">
                                <i class="fa-solid fa-user-slash me-1"></i> Belum ditugaskan
                            </span>
                        @endif
                    </td>
                </tr>
                {{-- [BARU] Waktu Kejadian: Biar teknisi tau kapan tepatnya masalah ini ada --}}
                <tr>
                    <td>Waktu Kejadian</td>
                    <td>{{ \Carbon\Carbon::parse($report->incident_date)->translatedFormat('d F Y - H:i') }} WIB</td>
                </tr>
                {{-- Foto Bukti (Logic Vicon: Gak butuh foto laporan) --}}
                <tr>
                    <td>Bukti Laporan</td>
                    <td>
                        @if($report->kategoriLaporan->name === 'Vicon')
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" style="width: 150px; height: 100px; border: 2px dashed #16752B;">
                                <i class="fa-solid fa-video text-success fa-2x"></i>
                            </div>
                            <small class="text-muted">Layanan Vicon (Tanpa Foto Bukti)</small>
                        @else
                            <img src="{{ asset('storage/' . $report->image) }}" alt="image" width="300" class="img-thumbnail">
                        @endif
                    </td>
                </tr>
                {{-- Lokasi Kejadian (Cuma teks alamat aja, peta sudah dihapus biar enteng) --}}
                <tr>
                    <td>Lokasi Lengkap</td>
                    <td>{{ $report->address }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Bagian buat liat progress laporan (status demi status) --}}
    <div class="card shadow mb-5">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Progress Laporan</h6>
        </div>
        <div class="card-body">
            {{-- Tombol nambah status/progress baru buat laporan ini --}}
            <a href="{{route('admin.laporan-status.create', $report->id)}}" class="btn btn-primary mb-3">
                <i class="fa fa-plus"></i> Tambah Progress
            </a>

            {{-- [FITUR BARU] Tombol Berita Acara --}}
            @if($report->statusLaporan->where('status', 'completed')->count() > 0)
                @if(!$report->beritaAcara)
                    <a href="{{ route('admin.berita-acara.create', $report->id) }}" class="btn btn-success mb-3 ms-2">
                        <i class="fa fa-file-signature"></i> Buat Berita Acara
                    </a>
                @else
                    <a href="{{ route('admin.berita-acara.print', $report->beritaAcara->id) }}" target="_blank" class="btn btn-info mb-3 ms-2 text-white">
                        <i class="fa fa-print"></i> Cetak / Print BA
                    </a>
                @endif
            @endif
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Looping semua status laporan lewat relasi statusLaporan --}}
                        @foreach($report->statusLaporan as $status)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{-- Kalau ada foto bukti progress/pengerjaan, tampilin --}}
                                    @if ($status->image)
                                    <img src="{{ asset('storage/' . $status->image) }}" alt="image" width="100">
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>
                                    @switch($status->status)
                                        @case('delivered')
                                            <span class="badge badge-info">Diterima</span>
                                            @break
                                        @case('progress')
                                            <span class="badge badge-primary">Sedang Diproses</span>
                                            @break
                                        @case('request_buy')
                                            <span class="badge badge-warning">Permintaan Beli Alat</span>
                                            @break
                                        @case('completed')
                                            <span class="badge badge-success">Selesai</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge badge-danger">Ditolak</span>
                                            @break
                                        @default
                                            <span class="badge badge-secondary">{{ $status->status }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $status->description }}</td>
                                <td>
                                    {{-- Tombol edit status --}}
                                    <a href="{{ route('admin.laporan-status.edit', $status->id) }}" class="btn btn-warning btn-sm">Edit</a>  
                                    {{-- Form buat hapus status laporannya --}}
                                    <form action="{{ route('admin.laporan-status.destroy', $status->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
{{-- Peta dihapus karena kita cuma butuh info waktu kejadian sekarang ya Pak! --}}
@endsection
