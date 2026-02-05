{{-- Sidebar Samping buat Menu Admin --}}
<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion shadow-lg" id="accordionSidebar" style="background: linear-gradient(180deg, #16752B 0%, #0d4a1b 100%);">

    {{-- Logo dan Nama Brand di Sidebar --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center my-3" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assets/admin/img/pke_logo.png') }}" alt="PKE Logo" style="width: 55px; height:55px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.2); shadow: 0 4px 8px rgba(0,0,0,0.2);">
        </div>  
        <div class="sidebar-brand-text mx-2" style="font-weight: 800; letter-spacing: 1px; text-transform: uppercase; font-size: 0.9rem;">
            Admin <span style="color: #fbcd0b;">PKE</span>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0" style="opacity: 0.15;">

    {{-- Menu Dashboard --}}
    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <a class="nav-link py-3" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-chart-line"></i>
            <span style="font-size: 0.85rem; font-weight: 600;">Dashboard Utama</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" style="opacity: 0.15;">

    <!-- Heading: Kelola Data -->
    <div class="sidebar-heading" style="color: rgba(255,255,255,0.4); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">
        Menu Utama
    </div>

    {{-- Menu Manajemen Teknisi PKE (Admin) --}}
    <li class="nav-item {{ request()->routeIs('admin.pegawai.technician') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.pegawai.technician') }}">
            <i class="fas fa-fw fa-user-shield"></i>
            <span style="font-size: 0.85rem;">Data Teknisi PKE</span>
        </a>
    </li>

    {{-- Menu Manajemen Pegawai UIR (Resident) --}}
    <li class="nav-item {{ request()->routeIs('admin.pegawai.resident') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.pegawai.resident') }}">
            <i class="fas fa-fw fa-user-tag"></i>
            <span style="font-size: 0.85rem;">Data Pegawai UIR</span>
        </a>
    </li>

    {{-- Menu Manajemen Kategori Laporan --}}
    <li class="nav-item {{ request()->is('admin/kategori*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.kategori.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span style="font-size: 0.85rem;">Kategori Masalah</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" style="opacity: 0.15; margin-top: 15px;">

    <!-- Heading: Monitoring -->
    <div class="sidebar-heading" style="color: rgba(255,255,255,0.4); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">
        Monitoring & Tugas
    </div>

    {{-- Menu Manajemen Daftar Laporan --}}
    <li class="nav-item {{ request()->is('admin/laporan*') && !request()->is('admin/laporan-monitor') ? 'active' : '' }}">
        <a class="nav-link py-3" href="{{ route('admin.laporan.index') }}">
            <i class="fas fa-fw fa-clipboard-list"></i>
            <span style="font-size: 0.85rem; font-weight: 600;">Daftar Laporan</span>
        </a>
    </li>

    {{-- [FITUR BARU] Menu Berita Acara Terpisah --}}
    <li class="nav-item {{ request()->is('admin/berita-acara*') ? 'active' : '' }}">
        <a class="nav-link py-3" href="{{ route('admin.berita-acara.index') }}">
            <i class="fas fa-fw fa-file-contract text-info"></i>
            <span style="font-size: 0.85rem; font-weight: 600;">Berita Acara</span>
        </a>
    </li>

    @php
        $isRoot = Auth::user()->email === 'admin@pke.com';
        $isLeader = optional(Auth::user()->pegawai)->is_leader;
    @endphp

    @if($isRoot || $isLeader)
    {{-- [FITUR BARU] Monitor Progres buat Kasubag --}}
    <li class="nav-item {{ request()->is('admin/laporan-monitor') ? 'active' : '' }}">
        <a class="nav-link py-3" href="{{ route('admin.laporan.monitor') }}">
            <i class="fas fa-fw fa-eye text-warning"></i>
            <span style="font-size: 0.85rem; font-weight: 700;">Monitor Progres</span>
        </a>
    </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider" style="opacity: 0.15; margin-top: 15px;">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" style="background-color: rgba(255,255,255,0.1);"></button>
    </div>

</ul>
{{-- Batas Akhir Sidebar --}}
{{-- Batas Akhir Sidebar --}}
