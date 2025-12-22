@extends('layouts.admin')

{{-- Judul halaman buat nambah pegawai --}}
@section('title', 'Tambah Data Pegawai')

@section('content')
                    {{-- Tombol balik ke daftar --}}
                    <a href="{{route('admin.pegawai.index')}}" class="btn btn-danger mb-3">Kembali</a>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data</h6>
                        </div>
                        <div class="card-body">
                            {{-- Form buat input data pegawai baru, pake enctype karena ada upload foto --}}
                            <form action="{{route('admin.pegawai.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nama
                                        <i 
                                            class="fas fa-question-circle" 
                                            data-toggle="tooltip" 
                                            data-placement="right" 
                                            title="Contoh format: Andi (Staf FEKON)"
                                            style="cursor: pointer; color: #007bff;"
                                        ></i>
                                    </label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{old('name')}}" 
                                    placeholder="Sertakan Divisi Pegawai">

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{old('email')}}">

                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">

                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="role">Peran (Role)</label>
                                    <select class="form-control @error('role') is-invalid @enderror" id="role" name="role">
                                        <option value="resident" {{ old('role') == 'resident' ? 'selected' : '' }}>Pegawai UIR (Resident)</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Teknisi PKE (Admin)</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="unit">Unit / Divisi</label>
                                    <select class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit">
                                        <option value="" selected disabled>Pilih Unit/Divisi</option>
                                        <option value="PKE (Pusat Komputer & Elektronik)" {{ old('unit') == 'PKE (Pusat Komputer & Elektronik)' ? 'selected' : '' }}>PKE (Pusat Komputer & Elektronik)</option>
                                        <option value="TU Fakultas Teknik" {{ old('unit') == 'TU Fakultas Teknik' ? 'selected' : '' }}>TU Fakultas Teknik</option>
                                        <option value="TU Fakultas Hukum" {{ old('unit') == 'TU Fakultas Hukum' ? 'selected' : '' }}>TU Fakultas Hukum</option>
                                        <option value="TU Fakultas Ekonomi" {{ old('unit') == 'TU Fakultas Ekonomi' ? 'selected' : '' }}>TU Fakultas Ekonomi</option>
                                        <option value="Rektorat" {{ old('unit') == 'Rektorat' ? 'selected' : '' }}>Rektorat</option>
                                        <option value="Perpustakaan" {{ old('unit') == 'Perpustakaan' ? 'selected' : '' }}>Perpustakaan</option>
                                        <option value="Lainnya" {{ old('unit') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="avatar">Foto Profile</label>
                                    <input type="file" class="form-control @error ('avatar') is-invalid @enderror" id="avatar" name="avatar">
                                    
                                    @error('avatar')
                                        <div class="invalid-feedback">
                                            {{$message}}
                                        </div>
                                    @enderror
                                </div>

                                <hr>
                                <h6 class="font-weight-bold text-dark">Informasi Tambahan (Khusus Tim PKE)</h6>
                                
                                <div class="form-group mt-3">
                                    <label for="position">Jabatan / Posisi</label>
                                    <input type="text" class="form-control @error('position') is-invalid @enderror" id="position" name="position" 
                                    value="{{old('position')}}" placeholder="Contoh: Kasubag PKE, Teknisi Jaringan, dll">
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="bio">Profil Singkat / Bio</label>
                                    <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3" 
                                    placeholder="Ceritakan sedikit tentang keahlian atau peran beliau...">{{old('bio')}}</textarea>
                                    @error('bio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="is_pke" value="0">
                                        <input type="checkbox" class="custom-control-input" id="is_pke" name="is_pke" value="1" 
                                        {{ old('is_pke') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_pke">Tampilkan di halaman "Tentang Tim PKE" (User View)</label>
                                    </div>
                                </div>

                                @if(Auth::user()->email === 'admin@pke.com')
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="is_leader" value="0">
                                        <input type="checkbox" class="custom-control-input" id="is_leader" name="is_leader" value="1" 
                                        {{ old('is_leader') ? 'checked' : '' }}>
                                        <label class="custom-control-label text-danger font-weight-bold" for="is_leader">Jadikan Kasubag / Leader (Bisa Bagi Tugas)</label>
                                    </div>
                                </div>
                                @endif

                                <button type="submit" class="btn btn-primary mt-3">Submit Data</button>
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