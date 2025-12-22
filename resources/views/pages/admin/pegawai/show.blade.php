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
                    <td class="font-weight-bold" style="width: 30%;">Nama</td>
                    <td>{{$resident->user->name}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Email</td>
                    <td>{{$resident->user->email}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Unit / Divisi</td>
                    <td>{{$resident->unit ?? '-'}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Jabatan</td>
                    <td>{{$resident->position ?? '-'}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Bio / Profil Singkat</td>
                    <td>{{$resident->bio ?? '-'}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Foto Profile</td>
                    <td>
                        {{-- Tampilin foto profil agak gedean dikit --}}
                        @if($resident->avatar)
                            <img src="{{asset('storage/' . $resident->avatar)}}" alt="avatar" class="img-thumbnail" width="300">
                        @else
                            <img src="{{asset('assets/admin/img/undraw_profile.svg')}}" alt="avatar" class="img-thumbnail" width="200">
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

@endsection
