@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    {{-- Header --}}
    <div class="header-nav shadow-sm mb-4">
        <h1 class="mb-0 w-100 d-flex align-items-center">
            <a href="{{ route('home') }}" class="text-dark me-3">
                <i class="fa-solid fa-arrow-left" style="font-size: 18px;"></i>
            </a>
            <span class="fw-bold" style="font-size: 18px;">Notifikasi</span>
        </h1>
    </div>

    <div class="content-wrapper p-2">
        <div class="d-flex justify-content-between align-items-center mb-3 px-2">
            <span class="text-muted small">Update terbaru status laporanmu</span>
            <div class="d-flex gap-3">
                @if($notifications->where('is_read', false)->count() > 0)
                    <form action="{{ route('notifications.markAllRead') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm text-primary text-decoration-none p-0 small">Tandai Baca</button>
                    </form>
                @endif
                @if($notifications->count() > 0)
                    <form id="delete-all-form" action="{{ route('notifications.deleteAll') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeleteAll()" class="btn btn-link btn-sm text-danger text-decoration-none p-0 small">Hapus Semua</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($notifications->count() > 0)
            <div class="d-flex flex-column gap-3 mb-5 pb-4">
                @foreach ($notifications as $notification)
                    <a href="{{ route('notifications.read', $notification->id) }}" class="text-decoration-none">
                        <div class="card card-notification border-0 shadow-sm rounded-4 position-relative {{ $notification->is_read ? 'bg-light opacity-75' : 'bg-white' }}">
                            @if(!$notification->is_read)
                                <div class="notification-dot"></div>
                            @endif
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 {{ $notification->is_read ? 'bg-secondary text-white-50' : 'bg-success text-white' }}" 
                                         style="width: 45px; height: 45px; background-color: {{ $notification->is_read ? '#6c757d' : '#16752B' }} !important;">
                                        <i class="fa-solid fa-bell"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;">{{ $notification->title }}</h6>
                                        </div>
                                        <p class="text-secondary mb-1 small text-truncate-2" style="font-size: 11px; line-height: 1.4;">
                                            {{ $notification->message }}
                                        </p>
                                        <div class="d-flex align-items-center text-muted" style="font-size: 9px;">
                                            <i class="fa-regular fa-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach

                <div class="pagination-wrapper mt-4">
                    {{ $notifications->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fa-solid fa-bell-slash text-muted fa-4x mb-3 opacity-20"></i>
                <h6 class="text-muted">Belum ada notifikasi nih.</h6>
                <p class="text-muted small">Setiap update laporanmu bakal muncul di sini.</p>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    function confirmDeleteAll() {
        Swal.fire({
            title: 'Hapus Semua?',
            text: "Semua notifikasi Anda akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            borderRadius: '15px'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-all-form').submit();
            }
        })
    }
</script>
<style>
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .border-4 {
        border-start-width: 4px !important;
    }
</style>
@endsection
