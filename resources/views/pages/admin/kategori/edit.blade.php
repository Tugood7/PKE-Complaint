@extends('layouts.admin')

{{-- Judul halaman buat edit kategori --}}
@section('title', 'Edit Data Kategori')

@section('content')
{{-- Tombol balik ke daftar --}}
<a href="{{route('admin.kategori.index')}}" class="btn btn-danger mb-3">Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Data Kategori</h6>
    </div>
    <div class="card-body">
        {{-- Form buat update data kategori --}}
        <form id="edit-kategori-form" action="{{route('admin.kategori.update', $category->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                value="{{old('name', $category->name)}}">

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
                {{-- Tampilin icon yang sekarang lagi dipake --}}
                <img src="{{asset('storage/'.$category->image)}}" alt="image" width="200" class="mb-2 d-block">
                <label for="image">Ganti Icon (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" class="form-control @error ('image') is-invalid @enderror" id="image" name="image">
                
                @error('image')
                    <div class="invalid-feedback">
                        {{$message}}
                    </div>
                @enderror
            </div>
            <button type="button" onclick="confirmSave()" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    function confirmSave() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Pastikan data kategori sudah sesuai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4e73df',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fa fa-save"></i> Ya, Simpan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                $('#edit-kategori-form').submit();
            }
        })
    }
</script>
@endsection