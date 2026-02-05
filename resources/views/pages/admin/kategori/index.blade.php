@extends('layouts.admin')

{{-- Judul halaman buat manajemen kategori laporan --}}
@section('title', 'Data Kategori Laporan')

@section('content')
<div class="container-fluid">
    {{-- Tombol buat nambah kategori baru --}}
    <a href="{{route('admin.kategori.create')}}" class="btn btn-primary mb-3">Tambah Data</a>

    {{-- Kartu buat nampilin daftar kategori laporan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data Kategori Laporan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Icon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Di-looping data kategorinya satu-satu --}}
                        @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                {{-- Tampilin icon/gambar kategori --}}
                                <img src="{{ asset('storage/' . $category->image) }}" alt="image" width="100">
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <a href="{{route('admin.kategori.edit', $category->id)}}" 
                                class="btn btn-warning btn-sm">Edit</a>  
                                
                                {{-- Tombol liat detail --}}
                                <a href="{{route('admin.kategori.show', $category->id)}}" class="btn btn-info btn-sm">Show</a>
                                
                                {{-- Form buat hapus kategori --}}
                                <form id="delete-form-{{ $category->id }}" action ="{{route('admin.kategori.destroy', $category->id)}}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('{{ $category->id }}')" class="btn btn-danger btn-sm">Delete</button>
                                </form>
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
            text: "Kategori dan data terkait akan dihapus permanen!",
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
