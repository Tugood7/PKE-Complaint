<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - PKE UIR</title>
    {{-- CSS utama buat aplikasi mobile --}}
    <link rel="stylesheet" href="{{ asset('assets/app/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app/css/style.css') }}">
    {{-- Font Awesome buat ikon-ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    {{-- Leaflet CSS buat peta --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

</head>

<body>
    {{-- Kontainer utama tanpa navigasi bawah (biasanya buat Login/Daftar) --}}
    <div class="max-w-screen-sm mx-auto bg-white min-vh-100 p-3 ">
        @yield('content')
    </div>


    {{-- JS Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>
    {{-- Leaflet JS buat peta --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    {{-- Script kustom buat fitur lapor --}}
    <script src="{{ asset('assets/app/js/take.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('assets/app/js/report.js') }}"></script>

    {{-- Tempat buat script tambahan tiap halaman --}}
    @yield('script')
</body>

</html>