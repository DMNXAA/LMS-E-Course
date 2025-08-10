<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kursus;

class LaporanController extends Controller
{
    /**
     * Halaman laporan duplikat (/admin/reports)
     * Menampilkan semua kursus dengan jumlah user yang mengikuti.
     */
    public function laporanDuplikat()
    {
        // Ambil semua data kursus + jumlah user (peserta)
        $kursuses = Kursus::withCount('users')->get();

        // Kirim data ke view
        return view('admin.reports.index', compact('kursuses'));
    }
}
