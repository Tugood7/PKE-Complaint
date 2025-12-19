@extends('layouts.admin')

{{-- Judul halaman detail pegawai --}}
@section('title', 'Detail Pegawai')

@section('content')
    {{-- Tombol balik ke daftar --}}
    <a href="{{route('admin.pegawai.index')}}" class="btn btn-danger mb-3">Kembali</a>


    {{-- Kartu buat nampilin detail informasi satu pegawai --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pegawai</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <td>Nama</td>
                    <td>{{$resident->user->name}}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{$resident->user->email}}</td>
                </tr>
                <tr>
                    <td>Foto Profile</td>
                    <td>
                        {{-- Tampilin foto profil agak gedean dikit --}}
                        <img src="{{asset('storage/' . $resident->avatar)}}" alt="avatar" width="300">
                    </td>
                </tr>
            </table>
        </div>
    </div>

@endsection
