<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - PKE UIR</title>

    {{-- CSS utama buat aplikasi mobile --}}
    <link rel="stylesheet" href="{{asset('assets/app/css/bootstrap.css')}}">
    {{-- Kita kasih bumbu time() biar browser gak sombong (update cache terus) --}}
    <link rel="stylesheet" href="{{asset('assets/app/css/style.css')}}?v={{ time() }}">
    {{-- Font Awesome buat ikon-ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    {{-- [PWA] Buat biar bisa di-install jadi Aplikasi (APK) --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#16752B">
    <link rel="apple-touch-icon" href="{{ asset('assets/admin/img/pke_logo.png') }}">
    
    {{-- SweetAlert2 buat nampilin alert yang cakep --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    {{-- Kontainer utama biar tampilannya bisa switch antara mobile/desktop --}}
    {{-- ID 'main-wrapper' ini nanti kita obok-obok pake JavaScript di bawah --}}
    <div id="main-wrapper" class="mx-auto bg-white min-vh-100 p-3">
        @yield('content')
    </div>

    {{-- Navigasi bawah (Mobile Nav) --}}
    @include('includes.nav-mobile')

    {{-- Script Magic buat nanya User mau tampilan apa --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('main-wrapper');
            
            // [LOGIC BARU] Sekarang kita pake tombol yang ada di Dashboard (kalau ada)
            const dashboardToggle = document.getElementById('dashboard-view-mode-toggle');
            const dashboardIcon = document.getElementById('dashboard-toggle-icon');
            
            // 1. Cek dulu, si user dulu pernah milih apa (Desktop atau Mobile?)
            let viewMode = localStorage.getItem('viewMode');

            // 2. Kalau user BARU PERTAMA KALI datang (pilihannya masih kosong)
            if (!viewMode) {
                Swal.fire({
                    title: 'Pilih Tampilan Bapak 😎',
                    text: 'Bapak mau pakai tampilan Mobile (Ramping) atau Desktop (Lebar/Lega)?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa fa-mobile-alt"></i> Mobile',
                    cancelButtonText: '<i class="fa fa-desktop"></i> Desktop',
                    confirmButtonColor: '#16752B', // Warna Hijau PKE
                    cancelButtonColor: '#344054', // Warna Gelap Elegan
                    reverseButtons: true, // Biar tombol desktop di kanan
                    allowOutsideClick: false // Paksa harus milih biar gak bingung
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.setItem('viewMode', 'mobile');
                        terapkanMode('mobile');
                    } else {
                        localStorage.setItem('viewMode', 'desktop');
                        terapkanMode('desktop');
                    }
                });
            } else {
                // 3. Kalau udah pernah milih, langsung gas terapkan pilihannya
                terapkanMode(viewMode);
            }

            // 4. [LOGIC UPDATE] Fungsi kalau tombol di dashboard diklik
            if (dashboardToggle) {
                dashboardToggle.addEventListener('click', function() {
                    let currentMode = localStorage.getItem('viewMode') || 'mobile';
                    let targetMode = (currentMode === 'mobile') ? 'desktop' : 'mobile';
                    
                    localStorage.setItem('viewMode', targetMode);
                    terapkanMode(targetMode);
                    
                    // Notif toast biar Bapak tau modenya udah ganti
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `Mode ${targetMode.charAt(0).toUpperCase() + targetMode.slice(1)} Aktif!`,
                        showConfirmButton: false,
                        timer: 1500
                    });
                });
            }

            // Fungsi buat beneran ngerubah tampilan di layar
            function terapkanMode(mode) {
                if (mode === 'mobile') {
                    wrapper.classList.add('max-w-screen-sm');
                    if(dashboardIcon) dashboardIcon.className = 'fa-solid fa-desktop text-primary';
                } else {
                    wrapper.classList.remove('max-w-screen-sm');
                    if(dashboardIcon) dashboardIcon.className = 'fa-solid fa-mobile-screen-button text-primary';
                }
            }
        });
    </script>

    {{-- JS Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    {{-- Tempat buat script tambahan tiap halaman --}}
    @yield('scripts')

    {{-- [PWA] Register Service Worker --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    {{-- [FITUR ALERT TUGAS BARU] Muncul popup kalau teknisi dapet tugas dari Kasubag --}}
    @if(isset($newAssignment) && $newAssignment)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '🔔 {{ $newAssignment->title }}',
                text: '{{ $newAssignment->message }}',
                icon: 'info',
                confirmButtonColor: '#16752B',
                confirmButtonText: 'Lihat Detail',
                showCancelButton: true,
                cancelButtonText: 'Tutup'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('admin.laporan.show', $newAssignment->related_id) }}";
                }
            });
        });
    </script>
    @php
        $newAssignment->update(['is_alerted' => true]);
    @endphp
    @endif
</body>

</html>