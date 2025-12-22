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
            @if($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-primary text-decoration-none p-0">Tandai sudah dibaca</button>
                </form>
            @endif
        </div>

        @if ($notifications->count() > 0)
            <div class="d-flex flex-column gap-2 mb-5 pb-5">
                @foreach ($notifications as $notification)
                    <a href="{{ route('notifications.read', $notification->id) }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 {{ $notification->is_read ? 'bg-light' : 'bg-white border-start border-primary border-4' }}">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 {{ $notification->is_read ? 'bg-secondary' : 'bg-primary' }} opacity-75" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-bell text-white small"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="fw-bold mb-0 text-dark small text-truncate">{{ $notification->title }}</h6>
                                            <span class="text-muted" style="font-size: 9px;">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-muted mb-0 small text-truncate-2" style="line-height: 1.4;">
                                            {{ $notification->message }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach

                <div class="mt-3">
                    {{ $notifications->links() }}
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
