{{-- Sidebar Samping buat Menu Admin --}}
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    {{-- Logo dan Nama Brand di Sidebar --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assets/admin/img/pke_logo.png') }}" alt="" style="width: 60px; height:60px; border-radius: 50%;">
        </div>  
        <div class="sidebar-brand-text mx-3">Admin <sup>pke</sup></div>
    </a>

    <!-- Divider (Garis Pemisah) -->
    <hr class="sidebar-divider my-0">

    {{-- Menu Dashboard --}}
    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- Menu Manajemen Teknisi PKE (Admin) --}}
    <li class="nav-item {{ request()->routeIs('admin.pegawai.technician') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.pegawai.technician') }}">
            <i class="fas fa-fw fa-user-gear"></i>
            <span>Teknisi PKE</span>
        </a>
    </li>

    {{-- Menu Manajemen Pegawai UIR (Resident) --}}
    <li class="nav-item {{ request()->routeIs('admin.pegawai.resident') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.pegawai.resident') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Pegawai UIR</span>
        </a>
    </li>

    {{-- Menu Manajemen Kategori Laporan --}}
    <li class="nav-item {{ request()->is('admin/kategori*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.kategori.index') }}">
            <i class="fas fa-fw fa-table"></i>
            <span>Data Kategori</span>
        </a>
    </li>

    {{-- Menu Manajemen Daftar Laporan --}}
    <li class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.laporan.index') }}">
            <i class="fas fa-fw fa-table"></i>
            <span>Data Laporan</span>
        </a>
    </li>

</ul>
{{-- Batas Akhir Sidebar --}}
