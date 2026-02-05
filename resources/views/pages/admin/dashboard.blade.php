@extends ('layouts.admin')

@section ('content')
    {{-- Judul Dashboard yang lebih cakep --}}
    <div class="mb-4">
        <h1 class="fw-bold">Ringkasan Data 📊</h1>
        <p class="text-muted">Selamat datang kembali! Ini cuplikan data terbaru di sistem PKE Complaint.</p>
    </div>

    <div class="row">
        {{-- KARTU 1: Jenis Masalah --}}
        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('admin.kategori.index') }}" class="text-decoration-none">
                <div class="card bg-primary text-white shadow-sm border-0 h-100">
                    <div class="card-body py-4">
                        <h6 class="mb-2 opacity-75">Jenis Masalah</h6>
                        <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                    </div>
                </div>
            </a>
        </div>

        {{-- KARTU 2: Total Laporan --}}
        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('admin.laporan.index') }}" class="text-decoration-none">
                <div class="card bg-success text-white shadow-sm border-0 h-100">
                    <div class="card-body py-4">
                        <h6 class="mb-2 opacity-75">Total Laporan</h6>
                        <h2 class="fw-bold mb-0">{{ $totalReports }}</h2>
                    </div>
                </div>
            </a>
        </div>

        {{-- KARTU 3: Teknisi PKE --}}
        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('admin.pegawai.technician') }}" class="text-decoration-none">
                <div class="card bg-warning text-dark shadow-sm border-0 h-100">
                    <div class="card-body py-4">
                        <h6 class="mb-2 opacity-75">Teknisi PKE</h6>
                        <h2 class="fw-bold mb-0">{{ $totalTechnicians }}</h2>
                    </div>
                </div>
            </a>
        </div>

        {{-- KARTU 4: Pegawai UIR --}}
        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('admin.pegawai.resident') }}" class="text-decoration-none">
                <div class="card bg-info text-white shadow-sm border-0 h-100">
                    <div class="card-body py-4">
                        <h6 class="mb-2 opacity-75">Pegawai UIR</h6>
                        <h2 class="fw-bold mb-0">{{ $totalResidents }}</h2>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Keterangan tambahan biar user gak bingung --}}
    <div class="alert alert-light border-0 shadow-sm mt-2">
        <i class="fas fa-info-circle me-2 text-primary"></i>
        <strong>Tips Admin:</strong> Klik pada kartu di atas untuk langsung menuju ke halaman pengelolaannya ya Pak!
    </div>
@section('script')
<script>
    // [FITUR BARU] Alert jika ada Berita Acara (Request Buy) yang belum dikasih nomor surat
    @if(isset($pendingBACount) && $pendingBACount > 0)
        Swal.fire({
            title: '⚠️ Perhatian Kasubag!',
            html: "Terdapat <b class='text-danger'>{{ $pendingBACount }} Berita Acara</b> yang belum memiliki <b>Nomor Surat</b>.<br>Mohon segera diverifikasi dan input nomor suratnya.",
            icon: 'warning',
            confirmButtonText: '<i class="fa fa-list"></i> Lihat Daftar Berita Acara',
            showCancelButton: true,
            cancelButtonText: 'Nanti Saja',
            confirmButtonColor: '#e74a3b', // Merah danger
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('admin.berita-acara.index') }}";
            }
        });
    @endif

    // [FITUR BARU] Alert jika ada Laporan Masuk yang belum ditugaskan (assigned_to = null)
    @if(isset($incomingReportCount) && $incomingReportCount > 0)
        Swal.fire({
            title: '📨 Laporan Masuk!',
            html: "Terdapat <b class='text-primary'>{{ $incomingReportCount }} Laporan Baru</b> yang belum ditugaskan ke teknisi.<br>Mohon segera pilih teknisi untuk menindaklanjuti.",
            icon: 'info',
            confirmButtonText: '<i class="fa fa-users-cog"></i> Tugaskan Teknisi',
            showCancelButton: true,
            cancelButtonText: 'Nanti Saja',
            confirmButtonColor: '#4e73df', // Biru primary
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('admin.laporan.index') }}";
            }
        });
    @endif
</script>
@endsection
@endsection