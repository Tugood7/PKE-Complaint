 {{-- Tombol melayang buat ambil laporan (kamera) --}}
 <div class="floating-button-container d-flex" onclick="window.location.href = '{{route('report.take')}}'">
        <button class="floating-button">
            <i class="fa-solid fa-camera"></i>
        </button>
    </div>

    {{-- Navigasi bawah buat tampilan mobile --}}
    <nav class="nav-mobile d-flex">
        {{-- Menu Beranda --}}
        <a href="{{route('home')}}" class="{{request()->is('/') ? 'active' : ''}}">
            <i class="fas fa-house"></i>
            Beranda
        </a>
        {{-- Menu Laporan Saya --}}
        <a href="{{route('report.my-report', ['status' => 'delivered'])}}" class="{{request()->routeIs('report.my-report') ? 'active' : ''}}">
            <i class="fas fa-solid fa-clipboard-list"></i>
            Laporanmu
        </a>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        {{-- Menu Notifikasi (kalau ada) --}}
        <a href="" class="">
            <i class="fas fa-bell"></i>
            Notifikasi
        </a>
        @auth
        {{-- Menu Profil kalau sudah masuk --}}
        <a href="{{route('profile')}}" class="{{request()->routeIs('profile') ? 'active' : ''}}">
            <i class="fas fa-user"></i>
            Profil
        </a>
        @else
        {{-- Tombol Daftar kalau belum masuk --}}
        <a href="{{route('register')}}" class="{{request()->routeIs('register') ? 'active' : ''}}">
            <i class="fas fa-right-to-bracket"></i>
            Daftar
        </a>
        @endauth
    </nav>