@extends ('layouts.app')

{{-- Judul halaman profil --}}
@section('title', 'Profil')

@section('content')
        {{-- Nampilin notif sukses kalau habis update data --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex flex-column justify-content-center align-items-center gap-2">
            {{-- Nampilin foto profil singkat (avatar) si pengguna --}}
            <img src="{{ Auth::user()->pegawai ? asset('storage/' . Auth::user()->pegawai->avatar) : asset('assets/app/images/default-avatar.png') }}" alt="avatar" class="avatar">
            {{-- Nama lengkap si pengguna --}}
            <h5>{{Auth::user()->name}}</h5>
        </div>

        {{-- Ringkasan statistik laporan si pengguna --}}
        <div class="row mt-4">
            <div class="col-6">
                <div class="card profile-stats">
                    <div class="card-body">
                        {{-- Jumlah laporan yang statusnya masih aktif --}}
                        <h5 class="card-title">{{ $activeReports }}</h5>
                        <p class="card-text">Laporan Aktif</p>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card profile-stats">
                    <div class="card-body">
                        {{-- Jumlah laporan yang udah diberesin --}}
                        <h5 class="card-title">{{ $completedReports }}</h5>
                        <p class="card-text">Laporan Selesai</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- [BARU] Banner VIP "Tentang Tim PKE" biar gak tenggelam --}}
        <div class="mt-4">
            <a href="{{ route('profile.about') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #16752B 0%, #115c22 100%);">
                    <div class="card-body d-flex align-items-center justify-content-between py-3 px-4">
                        <div class="d-flex align-items-center gap-3">
                            {{-- Logo tim: Pake logo resmi PKE yang super paten --}}
                            <div class="overflow-hidden border border-white border-2 shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #fff;">
                                <img src="{{ asset('assets/admin/img/pke_logo.png') }}" alt="PKE Logo" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0">Tentang Tim PKE</h6>
                                <p class="text-white-50 small mb-0" style="font-size: 11px;">Kenal lebih dekat jajaran teknisi kami</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-white opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        {{-- Daftar menu pengaturan dan bantuan --}}
        <div class="mt-4">
            <div class="list-group list-group-flush">
                <a href="{{ route('profile.edit-account') }}"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-user"></i>
                        <p class="fw-light">Pengaturan Akun</p>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="{{ route('profile.edit-password') }}"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-lock"></i>
                        <p class="fw-light"> Kata sandi</p>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="#"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-question-circle"></i>
                        <p class="fw-light">Bantuan dan dukungan</p>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            {{-- Script buat bantuan (sementara masih kosong) --}}
            @section('scripts')
            @endsection

            {{-- Tombol buat Logout (Keluar dari aplikasi) --}}
            <div class="mt-4">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none;">
                    @csrf
                </form>
                <button class="btn btn-outline-danger w-100 rounded-pill" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Keluar
                </button>
            </div>
        </div>
@endsection