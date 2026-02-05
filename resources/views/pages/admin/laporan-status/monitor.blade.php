@extends('layouts.admin')

@section('title', 'Monitor Progres Pengerjaan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Monitor Progres Pengerjaan</h1>
        <p class="text-muted d-none d-md-block">Pantau aktivitas teknisi secara real-time</p>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-stream mr-2"></i> Timeline Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($statusLogs->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-gray-300 mb-3"></i>
                            <p class="text-gray-500">Belum ada progres pengerjaan yang tercatat.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light text-dark">
                                    <tr>
                                        <th width="150">Waktu</th>
                                        <th>Teknisi</th>
                                        <th>Laporan & Pelapor</th>
                                        <th>Status</th>
                                        <th>Keterangan Progres</th>
                                        <th width="100">Foto</th>
                                        <th width="80">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($statusLogs as $log)
                                        <tr>
                                            <td class="small">
                                                <div class="font-weight-bold">{{ $log->created_at->translatedFormat('d M Y') }}</div>
                                                <div class="text-muted text-xs">{{ $log->created_at->format('H:i') }} WIB</div>
                                                <div class="text-xs text-primary">{{ $log->created_at->diffForHumans() }}</div>
                                            </td>
                                            <td>
                                                @if($log->laporan->teknisi)
                                                    <div class="d-flex align-items-center">
                                                        <div class="badge-circle badge-primary mr-2" style="width: 30px; height:30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #4e73df; color: white;">
                                                            <i class="fas fa-user-gear fa-sm"></i>
                                                        </div>
                                                        <span class="font-weight-bold text-dark">{{ $log->laporan->teknisi->user->name ?? 'Teknisi Terhapus' }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted italic">Tidak ada teknisi</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-primary">{{ $log->laporan->title }}</div>
                                                <div class="text-xs text-muted">
                                                    <i class="fas fa-user mr-1"></i> Pelapor: {{ $log->laporan->pegawai && $log->laporan->pegawai->user ? $log->laporan->pegawai->user->name : 'Pelapor Terhapus' }} 
                                                    <span class="mx-1">|</span>
                                                    <i class="fas fa-tag mr-1"></i> {{ $log->laporan->kategoriLaporan->name }}
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $badgeClass = 'secondary';
                                                    $statusLabel = $log->status;
                                                    if($log->status == 'delivered') { $badgeClass = 'info'; $statusLabel = 'Diterima'; }
                                                    elseif($log->status == 'progress') { $badgeClass = 'primary'; $statusLabel = 'Diproses'; }
                                                    elseif($log->status == 'request_buy') { $badgeClass = 'warning'; $statusLabel = 'Minta Beli Alat'; }
                                                    elseif($log->status == 'completed') { $badgeClass = 'success'; $statusLabel = 'Selesai'; }
                                                    elseif($log->status == 'rejected') { $badgeClass = 'danger'; $statusLabel = 'Ditolak'; }
                                                @endphp
                                                <span class="badge badge-{{ $badgeClass }} px-2 py-1 shadow-sm">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-sm text-dark">{{ $log->description ?: '-' }}</div>
                                            </td>
                                            <td>
                                                @if($log->image)
                                                    <a href="{{ asset('storage/' . $log->image) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $log->image) }}" class="img-thumbnail shadow-sm" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                    </a>
                                                @else
                                                    <span class="text-xs text-muted">No Image</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.laporan.show', $log->report_id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex justify-content-center">
                            {{ $statusLogs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
