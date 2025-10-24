<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    // Method untuk menampilkan form
    public function create()
    {
        return view('anggota.form_upload');
    }

    // Method untuk memproses data dari form
    public function store(Request $request)
    {
        // 1. Validasi data form
        $request->validate([
            'perihal' => 'required|string|max:255',
            'tujuan_surat' => 'required|string|max:255',
            'upload_surat' => 'required|file|mimes:docx|max:2048',
        ]);

        // 2. Unggah file .docx ke storage
        $filePath = $request->file('upload_surat')->store('dokumen', 'public');

        // 3. Simpan data ke database
        // Status awal adalah 'Pending' (sesuai default di migrasi)
        Dokumen::create([
            'perihal' => $request->perihal,
            'tujuan_surat' => $request->tujuan_surat,
            'nama' => Auth::user()->name,
            'bidang_pekerja' => Auth::user()->bidang_pekerja,
            'docx_filepath' => $filePath,
            'user_id' => Auth::id(),
            // Kolom 'no_surat' dan 'waktu_validasi' akan kosong (null)
            // Kolom 'status' akan otomatis 'Pending'
        ]);

        // 4. Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Pengajuan surat berhasil dikirim! Menunggu validasi admin.');
    }
}