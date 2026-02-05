@extends('layouts.admin')

@section('title', 'Daftar Berita Acara')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Berita Acara</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Berita Acara (BA)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Status</th>
                            <th>Kode BA</th>
                            <th>Kode Laporan</th>
                            <th>Fakultas/Unit</th>
                            <th>Teknisi</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beritaAcaras as $ba)
                            <tr>
                                <td>{{ ($beritaAcaras->currentPage() - 1) * $beritaAcaras->perPage() + $loop->iteration }}</td>
                                <td>
                                    @if($ba->status == 'verified')
                                        <span class="badge badge-success px-3 py-2">Selesai (Verified)</span>
                                    @else
                                        <span class="badge badge-warning px-3 py-2">Draft (Menunggu No. Surat)</span>
                                    @endif
                                </td>
                                <td>
                                    @if($ba->ba_code)
                                        <span class="badge badge-dark">{{ $ba->ba_code }}</span>
                                    @else
                                        <small class="text-muted italic">Belum ada nomor</small>
                                    @endif
                                </td>
                                <td>
                                    @if($ba->manual_report_code)
                                        <span class="badge badge-info">{{ $ba->manual_report_code }}</span>
                                    @else
                                        {{ optional($ba->laporan)->code ?? '-' }}
                                    @endif
                                </td>
                                <td>{{ $ba->faculty_unit }}</td>
                                <td>{{ optional(optional($ba->laporan)->teknisi)->user->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($ba->status == 'verified')
                                        <a href="{{ route('admin.berita-acara.print', $ba->id) }}" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fa fa-print"></i> Print
                                        </a>
                                    @elseif($isKasubag)
                                        <a href="{{ route('admin.berita-acara.edit', $ba->id) }}" class="btn btn-success btn-sm">
                                            <i class="fa fa-pencil-alt"></i> Beri Nomor
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.berita-acara.edit', $ba->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <form id="delete-form-{{ $ba->id }}" action="{{ route('admin.berita-acara.destroy', $ba->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $ba->id }}')">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center italic text-muted">Belum ada Berita Acara yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $beritaAcaras->links() }}
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            html: "Berita Acara ini akan <b>dihapus permanen</b>! <br><small class='text-danger'>Data yang dihapus tidak dapat dikembalikan.</small>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Menghapus...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection
