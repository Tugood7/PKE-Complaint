@extends('layouts.admin')

@section('title', 'Buat Berita Acara')

@section('content')
    <a href="{{ route('admin.laporan.show', $report->id) }}" class="btn btn-danger mb-3">Kembali</a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Berita Acara - Laporan #{{ $report->code }}</h6>
        </div>
        <div class="card-body">
            <form id="create-ba-form" action="{{ route('admin.berita-acara.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="report_id" value="{{ $report->id }}">

                <div class="form-group row">
                    <div class="col-md-6">
                        <label>Judul Laporan</label>
                        <input type="text" class="form-control" value="{{ $report->title }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label>Teknisi</label>
                        <input type="text" class="form-control" value="{{ $report->teknisi->user->name }}" disabled>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="equipment_name">Nama Perangkat</label>
                        <input type="text" name="equipment_name" id="equipment_name" class="form-control @error('equipment_name') is-invalid @enderror" placeholder="Contoh: 1 Unit PC" required>
                        @error('equipment_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="work_type">Jenis Pengerjaan</label>
                        <input type="text" name="work_type" id="work_type" class="form-control @error('work_type') is-invalid @enderror" placeholder="Contoh: Install ulang, Penambahan Bluetooth Dongle" required>
                        @error('work_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="replaced_parts">Alat Yang Diganti/Digunakan</label>
                        <textarea name="replaced_parts" id="replaced_parts" rows="2" class="form-control @error('replaced_parts') is-invalid @enderror" placeholder="Contoh: 1 Unit lisensi Windows 11, 1 Unit Bluetooth Dongle" required></textarea>
                        @error('replaced_parts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- INPUT 4: Fakultas / Unit (AUTOMATIS) -->
                <div class="col-md-6">
                    <label for="faculty_unit" class="text-primary font-weight-bold">
                        Fakultas / Unit
                        <span class="badge badge-success ml-2"><i class="fa fa-magic"></i> Otomatis</span>
                    </label>
                    <input type="text" name="faculty_unit" id="faculty_unit" 
                           class="form-control border-primary" 
                           value="{{ $report->pegawai->unit ?? '-' }}" 
                           readonly style="background-color: #e9ecef; cursor: not-allowed;">
                    <small class="text-muted">Diambil otomatis dari data pelapor.</small>
                </div>
                </div>

                <div class="form-group">
                    <label for="completion_date">Tanggal Selesai Pekerjaan</label>
                    <input type="date" name="completion_date" id="completion_date" class="form-control @error('completion_date') is-invalid @enderror" value="{{ date('Y-m-d') }}" required>
                    @error('completion_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Pekerjaan / Perbaikan</label>
                    <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan apa saja yang telah dikerjakan..." required></textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group border-top pt-4">
                    <label class="font-weight-bold text-primary">DOKUMENTASI PENGERJAAN (Multiple)</label>
                    <div id="documentation-container">
                        <div class="documentation-row card bg-light mb-3">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label>Foto Pekerjaan</label>
                                        <input type="file" name="doc_images[]" class="form-control" required>
                                    </div>
                                    <div class="col-md-7">
                                        <label>Keterangan Foto</label>
                                        <input type="text" name="doc_captions[]" class="form-control" placeholder="Contoh: Selesai Install Windows dan Office" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-photo-btn" class="btn btn-outline-primary btn-sm mt-2">
                        <i class="fa fa-plus"></i> Tambah Foto Dokumentasi
                    </button>
                </div>



                <button type="button" onclick="confirmSave()" class="btn btn-primary btn-lg btn-block shadow-sm mt-4">
                    <i class="fa fa-save"></i> SIMPAN & GENERATE BERITA ACARA
                </button>
            </form>
        </div>
    </div>
@endsection

@section('script')
<script>
    function confirmSave() {
        Swal.fire({
            title: 'Simpan & Generate?',
            text: "Berita Acara akan dibuat dan status laporan akan diperbarui.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16752B',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('create-ba-form').submit();
            }
        });
    }

    document.getElementById('add-photo-btn').addEventListener('click', function() {
        const container = document.getElementById('documentation-container');
        const newRow = document.createElement('div');
        newRow.className = 'documentation-row card bg-light mb-3 animate__animated animate__fadeIn';
        newRow.innerHTML = `
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-md-5">
                        <label>Foto Pekerjaan</label>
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
</script>
@endsection
