@extends('layouts.admin') 

@section('content')
<div class="container-fluid dashboard-container">
    {{-- Bagian Card Statistik --}}
    <div class="row justify-content-center">
        <div class="col-md-2">
            <div class="report-card">
                <h2 class="card-title-float">Total Surat</h2>
                <p>{{ $totalSurat }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="report-card">
                <h2 class="card-title-float">Surat Masuk</h2>
                <p>{{ $totalMasuk }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="report-card">
                <h2 class="card-title-float">Revisi</h2>
                <p>{{ $totalRevisi }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="report-card">
                <h2 class="card-title-float">Tervalidasi</h2>
                <p>{{ $totalValidasi }}</p>
            </div>
        </div>
        
    </div>

    {{-- BARU: FORM SEARCH DAN FILTER --}}
    <div class="row mt-4 justify-content-center">
        <div class="col-md-12">
            <div class="report-card p-4">
                <form action="{{ route('admin.dashboard') }}" method="GET" class="form-row align-items-center">
                    
                    {{-- Input Pencarian --}}
                    <div class="col-md-4 mb-2">
                        <label class="sr-only" for="search">Cari Dokumen</label>
                        <input type="text" name="search" class="form-control" id="search" placeholder="Cari Pengirim, Perihal, atau No. Surat" value="{{ request('search') }}">
                    </div>

                    {{-- Filter Status --}}
                    <div class="col-md-3 mb-2">
                        <select name="status" class="custom-select" id="status">
                            <option value="Semua" {{ request('status') == 'Semua' ? 'selected' : '' }}>Filter Berdasarkan Status</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Revisi" {{ request('status') == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="Tervalidasi" {{ request('status') == 'Tervalidasi' ? 'selected' : '' }}>Tervalidasi</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    {{-- Filter Bidang --}}
                    <div class="col-md-3 mb-2">
                        <select name="bidang" class="custom-select" id="bidang">
                            <option value="Semua" {{ request('bidang') == 'Semua' ? 'selected' : '' }}>Filter Berdasarkan Bidang</option>
                            @foreach ($allBidang as $bidang)
                                <option value="{{ $bidang }}" {{ request('bidang') == $bidang ? 'selected' : '' }}>{{ $bidang }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Submit dan Reset --}}
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-info btn-block">Filter</button>
                        @if (request('search') || request('status') || request('bidang'))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-block mt-2">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- AKHIR FORM SEARCH DAN FILTER --}}

    {{-- Bagian Tabel Daftar Surat --}}
    <div class="row mt-4 justify-content-center">
        <div class="col-md-12">
            <div class="report-card">
                <h2>Daftar Surat Masuk</h2>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Pengirim / Bidang</th> <!-- KOLOM DIGABUNG -->
                            <th>Perihal</th>
                            <th>Tujuan Surat</th>
                            <th>Tanggal Diajukan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($dokumens->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada surat masuk saat ini.</td> <!-- COLSPAN DIUBAH MENJADI 7 -->
                            </tr>
                        @else
                            @foreach($dokumens as $dokumen)
                            <tr>
                                {{-- Nomor Surat: Tampilkan nomor atau '-' --}}
                                <td class="text-center">
                                    @if($dokumen->no_surat)
                                        <span class="badge badge-success">{{ $dokumen->no_surat }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                
                                {{-- KOLOM PENGIRIM DAN BIDANG DIGABUNG --}}
                                <td>
                                    <strong>{{ $dokumen->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $dokumen->bidang_pekerja }}</small>
                                </td>
                                {{-- Kolom Bidang LAMA DIHAPUS --}}
                                
                                <td>{{ $dokumen->perihal }}</td>
                                <td>{{ $dokumen->tujuan_surat }}</td>
                                <td>{{ $dokumen->created_at->format('d/m/Y') }}</td>
                                
                                <td>
                                    @if($dokumen->status == 'Pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($dokumen->status == 'Revisi')
                                        <span class="badge badge-danger">Revisi</span>
                                    @elseif($dokumen->status == 'Tervalidasi')
                                        <span class="badge badge-success">Tervalidasi</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $dokumen->status }}</span>
                                    @endif
                                </td>
                                
                                <td>
                                    <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}" class="btn btn-sm btn-primary" target="_blank">Lihat</a>
                                    
                                    {{-- Tombol Aksi (Validasi/Revisi) hanya muncul jika Pending/Revisi --}}
                                    @if($dokumen->status === 'Pending' || $dokumen->status === 'Revisi')
                                        <form action="{{ route('admin.dokumen.validasi', $dokumen->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.dokumen.revisi', $dokumen->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-warning">Revisi</button>
                                        </form>
                                        {{-- PERBAIKAN: Menggunakan $dokumen->id --}}
                                        <form action="{{ route('admin.dokumen.destroy', $dokumen->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini? Aksi ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>
    .dashboard-container {
        padding: 20px;
        background-color: aliceblue;
    }
    .report-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
    }
    .report-card p {
        font-size: 14px;
        font-weight: bold;
        margin: 0;
        color: #555;
        text-align: center;
        padding-top: 30px; /* Jarak agar konten tidak tertutup judul */
    }

    .report-card.card-with-title {
        padding-top: 40px; /* Tambahkan padding agar konten tidak tertutup judul */
        overflow: visible; /* Penting agar judul tidak terpotong */
    }

    .badge {
        font-size: 0.8rem;
    }

    /* CSS tambahan untuk efek timbul */
    .card-title-float {
        position: absolute;
        top: -15px; /* Sesuaikan posisi vertikal */
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        background-color: #6da1a4ff;
        color: white;
        text-align: center;
        padding: 8px 12px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        font-size: 1.25rem;
        white-space: nowrap; /* Mencegah teks terpotong */
    }

</style>
@endpush
