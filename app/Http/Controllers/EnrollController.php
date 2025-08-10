<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kursus;

class EnrollController extends Controller
{
    /**
     * Proses user bergabung ke kursus
     */
    public function enrollUser($kursusId)
    {
        // Ambil user yang sedang login
        $user = auth()->user();

        // Pastikan kursus ada
        $kursus = Kursus::findOrFail($kursusId);

        // Simpan ke pivot enrollments, isi kolom joined_at
        $user->kursus()->syncWithoutDetaching([
            $kursus->id => ['joined_at' => now()]
        ]);

        return back()->with('success', 'Berhasil bergabung ke kursus.');
    }
}
