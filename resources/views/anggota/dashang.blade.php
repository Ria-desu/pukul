<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

@extends('layouts.anggota')

@section('content')
<div class="main-content">
    <div class="header">
        <h1>Aplikasi Pengajuan Nomor Surat</h1>
        <div class="user-info">
            {{-- Gunakan variabel $user dari controller --}}
            Halo, {{ $user->name }}!
        </div>
    </div>

    {{-- Card Statistik (Header) --}}
    <div class="cards">
        <div class="card">
            <h3>Total Surat</h3>
            <p>{{ $totalSurat }}</p> 
        </div>
        <div class="card">
            <h3>Revisi</h3>
            <p>{{ $suratRevisi }}</p>
        </div>
        <div class="card">
            <h3>Belum Tervalidasi</h3>
            <p>{{ $suratPending }}</p>
        </div>
        <div class="card">
            <h3>Surat Tervalidasi</h3>
            <p>{{ $suratTervalidasi }}</p>
        </div>
    </div>
    
    {{-- Tabel Riwayat Surat --}}
    <div class="row mt-4 justify-content-center">
        <div class="col-md-12">
            <div class="report-card">
                <h2>Tabel Surat</h2>
                <br>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Tujuan Surat</th>
                            <th>Tanggal Diajukan</th>
                            <th>Nomor Surat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($dokumens->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center">Belum ada pengajuan</td> 
                            </tr>
                        @else
                            @foreach($dokumens as $dokumen)
                            <tr class="{{ $dokumen->status == 'Revisi' ? 'table-danger' : ($dokumen->status == 'Pending' ? 'table-warning' : '') }}">
                                <td>{{ $dokumen->nama }}</td>
                                <td>{{ $dokumen->perihal }}</td>
                                <td>{{ $dokumen->tujuan_surat }}</td>
                                <td>{{ $dokumen->created_at->format('d/m/Y') }}</td>
                                
                                <td>
                                    <strong class="{{ $dokumen->no_surat ? 'text-success' : 'text-secondary' }}">
                                        {{ $dokumen->no_surat ?? '-' }}
                                    </strong>
                                </td>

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
                                    @if($dokumen->status == 'Tervalidasi')
                                        <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}" class="btn btn-sm btn-primary" target="_blank">Unduh</a>
                                    @elseif($dokumen->status == 'Revisi')
                                        <a href="{{ route('anggota.form_upload', ['dokumen_id' => $dokumen->id]) }}" class="btn btn-sm btn-danger">Upload Revisi</a>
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

<style>
    /* CSS Bawaan Anda */
    body {
        font-family: 'Montserrat', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f7f6;
    }
    .main-content {
        padding: 20px;
    }
    .header {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .header h1 {
        margin: 0;
        font-size: 14px;
        color: #333;
    }
    .cards {
        display: flex;
        gap: 20px;
    }
    .card {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        flex: 1;
        box-sizing: border-box;
    }
    .card h3 {
        margin-top: 0;
        color: #0c6a71;
    }
    .card p {
        font-size: 14px;
        font-weight: bold;
        margin: 0;
        color: #555;
    }
    .report-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 20px;
    }

    /* CSS Tambahan untuk Highlight Baris */
    .table-warning > td {
        background-color: #ffc107 !important; /* Warna kuning */
    }
</style>