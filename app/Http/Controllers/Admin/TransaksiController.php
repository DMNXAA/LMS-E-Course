<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Tampilkan list semua transaksi dengan relasi user dan kursus
    public function index()
    {
        $transaksis = Transaksi::with('user', 'kursus')->orderBy('created_at', 'desc')->get();
        return view('admin.transactions.index', compact('transaksis'));
    }

    // Tampilkan detail transaksi tertentu
    public function show(Transaksi $transaksi)
    {
        // Eager load user dan kursus jika belum dimuat
        $transaksi->load('user', 'kursus');
        return view('admin.transactions.show', compact('transaksi'));
    }

    // Hapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus.']);
    }
}
