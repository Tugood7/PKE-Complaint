@extends('layouts.admin')

{{-- Judul halaman buat nambah progress/status laporan baru --}}
@section('title', 'Tambah Data Progress Laporan')

@section('content')
{{-- Balik ke halaman detail laporan --}}
<a href="{{route('admin.laporan.show', $report->id)}}" class="btn btn-danger mb-3">Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        {{-- Nampilin nama pelapor dan judul laporan biar gak salah input --}}
        <h6 class="m-0 font-weight-bold text-primary">Tambah Data Progress Laporan :  {{$report->pegawai->user->name}} - {{ $report->title}} ( {{ \Carbon\Carbon::parse($report->created_at)->translatedFormat('d F Y') }} )</h6>
    </div>
    <div class="card-body">
        {{-- Form buat simpan status/progress baru --}}
        <form action="{{route('admin.laporan-status.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- Hidden ID laporan biar nyambung --}}
            <input type="hidden" name="report_id" value="{{ $report->id }}">

            {{-- [LOGIC BARU] Kalau Vicon, gak usah upload gambar pengerjaan Pak/Bu --}}
            @if($report->kategoriLaporan->name !== 'Vicon')
                <div class="form-group">
                    <label for="image">Bukti Pengerjaan (Foto)</label>
                    <input type="file" class="form-control @error ('image') is-invalid @enderror" id="image" name="image">
                    @error('image')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            @endif
            
            <div class="form-group">
                <label for="status">Status Laporan</label>
                {{-- Pilihan status yang tersedia --}}
                <select name="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="delivered" @if (old('status') == 'delivered') selected @endif>
                        Delivered (Diterima)
                    </option>
                    <option value="progress" @if (old('status') == 'progress') selected @endif>
                        Progress (Sedang Diproses)
                    </option>
                    <option value="request_buy" @if (old('status') == 'request_buy') selected @endif>
                        Request Buy (Permintaan Beli Alat Baru)
                    </option>
                    <option value="completed" @if (old('status') == 'completed') selected @endif>
                        Completed (Selesai)
                    </option>
                    <option value="rejected" @if (old('status') == 'rejected') selected @endif>
                        Rejected (Ditolak)
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- [BARU] Input Link Zoom khusus kalau kategorinya Vicon --}}
            @if ($report->kategoriLaporan->name === 'Vicon')
                <div class="form-group">
                    <label for="vicon_link">Link Video Conference (Zoom/GMeet/dll)</label>
                    <input type="text" class="form-control @error('vicon_link') is-invalid @enderror" 
                        id="vicon_link" name="vicon_link" placeholder="Tempel link rapat di sini Pak/Bu" 
                        value="{{ old('vicon_link', $report->vicon_link) }}">
                    <small class="form-text text-muted">Link ini akan muncul di dashboard pegawai.</small>
                    @error('vicon_link')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            @endif

            <div class="form-group">
                <label for="description">Keterangan / Deskripsi Progress</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection
