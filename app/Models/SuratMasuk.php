<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Bidang;
use App\Models\User; // Tetap diimpor karena digunakan oleh Dokumen lain, tapi relasinya dihapus.

class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk';
    
    protected $fillable = [
        'perihal',
        'tujuan_surat',
        'docx_filepath',
        'bidang_tujuan', 
    ];

    // PERBAIKAN: Menambahkan kolom 'created_at' ke $casts agar bisa diformat di View
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke model Bidang (untuk with('bidang')).
     */
    public function bidang(): BelongsTo
    {
        // Relasi menggunakan kunci asing 'bidang_tujuan'
        return $this->belongsTo(Bidang::class, 'bidang_tujuan');
    }

    // Relasi pengunggah() dihapus karena kolom 'pengirim_id' tidak ada di tabel database.
    // public function pengunggah(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'pengirim_id');
    // }
}
