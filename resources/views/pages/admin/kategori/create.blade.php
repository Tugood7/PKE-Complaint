@extends('layouts.admin')

{{-- Judul halaman buat nambah kategori laporan --}}
@section('title', 'Tambah Data Kategori Laporan')

@section('content')
                    {{-- Tombol balik ke daftar --}}
                    <a href="{{route('admin.kategori.index')}}" class="btn btn-danger mb-3">Kembali</a>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data</h6>
                        </div>
                        <div class="card-body">
                            {{-- Form buat input kategori laporan baru --}}
                            <form action="{{route('admin.kategori.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nama</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{old('name')}}">

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="image">Icon Category</label>
                                    {{-- Input file buat icon kategorinya --}}
                                    <input type="file" class="form-control @error ('image') is-invalid @enderror" id="image" name="image">
                                    
                                    @error('image')
                                        <div class="invalid-feedback">
                                            {{$message}}
                                        </div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>

{{-- Script buat nyalain fitur petunjuk (tooltip) --}}
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

@endsection