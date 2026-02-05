@extends('layouts.no-nav')

{{-- Judul halaman biar keren --}}
@section('title', 'Tambah Laporan')

@section('content')
    <h3 class="mb-3">Laporkan segera masalahmu di sini!</h3>

    <p class="text-description">Isi form di bawah ini dengan baik dan benar ya, biar tim teknisi kami bisa langsung gerak cepat nanganin masalahmu!</p>

    {{-- [BARU] Tampilan Pesan Error/Sukses --}}
    @if(session('error'))
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form kirim laporan: Pake enctype karena kita mau upload gambar bukti --}}
    <form action="{{ route('report.store') }}" method="POST" class="mt-4" enctype="multipart/form-data">
        @csrf
        
        {{-- [BAGIAN BARU] Input Waktu Kejadian: Biar teknisi tau kapan tepatnya masalah ini muncul --}}
        <div class="mb-3">
            <label for="incident_date" class="form-label">Kapan Kejadiannya?</label>
            <input type="datetime-local" class="form-control @error('incident_date') is-invalid @enderror" 
                id="incident_date" name="incident_date" value="{{ old('incident_date', date('Y-m-d\TH:i')) }}">
            @error('incident_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Judul Laporan: Inti masalahnya apa (misal: Printer Macet) --}}
        <div class="mb-3">
            <label for="title" class="form-label">Judul Singkat</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title') }}" placeholder="Contoh: Lampu Ruangan Mati">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Kategori Laporan: Pilih jenis kerusakannya --}}
        <div class="mb-3">
            <label for="report_category_id" class="form-label">Jenis Masalah</label>
            <select name="report_category_id" class="form-control @error('report_category_id') is-invalid @enderror">
                <option value="" disabled selected>Pilih salah satu...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('report_category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('report_category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bukti Foto: Ini penting banget buat bukti nyata --}}
        <div class="mb-3">
            <label for="image" class="form-label">Bukti Foto</label>
            {{-- Input filenya kita sembunyiin, kita tampilin preview gambarnya aja --}}
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
                style="display: none;">
            <img alt="Preview Bukti" id="image-preview" class="img-fluid rounded-2 mb-3 border">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Detail Masalah: Ceritain selengkap mungkin kronologinya --}}
        <div class="mb-3">
            <label for="description" class="form-label">Ceritain Detailnya</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                name="description" rows="5" placeholder="Jelaskan masalahnya secara detail di sini...">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Lokasi / Alamat: Walaupun peta dihapus, alamat tetep wajib biar tau dimana lokasinya --}}
        <div class="mb-3">
            <label for="address" class="form-label">Lokasi Lengkap (Ruangan/Lantai)</label>
            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                rows="3" placeholder="Contoh: Gd. Fakultas Teknik Lt. 2, Ruang TU">{{ old('address') }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- [Otomatis] Lat/Long kita buat 0 aja karena Petanya sudah dihapus --}}
        <input type="hidden" name="latitude" value="0">
        <input type="hidden" name="longitude" value="0">

        <button class="btn btn-primary w-100 mt-2 py-3 fw-bold" type="submit">
            KIRIM LAPORAN SEKARANG 🚀
        </button>
    </form>
@endsection

@section('script')
<script>
    /**
     * SCRIPT BUAT NGURUSIN PREVIEW FOTO
     * ------------------------------------------------
     * Karena kita dapet foto dari kamera (halaman pratinjau), 
     * kita musti pindahin gambarnya ke form ini biar bisa dikirim.
     */
    
    // Ambil data gambarnya dari memori sementara (localStorage)
    var imageBase64 = localStorage.getItem('image');

    // Fungsi sakti buat ngubah kode gambar (base64) jadi file beneran
    function base64ToBlob(base64, mime) {
        var byteString = atob(base64.split(',')[1]);
        var ab = new ArrayBuffer(byteString.length);
        var ia = new Uint8Array(ab);
        for (var i = 0; i < byteString.length; i++) {
            ia[i] = byteString.charCodeAt(i);
        }
        return new Blob([ab], { type: mime });
    }

    // Fungsi buat masukin gambarnya ke input file tersembunyi
    function setFileInputFromBase64(base64) {
        var blob = base64ToBlob(base64, 'image/jpeg');
        var file = new File([blob], 'bukti_laporan.jpg', { type: 'image/jpeg' });

        var imageInput = document.getElementById('image');
        var dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        imageInput.files = dataTransfer.files;

        // Tampilin fotonya di kotak preview biar user gak bingung
        var imagePreview = document.getElementById('image-preview');
        imagePreview.src = URL.createObjectURL(file);
    }

    // Jalankan fungsinya cuma kalau ada gambarnya
    if (imageBase64) {
        setFileInputFromBase64(imageBase64);
    }
</script>
@endsection