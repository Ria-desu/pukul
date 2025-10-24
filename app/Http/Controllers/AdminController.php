<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SuratMasuk; 
use App\Models\Bidang; 
use App\Models\User;
use App\Models\Dokumen; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status');
        $bidangFilter = $request->input('bidang');

        $totalSurat     = Dokumen::count();
        $totalMasuk     = Dokumen::where('status', 'Pending')->count();
        $totalRevisi    = Dokumen::where('status', 'Revisi')->count();
        $totalValidasi  = Dokumen::where('status', 'Tervalidasi')->count();
        $totalSelesai   = Dokumen::where('status', 'Selesai')->count();

        $query = Dokumen::orderBy('created_at', 'desc');

        if ($statusFilter && $statusFilter !== 'Semua') {
            $query->where('status', $statusFilter);
        }

        if ($bidangFilter && $bidangFilter !== 'Semua') {
            $query->where('bidang_pekerja', $bidangFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('perihal', 'like', '%' . $search . '%')
                    ->orWhere('tujuan_surat', 'like', '%' . $search . '%')
                    ->orWhere('no_surat', 'like', '%' . $search . '%');
            });
        }

        $dokumens = $query->get();
        $allBidang = Bidang::pluck('nama_bidang')->toArray();

        return view('admin.dashboard', [
            'totalSurat'     => $totalSurat,
            'totalMasuk'     => $totalMasuk,
            'totalRevisi'    => $totalRevisi,
            'totalValidasi'  => $totalValidasi,
            'totalSelesai'   => $totalSelesai,
            'dokumens'       => $dokumens,
            'allBidang'      => $allBidang,
            'currentSearch'  => $search,
            'currentStatus'  => $statusFilter,
            'currentBidang'  => $bidangFilter,
        ]);
    }

    public function validasi(Dokumen $dokumen): RedirectResponse
    {
        $lastDokumen = Dokumen::whereNotNull('no_surat')
                             ->orderBy('no_surat', 'desc')
                             ->first();

        $lastNumber = $lastDokumen ? (int) $lastDokumen->no_surat : 0;
        $newNumber  = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        $dokumen->update([
            'status'          => 'Tervalidasi',
            'no_surat'        => $newNumber,
            'waktu_validasi'  => now(),
        ]);

        usleep(50000);

        return redirect()->back()->with('success', 'Surat berhasil divalidasi dan diberi nomor: ' . $newNumber);
    }

    public function lihatDokumen(Dokumen $dokumen)
    {
        $filePath = $dokumen->docx_filepath;

        if (Storage::disk('public')->exists($filePath)) {
            $suratPerihal = str_replace(' ', '_', $dokumen->perihal);

            $fileName = $dokumen->status === 'Tervalidasi' && $dokumen->no_surat
                ? 'TERVALIDASI_' . $suratPerihal . '_' . $dokumen->no_surat . '.docx'
                : $suratPerihal . '_' . $dokumen->id . '_DRAFT.docx';

            return Storage::disk('public')->download($filePath, $fileName);
        }

        return redirect()->back()->with('error', 'File tidak ditemukan di storage.');
    }

    public function revisi(Dokumen $dokumen): RedirectResponse
    {
        $dokumen->update(['status' => 'Revisi']);

        return redirect()->back()->with('warning', 'Surat berhasil ditandai REVISI. Anggota perlu mengunggah ulang.');
    }

    public function showUploadSuratForm(): View
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            abort(403, 'Akses hanya untuk admin');
        }
        
        $allBidang = Bidang::all();

        return view('admin.upload_surat', compact('allBidang'));
    }

    public function storeExternalSurat(Request $request): RedirectResponse
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            abort(403, 'Akses hanya untuk admin');
        }

        $validatedData = $request->validate([
            'perihal'          => ['required', 'string', 'max:255'],
            'tujuan_surat'     => ['required', 'string', 'max:255'],
            'bidang_tujuan_id' => ['required', 'exists:bidang,id'],
            'upload_surat'     => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $filePath = $validatedData['upload_surat']->store('surat-eksternal', 'public');

        SuratMasuk::create([
            'perihal'        => $validatedData['perihal'],
            'tujuan_surat'   => $validatedData['tujuan_surat'],
            'bidang_tujuan'  => $validatedData['bidang_tujuan_id'], // Menggunakan nama kolom DATABASE yang benar
            'docx_filepath'  => $filePath,
            'status'         => 'Selesai', 
            // Kolom pengirim_id dan waktu_diterima TIDAK dimasukkan karena tidak ada di tabel database.
        ]);

        return redirect()->back()->with('success', 'Surat eksternal berhasil diunggah dan disimpan.');
    }

    public function daftarSuratMasuk(): View
    {
        $suratMasukList = SuratMasuk::with('bidang')->orderByDesc('created_at')->get();
        return view('admin.daftar_surat_masuk', compact('suratMasukList'));
    }

    public function viewSuratMasuk(SuratMasuk $suratMasuk)
    {
        $filePath = $suratMasuk->docx_filepath;

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->response($filePath);
        }

        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }

    public function downloadSuratMasuk(SuratMasuk $suratMasuk)
    {
        $filePath = $suratMasuk->docx_filepath;

        if (Storage::disk('public')->exists($filePath)) {
            // Memberikan nama file yang lebih baik saat diunduh
            $fileName = $suratMasuk->perihal . '_' . $suratMasuk->id . '.pdf';
            return Storage::disk('public')->download($filePath, $fileName);
        }

        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }

    // Fungsi hapus dokumen dari tabel Dokumen
    public function destroyDokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        // Hapus file terkait jika ada
        if ($dokumen->docx_filepath) {
            Storage::delete($dokumen->docx_filepath);
        }
        $dokumen->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Dokumen berhasil dihapus.');
    }
    public function destroy($id)
    {
        // Cari surat berdasarkan ID
        $surat = SuratMasuk::findOrFail($id);

        // Hapus file terkait dari storage jika ada
        if ($surat->docx_filepath) {
            // Asumsi file tersimpan di storage: 'app/public/suratmasuk/...'
            // Pastikan path yang digunakan di sini sama dengan path saat menyimpan
            Storage::delete($surat->docx_filepath);
        }

        // Hapus data dari database
        $surat->delete();

        // PERBAIKAN UTAMA: Menggunakan nama rute yang benar: 'admin.daftar_surat_masuk'
        return redirect()->route('admin.daftar_surat_masuk')->with('success', 'Surat berhasil dihapus.');
    }

    


}
