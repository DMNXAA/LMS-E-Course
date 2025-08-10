<?php
// app/Http/Controllers/Admin/TransaksiController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        // Dummy data sementara (bisa diganti ambil dari DB)
        $transaksis = [
            ['kode' => 'TRX001', 'nama' => 'Pembelian Kursus UI/UX', 'metode' => 'Transfer Bank', 'status' => 'Berhasil'],
            ['kode' => 'TRX002', 'nama' => 'Upgrade Premium', 'metode' => 'E-Wallet', 'status' => 'Pending'],
        ];

        return view('admin.transactions.index', compact('transaksis'));
    }
}
