@extends('layouts.admin')

{{-- Judul halaman buat manajemen data pegawai --}}
@section('title', $title ?? 'Data Pegawai')

@section('content')
<div class="container-fluid">
    {{-- Tombol buat nambah pegawai baru --}}
    {{-- Tombol buat nambah pegawai baru (Hanya Root) --}}
    @if(Auth::user()->email === 'admin@pke.com')
        <a href="{{route('admin.pegawai.create')}}" class="btn btn-primary mb-3">Tambah Data</a>
    @endif

    {{-- Kartu buat nampilin tabel daftar pegawai --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar {{ $title ?? 'Data Pegawai' }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Jabatan & Unit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Di-looping data pegawainya satu-satu --}}
                        @foreach($residents as $resident)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $resident->user->name ?? 'User Terhapus' }}<br>
                                <small class="text-muted">{{ $resident->user->email ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>{{ $resident->position ?? '-' }}</strong><br>
                                <small>{{ $resident->unit ?? '-' }}</small>
                            </td>
                            <td>
                                @if($resident->is_pke)
                                    <span class="badge badge-success">Tim PKE</span>
                                @else
                                    <span class="badge badge-light">Pegawai UIR</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol liat detail --}}
                                <a href="{{route('admin.pegawai.show', $resident->id)}}" class="btn btn-info btn-sm">Show</a>

                                @if(Auth::user()->email === 'admin@pke.com')
                                    {{-- Tombol Edit --}}
                                    <a href="{{route('admin.pegawai.edit', $resident->id)}}" 
                                    class="btn btn-warning btn-sm">Edit</a>  
                                    
                                    {{-- Form buat hapus data pegawai --}}
                                    <form id="delete-form-{{ $resident->id }}" action ="{{route('admin.pegawai.destroy', $resident->id)}}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('{{ $resident->id }}')" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data pegawai ini akan dihapus permanen!",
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
</script>
@endsection
