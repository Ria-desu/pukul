<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokumen</title>
    <!-- Pastikan Anda memuat Bootstrap atau aset lain di layout utama (admin.blade.php) -->
</head>
<body>

@extends('admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Kolom Kiri: Detail Surat -->
        <div class="col-md-8">
            <div class="card p-4 shadow">
                <h2>Detail Surat</h2>
                <hr>
                
                <dl class="row">
                    <dt class="col-sm-3">Pengirim:</dt>
                    <dd class="col-sm-9">{{ $dokumen->nama }}</dd>

                    <dt class="col-sm-3">Perihal:</dt>
                    <dd class="col-sm-9">{{ $dokumen->perihal }}</dd>

                    <dt class="col-sm-3">Tujuan Surat:</dt>
                    <dd class="col-sm-9">{{ $dokumen->tujuan_surat }}</dd>
                    
                    @if($dokumen->no_surat)
                    <dt class="col-sm-3 text-success">Nomor Surat:</dt>
                    <dd class="col-sm-9 text-success"><strong>{{ $dokumen->no_surat }}</strong></dd>
                    @endif

                    <dt class="col-sm-3">Tanggal Diajukan:</dt>
                    <dd class="col-sm-9">{{ $dokumen->created_at->format('d/m/Y H:i') }}</dd>
                    
                    <dt class="col-sm-3">Status:</dt>
                    <dd class="col-sm-9">
                        @if($dokumen->status == 'Pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($dokumen->status == 'Revisi')
                            <span class="badge badge-danger">Revisi</span>
                        @elseif($dokumen->status == 'Tervalidasi')
                            <span class="badge badge-success">Tervalidasi</span>
                        @else
                            <span class="badge badge-secondary">{{ $dokumen->status }}</span>
                        @endif
                    </dd>
                </dl>
                
                {{-- Tombol untuk MENDOWNLOAD file --}}
                <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}" class="btn btn-primary mt-3">
                    <i class="fas fa-download"></i> Unduh File Dokumen
                </a>
                
                {{-- Tambahkan area untuk menampilkan Catatan Revisi jika ada --}}
                @if($dokumen->status === 'Revisi' && $dokumen->catatan_revisi)
                <div class="alert alert-danger mt-3">
                    <strong>Catatan Revisi dari Admin:</strong> {{ $dokumen->catatan_revisi }}
                </div>
                @endif
                
            </div>
        </div>

        <!-- Kolom Kanan: Formulir Aksi (Revisi/Validasi Manual) -->
        <div class="col-md-4">
            <div class="card p-4 shadow">
                <h2>Formulir Revisi</h2>
                <hr>
                
                {{-- Formulir Revisi (Mengirim PUT Request ke Controller) --}}
                <form action="{{ route('admin.dokumen.revisi', $dokumen->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- Wajib untuk permintaan update -->
                    
                    <div class="form-group">
                        <label for="catatan_revisi">Catatan Revisi:</label>
                        {{-- Nama input harus sesuai dengan yang diterima controller --}}
                        <textarea name="catatan_revisi" id="catatan_revisi" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning btn-block">Ajukan Revisi</button>
                </form>

                <hr class="my-3">

                {{-- Tombol Validasi Manual (Opsional, jika ingin validasi dari halaman detail) --}}
                <form action="{{ route('admin.dokumen.validasi', $dokumen->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Anda yakin ingin memvalidasi dokumen ini? Nomor surat akan dibuat otomatis.');">
                        Validasi & Beri Nomor Surat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

</body>
</html>