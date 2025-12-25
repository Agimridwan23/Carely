<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Campaign extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'target_donasi',
        'terkumpul',
        'thumbnail',
        'status',
    ];

    protected $attributes = [
        'terkumpul' => 0,
        'status' => 'active',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getUrlAttribute()
    {
        return url('/campaign/' . $this->slug);
    }

    // ===== TAMBAHKAN INI =====

    // Relasi ke tabel donasis
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }

    // Helper: hitung total terkumpul real-time dari transaksi
    public function getTotalTerkumpulRealAttribute()
    {
        return $this->donasis()->where('status', 'success')->sum('jumlah');
    }

    // Helper: hitung jumlah donatur unik
    public function getTotalDonaturAttribute()
    {
        return $this->donasis()
            ->where('status', 'success')
            ->distinct('donatur_id')
            ->count('donatur_id');
    }
}
