@extends('layouts.admin')

{{-- Judul halaman buat daftar semua laporan --}}
@section('title', 'Data Laporan')

@section('content')

    {{-- Tombol buat nambah laporan baru via admin (opsional sebenernya) --}}
    <a href="{{route('admin.laporan.create')}}" class="btn btn-primary mb-3">Tambah Data</a>

    {{-- Tabel buat nampilin daftar laporan yang masuk --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data Laporan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Laporan</th>
                            <th>Pelapor</th>
                            <th>Kategori Laporan</th>
                            <th>Judul Laporan</th>
                            <th>Bukti Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Di-looping laporannya satu-satu --}}
                        @foreach($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report->code}}</td>
                            {{-- Kita pake relasi ke pegawai (yang sebelumnya resident) --}}
                            <td>{{ optional(optional($report->pegawai)->user)->name ?? 'Tidak ada pelapor' }}</td>
                            {{-- Relasi ke kategori laporan --}}
                            <td>{{ $report->kategoriLaporan->name}}</td>
                            <td>{{ $report->title}}</td>
                            <td>
                                {{-- Tampilin foto buktinya (Kalau Vicon cukup ikon aja) --}}
                                @if($report->kategoriLaporan->name === 'Vicon')
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fa-solid fa-video me-1"></i> Vicon
                                    </span>
                                @else
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="image" width="100">
                                @endif
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <a href="{{route('admin.laporan.edit', $report->id)}}" 
                                class="btn btn-warning btn-sm">Edit</a>  
                                
                                {{-- Tombol detail --}}
                                <a href="{{route('admin.laporan.show', $report->id)}}" class="btn btn-info btn-sm">Show</a>
                                
                                {{-- Form buat hapus laporan --}}
                                <form action ="{{route('admin.laporan.destroy', $report->id)}}" method="POST" class="d-inline">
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
