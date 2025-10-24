@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">
    <div class="row mb-3">
        <div class="col-md-10 mx-auto">
        <a href="{{ route('admin.upload.form') }}" class="btn btn-success mb-3 shadow">
        + Unggah Surat Masuk Baru
        </a>
        </div>
        </div>
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card p-4 shadow">
                <h1>Daftar Surat Masuk Eksternal</h1>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table class="table table-bordered table-striped table-hover mt-4">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Perihal Dokumen</th>
                            <th>Pengirim (Tujuan Surat)</th>
                            <th>Bidang Penerima</th>
                            <th>Waktu Diterima</th>
                            <th class="text-center">Aksi Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suratMasukList as $surat)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $surat->perihal }}</strong></td>
                                <td>{{ $surat->tujuan_surat }}</td>
                                <td>
                                    <span class="badge">{{ $surat->bidang->nama_bidang ?? 'Tidak Ditentukan' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $surat->created_at?->format('d-m-Y H:i:s') ?? 'Tanggal Tidak Valid' }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="aksi-btn-group">
                                        @if($surat->docx_filepath)
                                            <a href="{{ route('admin.suratmasuk.view', $surat->id) }}" class="btn btn-sm btn-primary" target="_blank" title="Buka dan pratinjau file PDF di tab baru.">
                                                <i class="bi bi-eye"></i> Lihat
                                            </a>
                                            <a href="{{ route('admin.suratmasuk.download', $surat->id) }}" class="btn btn-sm btn-info" title="Unduh file ke perangkat lokal Anda.">
                                                <i class="bi bi-download"></i> Unduh
                                            </a>
                                        @else
                                            <span class="text-danger">File Hilang</span>
                                        @endif
                                        <form action="{{ route('admin.suratmasuk.destroy', $surat->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini? Aksi ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="lead text-muted mb-0">Saat ini belum ada data surat masuk eksternal yang tercatat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .aksi-btn-group {
        display: flex;
        flex-direction: row;
        gap: 0.5rem;
        justify-content: center;
        align-items: center;
    }
    .aksi-btn-group .btn {
        min-width: 80px;
        font-size: 0.95rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.07);
        transition: transform 0.1s;
    }
    .aksi-btn-group .btn:active {
        transform: scale(0.97);
    }
</style>
@endpush