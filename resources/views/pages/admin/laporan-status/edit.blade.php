@extends('layouts.admin')

{{-- Judul halaman buat edit progress laporan --}}
@section('title', 'Edit Data Progress Laporan')

@section('content')
{{-- Balik ke detail laporan --}}
<a href="{{route('admin.laporan.show', $status->laporan->id)}}" class="btn btn-danger mb-3">Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Data Progress Laporan : {{ \Carbon\Carbon::parse($status->laporan->created_at)->translatedFormat('d F Y') }}</h6>
    </div>
    <div class="card-body">
        {{-- Form edit progress, pake PUT method --}}
        <form action="{{route('admin.laporan-status.update', $status->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            {{-- Hidden ID laporan --}}
            <input type="hidden" name="report_id" value="{{ $status->laporan->id }}">

            {{-- [LOGIC BARU] Gak usah ganti-ganti gambar kalau Vicon Pak/Bu --}}
            @if($status->laporan->kategoriLaporan->name !== 'Vicon')
                <div class="form-group">
                    <label for="image">Ganti Bukti Pengerjaan (Kosongkan jika tidak ingin ganti)</label>
                    <input type="file" class="form-control @error ('image') is-invalid @enderror" id="image" name="image">
                    @error('image')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            @endif
            
            <div class="form-group">
                <label for="status">Status Laporan</label>
                <select name="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="delivered" @if (old('status',$status->status) == 'delivered') selected @endif>
                        Delivered (Diterima)
                    </option>
                    <option value="progress" @if (old('status',$status->status) == 'progress') selected @endif>
                        Progress (Sedang Diproses)
                    </option>
                    <option value="request_buy" @if (old('status',$status->status) == 'request_buy') selected @endif>
                        Request Buy (Permintaan Beli Alat Baru)
                    </option>
                    <option value="completed" @if (old('status',$status->status) == 'completed') selected @endif>
                        Completed (Selesai)
                    </option>
                    <option value="rejected" @if (old('status',$status->status) == 'rejected') selected @endif>
                        Rejected (Ditolak)
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Keterangan / Deskripsi Progress</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5">{{ old('description', $status->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection