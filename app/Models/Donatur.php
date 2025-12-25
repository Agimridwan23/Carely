<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'pesan',
        'total_donasi',
        'tipe_bayar',
    ];

    // ===== TAMBAHKAN INI =====

    // Relasi ke tabel donasis
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }

    // Helper: hitung total donasi real-time
    public function getTotalDonasiRealAttribute()
    {
        return $this->donasis()->where('status', 'success')->sum('jumlah');
    }
}
