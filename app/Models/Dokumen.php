<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan jika ada relasi

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumen'; 
    
    // Kolom yang bisa diisi dari form atau update (Mass Assignment)
    protected $fillable = [
        'nama',                 // Dari Auth::user()->name
        'bidang_pekerja',       // Dari Auth::user()->bidang_pekerja
        'perihal',
        'tujuan_surat',
        'docx_filepath',
        'user_id',              // Kunci asing ke tabel users
        'status',
        'waktu_validasi',
        'no_surat',             // Untuk penomoran surat
        'catatan_revisi',       // Untuk fitur revisi
    ];

    // Kolom yang akan dikonversi otomatis
    protected $casts = [
        'waktu_validasi' => 'datetime', 
    ];
    
    /**
     * Relasi ke Model User (pengaju)
     */
    public function user(): BelongsTo
    {
        // Asumsi user_id merujuk ke id di tabel users
        return $this->belongsTo(User::class, 'user_id');
    }
}
