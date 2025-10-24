@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4 shadow upload-card">
                <h1>Unggah Surat Eksternal</h1>
                

                {{-- Tampilkan notifikasi sukses atau error --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">Harap periksa kembali isian formulir Anda.</div>
                @endif

                <form action="{{ route('admin.upload.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Perihal --}}
                    <div class="form-group">
                        <label for="perihal">Perihal Dokumen:</label>
                        <input type="text" name="perihal" id="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal') }}" required>
                        @error('perihal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tujuan Surat --}}
                    <div class="form-group">
                        <label for="tujuan_surat">Pengirim</label>
                        <input type="text" name="tujuan_surat" id="tujuan_surat" class="form-control @error('tujuan_surat') is-invalid @enderror" value="{{ old('tujuan_surat') }}" required>
                        @error('tujuan_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    
                    {{-- Bidang Tujuan (Dropdown) --}}
                    <div class="form-group">
                        <label for="bidang_tujuan_id">Ditujukan Kepada Bidang:</label>
                        <select name="bidang_tujuan_id" id="bidang_tujuan_id" class="form-control custom-select" required>
                            <option value="" disabled {{ old('bidang_tujuan_id') ? '' : 'selected' }}>-- Pilih Bidang Tujuan --</option>
                            @foreach ($allBidang as $bidang)
                                <option value="{{ $bidang->id }}" {{ old('bidang_tujuan_id') == $bidang->id ? 'selected' : '' }}>
                                    {{ $bidang->nama_bidang }}
                                </option>
                            @endforeach
                        </select>
                        <div id="selectedBidang" style="margin-top:10px; font-weight:bold;"></div>
                    </div>

                    {{-- Upload Surat --}}
                    <div class="form-group file-group">
                        <label for="upload_surat">File Dokumen (.pdf):</label>
                        <input type="file" name="upload_surat" id="upload_surat" class="form-control-file @error('upload_surat') is-invalid @enderror" accept=".pdf" required> 
                        <small class="form-text text-muted">Hanya format .pdf yang diizinkan (Maks. 5MB).</small>
                        @error('upload_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-3 btn-hijau">Unggah</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Warna Hijau Toska Utama (Sesuai tema Admin yang umum) */
    :root {
        --hijau-primer: #00A896; /* Hijau Toska */
        --hijau-hover: #008f80;
        --hijau-terang: rgba(0, 168, 150, 0.05);
        --hijau-lebih-terang: rgba(0, 168, 150, 0.1);
        --text-color: #333;
    }

    .upload-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25); 
        padding: 50px; 
        background-color: #ffffff;
    }

    .custom-select {
        color: #333 !important;
        background-color: #fff !important;
    }

    .custom-select option[value=""] {
        color: #888;
    }

    h1 {
        color: var(--hijau-primer); /* Judul warna hijau */
        font-weight: 900; 
        margin-bottom: 5px;
        font-size: 2.5rem; 
        border-bottom: 5px solid var(--hijau-primer); 
        padding-bottom: 20px; 
        letter-spacing: -1.2px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.08);
    }
    

    .card p.text-muted {
        font-size: 1.1rem;
        margin-bottom: 30px; 
        color: #555;
    }

    /* Input Styling */
    .form-group {
        margin-bottom: 2rem; 
    }
    .form-control, .custom-select {
        border-radius: 12px; 
        border: 1px solid #ccc;
        padding: 16px 20px; 
        transition: border-color 0.3s, box-shadow 0.3s;
        background-color: #fafafa;
        font-size: 1rem;
    }

    .form-control:focus, .custom-select:focus {
        border-color: var(--hijau-primer); /* Fokus warna hijau */
        box-shadow: 0 0 0 0.3rem rgba(0, 168, 150, 0.35); 
    }


    .btn-primary.btn-ungu { /* Nama kelas CSS diganti di sini */
        background-color: var(--hijau-primer);
        border-color: var(--hijau-primer);
        padding: 18px 45px; 
        font-size: 1.3rem;
        font-weight: 800;
        border-radius: 15px;
        transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
    }

    .btn-primary.btn-ungu:hover {
        background-color: var(--hijau-hover);
        border-color: var(--hijau-hover);
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(0, 168, 150, 0.5); /* Bayangan hover warna hijau */
    }
    
    /* Style untuk form-group upload file (Drop Zone Look) */
    .file-group {
        border: 4px dashed var(--hijau-hover); /* Border putus-putus warna hijau */
        background-color: var(--hijau-terang); 
        padding: 50px; 
        border-radius: 20px;
        margin-top: 40px;
        margin-bottom: 40px;
        transition: all 0.3s ease-in-out;
        text-align: center;
    }

    .file-group:hover {
        background-color: var(--hijau-lebih-terang);
        border-color: var(--hijau-primer);
    }
    
    .form-control-file {
        width: 80%;
        margin: 0 auto;
        padding: 15px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background-color: #ffffff;
        cursor: pointer;
        font-size: 1rem;
    }

    .form-group label {
        font-weight: 800; 
        color: var(--text-color);
        margin-bottom: 12px;
        display: block; 
        text-align: left;
    }
    select.custom-select[data-selected]:not([data-selected=""]) {
        color: #000; /* teks jadi hitam */
    }

    /* Responsivitas dasar */
    @media (max-width: 768px) {
        .col-md-8 {
            padding: 0 15px;
        }
        .upload-card {
            padding: 25px;
        }
        h1 {
            font-size: 1.8rem;
        }
        .btn-primary.btn-ungu {
            padding: 12px 25px;
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const bidangSelect = document.getElementById("bidang_tujuan_id");

    bidangSelect.addEventListener("change", function () {
        // Pastikan option yang dipilih langsung tampil di dropdown
        bidangSelect.options[bidangSelect.selectedIndex].setAttribute("selected", true);
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const bidangSelect = document.getElementById("bidang_tujuan_id");
    const selectedBidang = document.getElementById("selectedBidang");

    bidangSelect.addEventListener("change", function () {
        selectedBidang.textContent = "Bidang yang dipilih: " + bidangSelect.options[bidangSelect.selectedIndex].text;
    });
});
</script>
@endpush
