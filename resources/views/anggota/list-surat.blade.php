@extends('layouts.anggota')

@section('content')
<div class="main-content">
    <h2>Daftar Surat</h2>
    <p>Berikut ini adalah semua surat yang telah Anda unggah.</p>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Nomor Surat</th>
                <th>Judul</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($surats->isEmpty())
                <tr>
                    <td colspan="4" class="text-center">Belum ada surat yang diunggah.</td>
                </tr>
            @else
                @foreach ($surats as $surat)
                    <tr>
                        <td>{{ $surat->nomor_surat }}</td>
                        <td>{{ $surat->judul }}</td>
                        <td>{{ $surat->status }}</td>
                        <td>
                            {{-- Link untuk melihat/mengunduh file --}}
                            <a href="{{ asset('storage/' . str_replace('public/', '', $surat->file_path)) }}" class="btn btn-primary btn-sm" target="_blank">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
@endsection