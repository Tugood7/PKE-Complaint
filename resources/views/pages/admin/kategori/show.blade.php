@extends('layouts.admin')

{{-- Judul halaman detail kategori --}}
@section('title', 'Detail Kategori Laporan')

@section('content')
    {{-- TomBOL balik ke daftar --}}
    <a href="{{route('admin.kategori.index')}}" class="btn btn-danger mb-3">Kembali</a>


    {{-- Kartu buat nampilin detail kategori --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Kategori Laporan</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <td>Nama</td>
                    <td>{{$category->name}}</td>
                </tr>
                <tr>
                    <td>Icon</td>
                    <td>
                        {{-- Tampilin icon kategorinya --}}
                        <img src="{{asset('storage/' . $category->image)}}" alt="image" width="300">
                    </td>
                </tr>
            </table>
        </div>
    </div>

@endsection
