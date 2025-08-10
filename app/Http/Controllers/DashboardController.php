<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kursus;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Data umum
        $totalUsers      = User::count();
        $totalKursus     = Kursus::count();
        $totalTransaksi  = Transaksi::count();
        $totalPendapatan = Transaksi::sum('jumlah'); // sesuaikan kolom

        // Data user yang sedang login
        $user            = Auth::user();
        $kursusDiikuti   = $user->kursus()->count(); // pivot table enrollments
        $transaksiUser   = $user->transaksi()->count();

        return view('dashboard', compact(
            'totalUsers', 'totalKursus', 'totalTransaksi', 'totalPendapatan',
            'user', 'kursusDiikuti', 'transaksiUser'
        ));
    }
}