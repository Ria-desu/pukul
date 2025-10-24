@extends('layouts.anggota')

@section('content')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-12"> {{-- Lebarkan kolom agar tabel lebih luas --}}
            <div class="card p-4 shadow">
                <h1>Daftar Surat Masuk Eksternal</h1>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive"> {{-- Tambahkan wrapper responsive untuk tabel --}}
                    <table class="table table-bordered table-striped table-hover mt-4">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 25%;">Perihal Dokumen</th>
                                <th style="width: 20%;">Pengirim (Tujuan Surat)</th> {{-- Ubah nama kolom agar lebih jelas --}}
                                <th style="width: 15%;">Bidang Penerima</th>
                                <th style="width: 15%;">Waktu Diterima</th>
                                <th class="text-center" style="width: 20%;">Aksi Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratMasukList as $surat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $surat->perihal }}</strong>
                                    </td>
                                    {{-- Mengubah kolom Tujuan Surat menjadi Pengirim --}}
                                    <td>
                                        <i class="bi bi-person-fill"></i> {{ $surat->tujuan_surat }}
                                    </td>
                                    <td>
                                        <span class="badge bg-success text-white">{{ $surat->bidang->nama_bidang ?? 'Tidak Ditentukan' }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-clock"></i> {{ $surat->created_at?->format('d/m/Y') ?? '-' }}<br>
                                        <small class="text-muted">{{ $surat->created_at?->format('H:i:s') ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="aksi-btn-group">
                                            {{-- TOMBOL BALAS BARU --}}
                                            <button type="button" class="btn btn-sm btn-success btn-balas" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#replyModal"
                                                data-surat-id="{{ $surat->id }}"
                                                data-perihal="{{ $surat->perihal }}"
                                                data-pengirim="{{ $surat->tujuan_surat }}"
                                                title="Balas surat ini dengan surat keluar.">
                                                <i class="bi bi-reply"></i> Balas
                                            </button>
                                            {{-- END TOMBOL BALAS BARU --}}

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
</div>

{{-- MODAL SURAT BALASAN (Tidak ada perubahan, isinya sudah benar) --}}
<div class="modal fade" id="replyModal" tabindex="-1" aria-labelledby="replyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="replyModalLabel">Formulir Surat Balasan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="replyForm" action="{{ route('anggota.reply.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- Hidden input untuk ID surat yang dibalas --}}
                    <input type="hidden" name="surat_masuk_id" id="surat_masuk_id_input">

                    <div class="mb-3">
                        <label for="perihal_surat_masuk" class="form-label">Perihal Surat Masuk Awal:</label>
                        <input type="text" id="perihal_surat_masuk" class="form-control" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="penerima_surat_balasan" class="form-label">Tujuan Balasan (Penerima Asal):</label>
                        <input type="text" id="penerima_surat_balasan" name="penerima_surat" class="form-control" readonly required>
                        <small class="form-text text-muted">Secara otomatis ditujukan kepada pengirim surat awal.</small>
                    </div>

                    <div class="mb-3">
                        <label for="perihal_balasan" class="form-label">Perihal Surat Balasan:</label>
                        <input type="text" name="perihal" id="perihal_balasan" class="form-control" placeholder="Contoh: Balasan Surat Undangan" required>
                    </div>

                    <div class="mb-3">
                        <label for="upload_surat_balasan" class="form-label">File Surat Balasan (.pdf/docx):</label>
                        <input type="file" name="upload_surat" id="upload_surat_balasan" class="form-control" accept=".pdf,.docx" required> 
                        <small class="form-text text-muted">Unggah file surat balasan Anda (PDF atau DOCX).</small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Kirim Balasan</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- END MODAL --}}
@endsection

@push('styles')
<style>
    /* Styling tambahan untuk badge dan aksi group */
    .badge.bg-success {
        font-size: 0.85em;
        padding: 0.5em 0.8em;
    }
    
    .aksi-btn-group {
        display: flex;
        flex-direction: row;
        gap: 0.5rem;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap; 
    }
    .aksi-btn-group .btn {
        min-width: 80px;
        font-size: 0.85rem; /* Sedikit dikecilkan agar muat */
        box-shadow: 0 2px 6px rgba(0,0,0,0.07);
        transition: transform 0.1s;
    }
    .aksi-btn-group .btn-balas {
        background-color: #28a745; /* Hijau */
        border-color: #28a745;
        color: white;
    }
    .aksi-btn-group .btn-balas:hover {
        background-color: #1e7e34;
        border-color: #1c7430;
    }
    .aksi-btn-group .btn:active {
        transform: scale(0.97);
    }
    /* Mengatur lebar kolom agar tabel lebih proporsional */
    th {
        white-space: nowrap; /* Mencegah judul kolom terlalu pendek */
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Mendapatkan elemen modal
        var replyModal = document.getElementById('replyModal');
        
        // Menambahkan event listener saat modal ditampilkan
        replyModal.addEventListener('show.bs.modal', function (event) {
            // Tombol yang mengaktifkan modal
            var button = event.relatedTarget; 

            // Mengambil data dari atribut data-* tombol
            var suratId = button.getAttribute('data-surat-id');
            var perihal = button.getAttribute('data-perihal');
            var pengirim = button.getAttribute('data-pengirim'); 

            // Mengisi input di dalam modal dengan data yang diambil
            var modalSuratIdInput = replyModal.querySelector('#surat_masuk_id_input');
            var modalPerihalInput = replyModal.querySelector('#perihal_surat_masuk');
            var modalPenerimaInput = replyModal.querySelector('#penerima_surat_balasan');

            modalSuratIdInput.value = suratId;
            modalPerihalInput.value = perihal;
            modalPenerimaInput.value = pengirim; // Pengirim surat masuk menjadi Tujuan balasan
        });
    });
</script>
@endpush