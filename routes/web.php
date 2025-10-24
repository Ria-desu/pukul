<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisteredUserController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Grup rute yang memerlukan otentikasi (login)
Route::middleware(['auth'])->group(function () {
    // Rute default dari Laravel Breeze
    Route::get('/dashboard', function () {
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        } 
        return redirect()->route('anggota.dashang');
    })->name('dashboard');

    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk admin
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Rute untuk dokumen (Model Dokumen)
        Route::get('/dokumen/{dokumen}/lihat', [AdminController::class, 'lihatDokumen'])->name('admin.dokumen.lihat');
        Route::put('/dokumen/{dokumen}/validasi', [AdminController::class, 'validasi'])->name('admin.dokumen.validasi');
        Route::put('/dokumen/{dokumen}/revisi', [AdminController::class, 'revisi'])->name('admin.dokumen.revisi');
        
        // RUTE PENDAFTARAN ADMIN BARU
        Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

        // RUTE UNGGAH SURAT EKSTERNAL (Surat Masuk)
        Route::get('/unggah-surat', [AdminController::class, 'showUploadSuratForm'])->name('admin.upload.form');
        Route::post('/unggah-surat', [AdminController::class, 'storeExternalSurat'])->name('admin.upload.store');

        // RUTE DAFTAR SURAT MASUK (Surat Masuk)
        Route::get('/daftar-surat-masuk', [AdminController::class, 'daftarSuratMasuk'])->name('admin.daftar_surat_masuk');

        // === RUTE BARU UNTUK LIHAT & UNDUH SURAT MASUK ===
        Route::get('/suratmasuk/{suratMasuk}/lihat', [AdminController::class, 'viewSuratMasuk'])
             ->name('admin.suratmasuk.view');

        Route::get('/suratmasuk/{suratMasuk}/download', [AdminController::class, 'downloadSuratMasuk'])
             ->name('admin.suratmasuk.download');
        // ===============================================

        Route::get('/suratmasuk/{suratMasuk}/lihat', [AdminController::class, 'viewSuratMasuk'])->name('admin.suratmasuk.view');
        Route::get('/suratmasuk/{suratMasuk}/download', [AdminController::class, 'downloadSuratMasuk'])->name('admin.suratmasuk.download');
        // Tambahkan rute berikut di bagian rute admin
        Route::delete('/suratmasuk/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.suratmasuk.destroy'); 

    // Rute hapus dokumen dari tabel Dokumen
    Route::delete('/dokumen/destroy/{id}', [AdminController::class, 'destroyDokumen'])->name('admin.dokumen.destroy');
    });

    // Rute untuk anggota
    Route::prefix('anggota')->group(function () {
        Route::get('/form-upload', [AnggotaController::class, 'showUploadForm'])->name('anggota.form_upload');
        Route::post('/form-upload', [AnggotaController::class, 'store'])->name('anggota.form_upload.store');
        Route::get('/dashang', [AnggotaController::class, 'dashang'])->name('anggota.dashang');
        Route::get('/surat-saya', [AnggotaController::class, 'mySurats'])->name('anggota.surat-saya');
        Route::post('/revisi/{dokumen}', [AnggotaController::class, 'storeRevisi'])->name('anggota.store_revisi');
    });
    
});

require __DIR__.'/auth.php';
