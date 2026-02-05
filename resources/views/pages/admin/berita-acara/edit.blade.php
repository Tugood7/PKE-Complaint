@extends('layouts.admin')

@section('title', 'Edit Berita Acara')

@section('content')
    <a href="{{ route('admin.berita-acara.index') }}" class="btn btn-danger mb-3">Kembali</a>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Edit Berita Acara - Laporan #{{ $ba->laporan->code }}</h6>
            <button type="button" onclick="confirmDelete()" class="btn btn-danger btn-sm shadow-sm">
                <i class="fa fa-trash"></i> Hapus Berita Acara
            </button>
        </div>
        <div class="card-body">
            <form id="edit-ba-form" action="{{ route('admin.berita-acara.update', $ba->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @php
                    $isKasubag = Auth::user()->email === 'admin@pke.com' || (Auth::user()->pegawai && Auth::user()->pegawai->is_leader);
                @endphp

                @if($isKasubag)
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Mode Kasubag:</strong>
                    Silakan isi nomor surat di bawah ini.
                    @if($hasRequestBuy)
                        <br><span class="badge badge-warning">Request Buy</span> Laporan ini mengandung permintaan pembelian alat.
                        <br>Anda <b>WAJIB</b> mengisi <b class="text-danger">Kode BA</b> dan <b class="text-danger">Kode Laporan</b>.
                    @else
                        <br>Anda <b>WAJIB</b> mengisi <b class="text-danger">Kode BA</b>.
                    @endif
                </div>

                <div class="form-group p-3 border rounded bg-light">
                    <!-- INPUT 1: Kode BA (Selalu Ada) -->
                    <div class="mb-3">
                        <label for="ba_code" class="text-primary font-weight-bold">
                            1. Nomor Surat (Kode BA)
                            @if(empty($ba->ba_code) && isset($suggestedBaCode))
                                <span class="badge badge-success ml-2"><i class="fa fa-magic"></i> Otomatis</span>
                            @endif
                        </label>
                        <input type="text" name="ba_code" id="ba_code" 
                               class="form-control border-primary @error('ba_code') is-invalid @enderror" 
                               value="{{ $ba->ba_code ?? $suggestedBaCode }}" 
                               placeholder="Contoh: 015/PKE-BAST/2026" required readonly style="cursor: not-allowed; background-color: #e9ecef;">
                        <small class="text-muted">
                            @if(empty($ba->ba_code) && isset($suggestedBaCode))
                                Nomor ini digenerate otomatis oleh sistem (Nomor Urut Terakhir + 1).
                            @else
                                Nomor ini wajib diisi untuk semua Berita Acara.
                            @endif
                        </small>
                        @error('ba_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- INPUT 2: Kode Laporan (HANYA MUNCUL JIKA REQUEST BUY) -->
                    @if($hasRequestBuy)
                        <div class="mb-3">
                            <label for="manual_report_code" class="text-danger font-weight-bold">
                                2. Kode Laporan (Manual)
                            </label>
                            <input type="text" name="manual_report_code" id="manual_report_code" 
                                   class="form-control border-danger @error('manual_report_code') is-invalid @enderror" 
                                   value="{{ old('manual_report_code', $ba->manual_report_code) }}" 
                                   placeholder="Contoh: 015/PKE-BAST/2026" required>
                            <small class="text-danger italic">
                                <i class="fa fa-exclamation-circle"></i> Wajib diisi karena ada pembelian alat. 
                            </small>
                            @error('manual_report_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
                <hr>
                @endif

                <div class="form-group row">
                    <div class="col-md-6">
                        <label>Judul Laporan</label>
                        <input type="text" class="form-control" value="{{ $ba->laporan->title }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label>Teknisi</label>
                        <input type="text" class="form-control" value="{{ $ba->laporan->teknisi->user->name }}" disabled>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="equipment_name">Nama Perangkat</label>
                        <input type="text" name="equipment_name" id="equipment_name" class="form-control @error('equipment_name') is-invalid @enderror" value="{{ $ba->equipment_name }}" required>
                        @error('equipment_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="work_type">Jenis Pengerjaan</label>
                        <input type="text" name="work_type" id="work_type" class="form-control @error('work_type') is-invalid @enderror" value="{{ $ba->work_type }}" required>
                        @error('work_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="replaced_parts">Alat Yang Diganti/Digunakan</label>
                        <textarea name="replaced_parts" id="replaced_parts" rows="2" class="form-control @error('replaced_parts') is-invalid @enderror" required>{{ $ba->replaced_parts }}</textarea>
                        @error('replaced_parts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- INPUT 4: Fakultas / Unit (AUTOMATIS) -->
                    <div class="col-md-6">
                        <label for="faculty_unit" class="text-primary font-weight-bold">
                            4. Fakultas / Unit
                            <span class="badge badge-success ml-2"><i class="fa fa-magic"></i> Otomatis</span>
                        </label>
                        <input type="text" name="faculty_unit" id="faculty_unit" 
                               class="form-control border-primary" 
                               value="{{ $ba->laporan->pegawai->unit ?? '-' }}" 
                               readonly style="background-color: #e9ecef; cursor: not-allowed;">
                        <small class="text-muted">Diambil otomatis dari data pelapor.</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="completion_date">Tanggal Selesai Pekerjaan</label>
                    <input type="date" name="completion_date" id="completion_date" class="form-control @error('completion_date') is-invalid @enderror" value="{{ $ba->completion_date }}" required>
                    @error('completion_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Pekerjaan / Perbaikan</label>
                    <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ $ba->description }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group border-top pt-4">
                    <label class="font-weight-bold text-primary">DOKUMENTASI PENGERJAAN (Multiple)</label>
                    
                    <!-- Dokumentasi yang sudah ada -->
                    @if($ba->documentations->count() > 0)
                        <div class="row mb-3">
                            @foreach($ba->documentations as $doc)
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 shadow-sm border-0">
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/' . $doc->image) }}" class="card-img-top" style="height: 180px; object-fit: cover; border-radius: 8px 8px 0 0;">
                                            <div class="position-absolute" style="top: 5px; right: 5px;">
                                                <span class="badge badge-success shadow">Existing</span>
                                            </div>
                                        </div>
                                        <div class="card-body p-2 bg-light">
                                            <input type="text" name="existing_doc_captions[{{ $doc->id }}]" class="form-control form-control-sm" value="{{ $doc->caption }}" placeholder="Caption...">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div id="documentation-container">
                        <!-- Space for new documentation rows -->
                    </div>
                    
                    <button type="button" id="add-photo-btn" class="btn btn-outline-primary btn-sm mt-2">
                        <i class="fa fa-plus"></i> Tambah Foto Dokumentasi Baru
                    </button>
                </div>



                <button type="button" onclick="confirmSave()" class="btn btn-primary btn-lg btn-block shadow-sm mt-4">
                    <i class="fa fa-save"></i> SIMPAN PERUBAHAN
                </button>
            </form>
        </div>
    </div>

    {{-- Form Delete (Hidden) --}}
    <form id="delete-form" action="{{ route('admin.berita-acara.destroy', $ba->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('script')
<script>
    document.getElementById('add-photo-btn').addEventListener('click', function() {
        const container = document.getElementById('documentation-container');
        const newRow = document.createElement('div');
        newRow.className = 'documentation-row card bg-light mb-3 animate__animated animate__fadeIn';
        newRow.innerHTML = `
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-md-5">
                        <label>Foto Pekerjaan Baru</label>
                        <input type="file" name="doc_images[]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Keterangan Foto</label>
                        <input type="text" name="doc_captions[]" class="form-control" placeholder="Contoh: Selesai..." required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-photo-btn w-100">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(newRow);

            newRow.querySelector('.remove-photo-btn').addEventListener('click', function() {
            newRow.remove();
        });
    });

    // SweetAlert2 untuk Delete confirmation
    function confirmDelete() {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            html: "Berita Acara ini akan <b>dihapus permanen</b>! <br><small class='text-danger'>Data yang dihapus tidak dapat dikembalikan.</small>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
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
                document.getElementById('delete-form').submit();
            }
        })
    }

    // SweetAlert2 untuk Save confirmation
    function confirmSave() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Pastikan semua data Berita Acara sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4e73df',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fa fa-save"></i> Ya, Simpan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                $('form#edit-ba-form').submit();
            }
        })
    }

    // [FITUR BARU] Alert jika Nomor Surat (BA Code) Duplikat / Error
    @if($errors->has('ba_code') || $errors->has('manual_report_code'))
        Swal.fire({
            title: 'Gagal Menyimpan!',
            html: `
                @if($errors->has('ba_code')) <p class="text-danger mb-1"><i class="fa fa-times-circle"></i> {{ $errors->first('ba_code') }}</p> @endif
                @if($errors->has('manual_report_code')) <p class="text-danger mb-0"><i class="fa fa-times-circle"></i> {{ $errors->first('manual_report_code') }}</p> @endif
            `,
            icon: 'error',
            confirmButtonText: 'Oke, Saya Perbaiki',
            confirmButtonColor: '#e74a3b'
        });
    @endif

    // [FITUR BARU] Alert saat klik kolom Kode BA (Readonly)
    $('#ba_code').on('click', function() {
        Swal.fire({
            icon: 'info',
            title: 'Kolom Otomatis',
            text: 'Nomor Surat ini digenerate otomatis oleh sistem dan tidak dapat diubah secara manual.',
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#4e73df'
        });
    });
</script>
@endsection
