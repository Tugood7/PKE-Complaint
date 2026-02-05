@extends('layouts.admin')

{{-- Judul halaman buat edit laporan --}}
@section('title', 'Edit Data Laporan')

@section('content')
{{-- Tombol balik ke daftar --}}
<a href="{{route('admin.laporan.index')}}" class="btn btn-danger mb-3">Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Data Laporan</h6>
    </div>
    <div class="card-body">
        {{-- Form edit laporan, pake PUT method --}}
        <form id="edit-laporan-form" action="{{route('admin.laporan.update', $report->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="code">Kode</label>
                {{-- Kode gak bisa diganti-ganti --}}
                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" 
                name="code" value="{{old('code', $report->code)}}" disabled>

                @error('code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
            <label for="resident">Pelapor / Pegawai</label>
            {{-- Edit siapa pelapornya --}}
            <select name="resident_id" class="form-control @error('resident_id') is-invalid @enderror">
                @foreach ($residents as $resident)
                    <option value="{{$resident->id}}" @if (old('resident_id', $report->resident_id) == $resident->id) selected @endif>
                    {{$resident->user->email}} - {{$resident->user->name}}
                </option>
                @endforeach
            </select>
            @error('resident_id')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
            @enderror
            </div>

            <div class="form-group">
                <label for="category">Kategori Laporan</label>
                {{-- Edit kategorinya --}}
                <select name="report_category_id" class="form-control @error('report_category_id') is-invalid @enderror">
                    @foreach ($categories as $category)
                        <option value="{{$category->id}}" @if (old('report_category_id', $report->report_category_id) == $category->id) selected @endif>
                        {{$category->name}}
                    </option>
                    @endforeach
                </select>
                @error('report_category_id')
                    <div class="invalid-feedback">
                        {{$message}}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title">Judul Laporan</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" 
                name="title" value="{{old('title', $report->title)}}">

                @error('title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Laporan</label>
                <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" 
                name="description" rows="5">{{old('description', $report->description)}}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            
            <div class="form-group">
                {{-- Tampilin bukti foto yang lama --}}
                <img src="{{asset('storage/'.$report->image)}}" alt="image" width="200" class="mb-2 d-block">
                <label for="image">Ganti Bukti Laporan (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" class="form-control @error ('image') is-invalid @enderror" id="image" name="image">
                
                @error('image')
                    <div class="invalid-feedback">
                        {{$message}}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="latitude">Latitude</label>
                <input type="text" class="form-control @error('latitude') is-invalid @enderror" id="latitude" 
                name="latitude" value="{{old('latitude', $report->latitude)}}">

                @error('latitude')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude">Longitude</label>
                <input type="text" class="form-control @error('longitude') is-invalid @enderror" id="longitude" 
                name="longitude" value="{{old('longitude', $report->longitude)}}">

                @error('longitude')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Alamat Laporan</label>
                <textarea type="text" class="form-control @error('address') is-invalid @enderror" id="address" 
                name="address" rows="5">{{old('address', $report->address)}}</textarea>

                @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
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
            text: "Pastikan data laporan sudah benar.",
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
                $('#edit-laporan-form').submit();
            }
        })
    }
</script>
@endsection