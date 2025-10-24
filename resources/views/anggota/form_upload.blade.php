@extends('layouts.anggota')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- BOX PUTIH -->
            <div class="card p-5 shadow upload-card">
                <h1 class="mb-4 text-center">
                    @if(request('dokumen_id'))
                        <i class="fas fa-exclamation-triangle text-warning"></i> Unggah Revisi Surat
                    @else
                        <i class="fas fa-envelope-open-text text-primary"></i> Pengajuan Nomor Surat
                    @endif
                </h1>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">Harap periksa kembali isian formulir Anda.</div>
                @endif

                <form action="{{ request('dokumen_id') 
                    ? route('anggota.store_revisi', ['dokumen' => request('dokumen_id')]) 
                    : route('anggota.form_upload.store') }}" 
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Perihal --}}
                    <div class="form-group">
                        <label for="perihal"><i class="fas fa-heading mr-2"></i>Perihal Dokumen:</label>
                        <input type="text" name="perihal" id="perihal"
                               class="form-control @error('perihal') is-invalid @enderror"
                               value="{{ old('perihal') }}" placeholder="Contoh: Permohonan Penggunaan Ruangan" required>
                        @error('perihal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tujuan Surat --}}
                    <div class="form-group">
                        <label for="tujuan_surat"><i class="fas fa-building mr-2"></i>Tujuan Surat:</label>
                        <input type="text" name="tujuan_surat" id="tujuan_surat"
                               class="form-control @error('tujuan_surat') is-invalid @enderror"
                               value="{{ old('tujuan_surat') }}" placeholder="Contoh: Fakultas Teknik, Universitas Negeri..." required>
                        @error('tujuan_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Upload Surat --}}
                    <div class="form-group file-group text-center">
                        <label for="upload_surat" class="font-weight-bold"><i class="fas fa-file-word mr-2"></i>Upload Surat (.docx)</label>
                        <input type="file" name="upload_surat" id="upload_surat"
                               class="form-control-file @error('upload_surat') is-invalid @enderror"
                               accept=".docx" required>
                        <small class="form-text text-muted">Hanya format .docx yang diizinkan</small>
                        @error('upload_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-ungu px-5 py-2">
                            <i class="fas fa-paper-plane"></i> 
                            {{ request('dokumen_id') ? 'Kirim Revisi' : 'Kirim Pengajuan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>
:root {
    --ungu-primer: #6a50c5;
    --ungu-hover: #5842a8;
    --ungu-terang: rgba(106, 80, 197, 0.05);
}

body {
    background-color: #f5f6fa;
}

/* BOX FORM */
.upload-card {
    background-color: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border: none;
}

/* JUDUL */
.upload-card h1 {
    color: var(--ungu-primer);
    font-weight: 800;
    font-size: 2rem;
    border-bottom: 4px solid var(--ungu-primer);
    padding-bottom: 10px;
}

/* INPUT */
.form-group label {
    font-weight: 600;
    color: #333;
}

.form-control {
    border-radius: 12px;
    padding: 12px 18px;
    border: 1px solid #ccc;
    background-color: #fafafa;
}

.form-control:focus {
    border-color: var(--ungu-primer);
    box-shadow: 0 0 0 0.25rem rgba(106, 80, 197, 0.2);
}

/* FILE INPUT BOX */
.file-group {
    border: 3px dashed var(--ungu-hover);
    border-radius: 16px;
    padding: 40px;
    background-color: var(--ungu-terang);
    transition: all 0.3s ease-in-out;
}

.file-group:hover {
    border-color: var(--ungu-primer);
    background-color: rgba(106, 80, 197, 0.08);
}

/* BUTTON */
.btn-ungu {
    background-color: var(--ungu-primer);
    border-color: var(--ungu-primer);
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: 0.3s;
}

.btn-ungu:hover {
    background-color: var(--ungu-hover);
    border-color: var(--ungu-hover);
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(106, 80, 197, 0.3);
}

@media (max-width: 768px) {
    .upload-card { padding: 25px; }
    .upload-card h1 { font-size: 1.6rem; }
}
</style>
@endpush


@push('scripts')
<script>
document.getElementById('upload_surat').addEventListener('change', function() {
    const fileInput = this;
    const fileError = document.getElementById('file-error');
    const fileNameSpan = document.querySelector('.file-name');

    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileName = file.name;
        const extension = fileName.split('.').pop().toLowerCase();

        if (extension !== 'docx') {
            fileError.style.display = 'block';
            fileNameSpan.textContent = 'Format tidak valid!';
            fileInput.value = '';
        } else {
            fileError.style.display = 'none';
            fileNameSpan.textContent = fileName;
        }
    } else {
        fileNameSpan.textContent = 'Belum ada file dipilih';
    }
});
</script>
@endpush
