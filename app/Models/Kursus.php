<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursus extends Model
{
    use HasFactory;

    // Nama tabel jika tidak mengikuti konvensi Laravel
    protected $table = 'kursus';

    // Field yang boleh diisi secara mass assignment
    protected $fillable = [
        'judul',
        'kategori',
        'durasi',
        'harga',
        'status',
    ];

    /**
     * Relasi: Kursus punya banyak Modul
     */
    public function moduls()
    {
        return $this->hasMany(Modul::class);
    }

    /**
     * Relasi: Kursus diikuti oleh banyak User melalui tabel enrollments
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments')
                    ->withPivot('joined_at') // ambil kolom joined_at dari pivot
                    ->withTimestamps();
    }

    /**
     * Cek status kursus aktif atau tidak
     */
    public function isAktif()
    {
        return $this->status === 'aktif';
    }
}
