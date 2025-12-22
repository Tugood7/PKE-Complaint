// Variabel buat nyimpen status kamera sekarang
var currentStream = null;
var currentFacingMode = "user"; // Default awal pake kamera depan (user)

/**
 * FUNGSI UTAMA: Jalan setelah halaman siap (DOM Ready)
 * Ini PENTING biar gak error "null" pas nyari elemen video
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM Siap, memulai kamera...");
    startCamera(currentFacingMode);
});

/**
 * FUNGSI BUAT NYALAIN KAMERA
 * @param {string} facingMode - Tentukan mau pake 'user' (depan) atau 'environment' (belakang)
 */
function startCamera(facingMode) {
    // Ambil elemen video SETIAP KALI fungsi dipanggil biar pasti dapet
    var video = document.querySelector("#video-webcam");

    // [PENTING] Cek apakah koneksi aman (HTTPS)
    if (!window.isSecureContext) {
        alert("Waduh Pak, browser memblokir kamera karena koneksi tidak aman (bukan HTTPS). Gunakan Link yang ada 'https'-nya atau Ngrok ya!");
        return;
    }

    // Cek apakah video element ada
    if (!video) {
        console.error("Fatal: Elemen #video-webcam tidak ditemukan di halaman.");
        return;
    }

    // Cek apakah browser mendukung akses media
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert("Browser Bapak versi lama atau tidak mendukung akses kamera. Coba pakai Chrome atau browser terbaru ya!");
        return;
    }

    // Kalo ada kamera yang lagi nyala, kita matiin dulu biar gak bentrok
    if (currentStream) {
        try {
            currentStream.getTracks().forEach(track => {
                track.stop();
            });
        } catch (e) {
            console.error("Gagal stop stream lama:", e);
        }
        video.srcObject = null; // Bersihkan tampilan video
    }

    // Settingan buat minta izin buka kamera
    var constraints = {
        video: {
            facingMode: facingMode
        }
    };

    // Minta izin ke browser buat pake kamera
    navigator.mediaDevices.getUserMedia(constraints)
        .then(function(stream) {
            console.log("Kamera berhasil dibuka!");
            currentStream = stream;
            
            // Cek lagi videonya ada gak sebelum dipasang
            if (video) {
                video.srcObject = stream;
            } else {
                console.error("Video element hilang pas mau pasang stream.");
            }
        })
        .catch(function(err) {
            console.error("Gagal buka kamera: ", err);
            
            // Kasih tau error spesifiknya biar gampang dilacak
            var pesanError = "Gagal buka kamera. ";
            if (err.name === 'NotAllowedError') {
                pesanError += "Izin kamera Bapak ditolak. Berikan izin dulu di pengaturan browser ya!";
            } else if (err.name === 'NotFoundError') {
                pesanError += "Kamera tidak ditemukan di perangkat ini.";
            } else if (err.name === 'NotReadableError') {
                pesanError += "Kamera lagi dipake aplikasi lain atau error hardware. Coba tutup aplikasi lain.";
            } else if (err.name === 'OverconstrainedError') {
                pesanError += "Kamera depan/belakang yang diminta tidak tersedia.";
            } else {
                pesanError += "Error: " + err.message;
            }
            alert(pesanError);
        });
}

/**
 * FUNGSI BUAT BALIK KAMERA (Flip)
 * @param {HTMLElement} btn - Tombol yang diklik buat diputer ikonnya
 */
function flipCamera(btn) {
    // Efek putar ikon (biar kelihatan canggih)
    if(btn) {
        var icon = btn.querySelector('i');
        if(icon) {
            icon.style.transform = (icon.style.transform === "rotate(180deg)") ? "rotate(0deg)" : "rotate(180deg)";
        }
    }

    // Kalo sekarang lagi kamera depan, kita ganti ke belakang, gitu juga sebaliknya
    currentFacingMode = (currentFacingMode === "user") ? "environment" : "user";
    
    // Nyalain lagi kameranya dengan mode yang baru
    startCamera(currentFacingMode);
}

/**
 * FUNGSI BUAT JEPRET FOTO
 */
function takeSnapshot() {
    var video = document.querySelector("#video-webcam");
    
    if (!video) {
        alert("Gagal ambil foto: Kamera belum siap.");
        return;
    }

    var canvas = document.createElement('canvas');
    var context = canvas.getContext('2d');
    
    // Sesuaikan ukuran hasil foto sama ukuran video aslinya
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    // Gambar videonya ke dalam kanvas (canvas) buat jadi foto
    context.drawImage(video, 0, 0);
    
    // Ubah hasil gambar ke format teks (Base64) biar gampang dikirim
    var dataURL = canvas.toDataURL('image/png');
    
    // Simpan fotonya di memori sementara browser
    localStorage.setItem('image', dataURL);

    // Pindah ke halaman pratinjau buat isi form laporan
    window.location.href = '/pratinjau';
}
