<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class AnggotaController extends Controller
{
    /**
     * Menangani pengajuan surat baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi data dari form
        $request->validate([
            'perihal' => 'required|string|max:255',
            'tujuan_surat' => 'required|string|max:255',
            'upload_surat' => 'required|mimes:docx|max:5120', // Maks 5MB
        ]);

        $user = Auth::user();

        // 2. Simpan file DOCX
        $path = null;
        if ($request->hasFile('upload_surat')) {
            $file = $request->file('upload_surat');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = Storage::disk('public')->putFileAs('dokumen/surat', $file, $filename);
        }

        // 3. Simpan data ke database
        Dokumen::create([
            'perihal' => $request->perihal,
            'tujuan_surat' => $request->tujuan_surat,
            'docx_filepath' => $path,
            'user_id' => $user->id, 
            'nama' => $user->name,
            'bidang_pekerja' => $user->bidang_pekerja,
            'status' => 'Pending',
        ]);

        // 4. Redirect kembali ke halaman form dengan pesan sukses
        return redirect()->back()->with('success', 'Surat berhasil diajukan.');
    }

    /**
     * Menampilkan formulir upload.
     */
    public function showUploadForm()
    {
        return view('anggota.form_upload');
    }

    /**
     * Menampilkan dashboard anggota (dashang) dengan statistik dan riwayat.
     */
    public function dashang()
    {
        // Ambil data user yang sedang login
        $user = Auth::user(); 

        // Hitung statistik surat
        $baseQuery = Dokumen::where('user_id', $user->id);
        
        $totalSurat = $baseQuery->count();
        $suratPending = $baseQuery->where('status', 'Pending')->count();
        $suratTervalidasi = $baseQuery->where('status', 'Tervalidasi')->count();
        $suratRevisi = $baseQuery->where('status', 'Revisi')->count();

        // Ambil semua dokumen yang diajukan oleh user ini untuk tabel riwayat
        $dokumens = Dokumen::where('user_id', $user->id)
                           ->orderBy('created_at', 'desc')
                           ->get();

        // Kirim data ini ke view dashang.blade.php
        return view('anggota.dashang', [
            'user' => $user,
            'totalSurat' => $totalSurat,
            'suratPending' => $suratPending,
            'suratTervalidasi' => $suratTervalidasi,
            'suratRevisi' => $suratRevisi,
            'dokumens' => $dokumens,
        ]);
    }
    
    /**
     * Menyimpan file revisi, menghapus file lama, dan memperbarui dokumen.
     * Menggunakan Route Model Binding untuk mengambil instance Dokumen.
     */
    public function storeRevisi(Request $request, Dokumen $dokumen): RedirectResponse
    {
        // 1. Validasi file yang diunggah
        $request->validate([
            'upload_surat' => 'required|mimes:docx|max:5120',
        ]);

        // 2. Hapus file lama dari storage (jika ada)
        if ($dokumen->docx_filepath && Storage::disk('public')->exists($dokumen->docx_filepath)) {
            Storage::disk('public')->delete($dokumen->docx_filepath);
        }

        // 3. Simpan file baru
        $path = $request->file('upload_surat')->store('dokumen/surat', 'public');

        // 4. Perbarui data dokumen lama di database
        $dokumen->update([
            'docx_filepath' => $path, // Ganti path file lama dengan yang baru
            'status' => 'Pending',     // Ubah status kembali menjadi Pending
            // 'catatan_revisi' dihapus karena kolom ini belum ada di tabel 'dokumen'
        ]);

        return redirect()->route('anggota.dashang')->with('success', 'Dokumen revisi berhasil diunggah dan menggantikan file lama.');
    }
}