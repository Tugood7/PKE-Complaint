@extends('layouts.no-nav')

{{-- Judul halaman kalau laporannya udah masuk --}}
@section('title', 'Laporan Berhasil Dikirim')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center vh-75">
            {{-- Wadah buat animasi Lottie (icon sukses goyang-goyang) --}}
            <div id="lottie"></div>

            <h6 class="fw-bold text-center mb-2">Yeay! Laporan kamu berhasil dibuat</h6>
            <p class="text-center mb-4">Kamu bisa melihat laporan yang dibuat di halaman laporan</p>

            {{-- Tombol buat liat daftar laporan, difilter yang statusnya baru masuk --}}
            <a href="{{ route('report.my-report', ['status' => 'delivered']) }}" class="btn btn-primary py-2 px-4">
                Lihat Laporan
            </a>
        </div>
@endsection

@section('script')
{{-- Load library Lottie buat jalanin animasi JSON --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>
    <script>
        // Nyalain animasinya
        var animation = bodymovin.loadAnimation({
            container: document.getElementById('lottie'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: "{{ asset('assets/app/lottie/success.json') }}"
        })
    </script>
@endsection