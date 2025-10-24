<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
// Ganti impor model dari PengajuanSurat ke SuratMasuk
use App\Models\SuratMasuk; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Digunakan untuk mendapatkan ID pengguna yang sedang login

class SuratController extends Controller
{
    /**
     * Menyimpan data surat masuk yang diajukan oleh pengguna.
     */
    public function store(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'perihal' => 'required|string|max:255',
            'tujuan_surat' => 'required|string|max:255',
            // Pastikan Anda mengirim 'bidang_id' dari form, karena ini dibutuhkan di model
            'bidang_id' => 'required|integer|exists:bidangs,id', 
            'upload_surat' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // 2. Simpan file yang diunggah
        // Simpan file ke direktori 'storage/app/public/surat_uploads'
        $path = $request->file('upload_surat')->store('surat_uploads', 'public');

        // 3. Buat entri baru di database menggunakan model SuratMasuk
        // Perhatikan penyesuaian nama kolom agar cocok dengan $fillable di SuratMasuk.php
        $surat = SuratMasuk::create([
            'perihal'       => $request->perihal,
            'tujuan_surat'  => $request->tujuan_surat,
            'bidang_id'     => $request->bidang_id, // Wajib diisi (asumsi dikirim dari form)
            'file_path'     => $path, // Diganti dari 'file_surat' menjadi 'file_path'
            'pengirim_id'   => Auth::id(), // Mengambil ID pengguna yang sedang login
            'status'        => 'Pending', // Diganti dari 'status_validasi' menjadi 'status'
            'waktu_diterima'=> now(), // Mengambil waktu saat ini (sesuai dengan $casts di model)
        ]);

        return redirect()->back()->with('success', 'Pengajuan surat berhasil dikirim!');
    }
}
