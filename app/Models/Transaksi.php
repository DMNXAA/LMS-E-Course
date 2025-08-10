<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'user_id',
        'kode_transaksi',
        'jenis',
        'kursus_id',
        'jumlah',
        'metode_pembayaran',
        'status',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Kursus
    public function kursus()
    {
        return $this->belongsTo(Kursus::class);
    }
}
