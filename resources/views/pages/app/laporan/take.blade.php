@extends('layouts.no-nav')

@section('title', 'Ambil Foto')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center">
            <video autoplay="true" id="video-webcam">
                Browsermu tidak mendukung bro, upgrade donk!
            </video>

            <div class="d-flex justify-content-center mt-3 position-absolute bottom-0 w-100 mb-4" style="gap: 20px;">
                {{-- Tombol Ganti Kamera (Panah Dua Arah) --}}
                <button class="btn btn-secondary btn-snap" onclick="flipCamera(this)" style="width: 60px; height: 60px; border-radius: 50%; background-color: rgba(0,0,0,0.5); border: 2px solid white;">
                    <i class="fas fa-exchange-alt"></i>
                </button>

                {{-- Tombol Ambil Foto (Kembali ke awal: Biru + Ikon Kamera) --}}
                <button class="btn btn-primary btn-snap" onclick="takeSnapshot()" style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.5rem; border: 4px solid white;">
                    <i class="fas fa-camera"></i>
                </button>
            </div>
        </div>
@endsection