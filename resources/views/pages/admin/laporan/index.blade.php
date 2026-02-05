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
                            <th>Tanggal Laporan</th>
                            <th>Pelapor</th>
                            <th>Kategori Laporan</th>
                            <th>Judul Laporan</th>
                            <th>Petugas (Teknisi)</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Di-looping laporannya satu-satu --}}
                        @foreach($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($report->created_at)->translatedFormat('d F Y') }}</td>
                            {{-- Kita pake relasi ke pegawai (yang sebelumnya resident) --}}
                             <td>
                                {{ optional(optional($report->pegawai)->user)->name ?? 'Tidak ada pelapor' }}
                                @if(optional($report->pegawai)->unit)
                                    <br><small class="text-muted">({{ $report->pegawai->unit }})</small>
                                @endif
                            </td>
                            {{-- Relasi ke kategori laporan --}}
                            <td>{{ $report->kategoriLaporan->name}}</td>
                            <td>{{ $report->title}}</td>
                            <td>
                                @php
                                    $isRoot = Auth::user()->email === 'admin@pke.com';
                                    $isLeader = optional(Auth::user()->pegawai)->is_leader;
                                @endphp

                                @if($isRoot || $isLeader)
                                    <form id="assign-form-{{ $report->id }}" action="{{ route('admin.laporan.assign', $report->id) }}" method="POST">
                                        @csrf
                                        <select name="assigned_to" class="form-control form-control-sm border-primary" onchange="confirmAssign(this, '{{ $report->id }}')">
                                            <option value="" selected disabled>-- Pilih Teknisi --</option>
                                            @foreach($technicians as $tech)
                                                <option value="{{ $tech->id }}" {{ $report->assigned_to == $tech->id ? 'selected' : '' }}>
                                                    {{ $tech->user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    @if($report->teknisi)
                                        <span class="badge badge-primary px-2 py-1">
                                            <i class="fa-solid fa-user-gear me-1"></i> {{ $report->teknisi->user->name }}
                                        </span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">
                                            <i class="fa-solid fa-clock me-1"></i> Menunggu Penugasan
                                        </span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($report->kategoriLaporan->name === 'Vicon')
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fa-solid fa-video me-1"></i> Vicon
                                    </span>
                                @else
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="image" width="70" class="rounded shadow-sm">
                                @endif
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <a href="{{route('admin.laporan.edit', $report->id)}}" 
                                class="btn btn-warning btn-sm">Edit</a>  
                                
                                {{-- Tombol detail --}}
                                <a href="{{route('admin.laporan.show', $report->id)}}" class="btn btn-info btn-sm">Show</a>
                                
                                {{-- Form buat hapus laporan --}}
                                <form id="delete-form-{{ $report->id }}" action ="{{route('admin.laporan.destroy', $report->id)}}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('{{ $report->id }}')" class="btn btn-danger btn-sm">Delete</button>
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
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Laporan dan data terkait akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
    function confirmAssign(selectElement, reportId) {
        const technicianName = selectElement.options[selectElement.selectedIndex].text;
        
        Swal.fire({
            title: 'Tugaskan Teknisi?',
            html: `Apakah Anda yakin ingin menugaskan <b>${technicianName}</b> untuk laporan ini?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4e73df',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Tugaskan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menugaskan...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                document.getElementById('assign-form-' + reportId).submit();
            } else {
                // Reset select ke nilai sebelumnya jika dibatalkan
                location.reload(); 
            }
        })
    }
</script>
@endsection
