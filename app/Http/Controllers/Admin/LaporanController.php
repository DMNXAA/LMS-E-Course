<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kursus;

class LaporanController extends Controller
{
    /**
     * Ambil semua kursus dengan jumlah user yang mengikuti.
     * Method ini dipakai oleh halaman laporan dan duplikat.
     */
    private function getKursusWithUserCount()
    {
        return Kursus::withCount('users')->get();
    }

    /**
     * Halaman laporan utama (/admin/laporan)
     */
    public function index()
    {
        $kursus = $this->getKursusWithUserCount();
        return view('admin.laporan.index', compact('kursus'));
    }

    /**
     * Halaman laporan duplikat (/admin/reports)
     * Pakai data yang sama seperti index()
     */
    public function laporanDuplikat()
    {
        $kursus = $this->getKursusWithUserCount();
        return view('admin.reports.index', compact('kursus'));
    }
}
