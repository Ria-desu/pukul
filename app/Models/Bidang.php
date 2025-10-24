<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;
    
    protected $table = 'bidang'; // Ganti jika nama tabel berbeda
    protected $fillable = ['nama_bidang']; // Ganti dengan kolom yang sesuai
}

