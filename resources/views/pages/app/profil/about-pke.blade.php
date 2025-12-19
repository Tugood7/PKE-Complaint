@extends ('layouts.app')

{{-- Judul halaman tim PKE --}}
@section('title', 'Tentang Tim PKE')

@section('content')
    {{-- Header navigasi balik --}}
    <div class="header-nav mb-4">
        <a href="{{ route('profile') }}">
            <img src="{{ asset('assets/app/images/icons/ArrowLeft.svg') }}" alt="arrow-left">
        </a>
        <h1>Tim PKE UIR</h1>
    </div>

    {{-- Deskripsi singkat tentang Divisi PKE --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 mt-5" style="background: linear-gradient(135deg, #16752B 0%, #045d17 100%);">
        <div class="card-body text-white p-4">
            <h5 class="fw-bold mb-3">Tentang Divisi PKE</h5>
            <p class="small opacity-75 mb-0" style="line-height: 1.6;">
                Pusat Komputer & Elektronik (PKE) Universitas Islam Riau adalah unit yang berfokus pada penyediaan layanan infrastruktur IT, pemeliharaan perangkat elektronik, serta dukungan teknis untuk seluruh civitas akademika UIR. Kami siap membantu kelancaran kegiatan Anda! 🛡️🏛️
            </p>
        </div>
    </div>

    {{-- Daftar Jajaran Tim PKE --}}
    <div class="team-list">
        <h6 class="fw-bold text-dark mb-3">Jajaran Personil</h6>

        @forelse ($teams as $member)
            {{-- Kalau jabatannya Kasubag, kita kasih styling spesial (Pimpinan) --}}
            @php 
                $isLeader = str_contains(strtolower($member->position), 'kasubag');
            @endphp

            <div class="card border-0 shadow-sm rounded-4 mb-3 {{ $isLeader ? 'border-start border-4 border-success' : '' }}">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    {{-- Foto Personil --}}
                    <div class="position-relative">
                        <img src="{{ $member->avatar ? asset('storage/' . $member->avatar) : asset('assets/app/images/default-avatar.png') }}" 
                             alt="avatar" 
                             class="rounded-circle shadow-sm" 
                             style="width: 65px; height: 65px; object-fit: cover;">
                        @if($isLeader)
                            <div class="position-absolute bottom-0 end-0 bg-success text-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-white" style="width: 22px; height: 22px;">
                                <i class="fa-solid fa-crown" style="font-size: 10px;"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Data Diri & Jabatan --}}
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1 {{ $isLeader ? 'text-success' : 'text-dark' }}">
                            {{ $member->user->name }}
                        </h6>
                        <p class="text-secondary small mb-1 fw-bold">{{ $member->position ?? 'Staff PKE' }}</p>
                        @if($member->bio)
                            <p class="text-muted mb-0 mt-1" style="font-size: 11px; font-style: italic;">
                                "{{ $member->bio }}"
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fa-solid fa-users-slash text-muted fa-3x mb-3"></i>
                <p class="text-muted">Data tim belum diatur oleh Admin.</p>
            </div>
        @endforelse
    </div>
@endsection
