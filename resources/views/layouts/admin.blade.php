<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="PKE Complaint Admin Panel">
    <meta name="author" content="PKE Team">

    <title>@yield('title') - Admin PKE</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom fonts for this template -->
    <link href="{{ asset('assets/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('assets/admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <!-- Leaflet CSS buat peta -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

</head>

<body id="page-top">

    <!-- Pembungkus Halaman -->
    <div id="wrapper">

        <!-- Sidebar (Menu Samping) -->
        @include('includes.sidebar')
        <!-- Akhir Sidebar -->

        <!-- Pembungkus Konten Utama -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Konten Utama -->
            <div id="content">

                <!-- Topbar (Navigasi Atas) -->
                @include('includes.topbar')
                <!-- Akhir Topbar -->

                <!-- Mulai Konten Halaman -->
                <div class="container-fluid">
                    {{-- Alert SweetAlert buat notifikasi --}}
                    @include('sweetalert::alert')
                    {{-- Di sini isi konten dari tiap halaman bakal muncul --}}
                    @yield('content')
                </div>
                <!-- Akhir Konten Halaman -->

            </div>
            <!-- Akhir Konten Utama -->

            <!-- Footer (Bagian Bawah) -->
            @include('includes.footer')
            <!-- Akhir Footer -->

        </div>
        <!-- Akhir Content Wrapper -->

    </div>
    <!-- Akhir Page Wrapper -->

    <!-- Tombol balik ke atas (Scroll to Top) -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- JavaScript dasar Bootstrap Core -->
    <script src="{{ asset('assets/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Plugin Core JavaScript -->
    <script src="{{ asset('assets/admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Script kustom buat semua halaman -->
    <script src="{{ asset('assets/admin/js/sb-admin-2.min.js') }}"></script>

    <!-- Plugin buat grafik (Chart.js) -->
    <script src="{{ asset('assets/admin/vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Script kustom buat level halaman -->
    <script src="{{ asset('assets/admin/js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('assets/admin/js/demo/chart-pie-demo.js') }}"></script>

    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('assets/admin/js/demo/datatables-demo.js') }}"></script>

    <!-- Leaflet JS buat peta -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Wadah buat nambahin script kustom dari halaman tertentu -->
    @yield('script')

    {{-- [FITUR ALERT TUGAS BARU] Muncul popup kalau teknisi dapet tugas dari Kasubag --}}
    @if(isset($newAssignment) && $newAssignment)
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: '🔔 {{ $newAssignment->title }}',
                text: '{{ $newAssignment->message }}',
                icon: 'info',
                confirmButtonColor: '#16752B',
                confirmButtonText: '<i class="fa fa-eye"></i> Lihat Laporan',
                showCancelButton: true,
                cancelButtonText: 'Tutup',
                backdrop: `rgba(22, 117, 43, 0.2)`
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/admin/laporan/' . $newAssignment->related_id) }}";
                }
            });
        });
    </script>
    @php
        // Tandai sudah muncul alert-nya biar gak nongol terus tiap refresh
        $newAssignment->update(['is_alerted' => true]);
    @endphp
    @endif

</body>

</html>
