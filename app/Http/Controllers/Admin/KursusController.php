<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kursus;
use Illuminate\Http\Request;

class KursusController extends Controller
{
    public function index()
    {
        $kursus = Kursus::orderBy('created_at', 'desc')->get();
        return view('admin.kursus.index', compact('kursus'));
    }

    public function create()
    {
        return view('admin.kursus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255|unique:kursus,judul',
            'kategori' => 'nullable|string|max:100',
            'durasi'   => 'nullable|string|max:50',
            'harga'    => 'required',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        // 🧠 Bersihkan titik pada harga: '70.000' → 70000
        $harga = str_replace('.', '', $request->harga);

        Kursus::create([
            'judul'    => $request->judul,
            'kategori' => $request->kategori,
            'durasi'   => $request->durasi,
            'harga'    => $harga,
            'status'   => $request->status,
        ]);

        return redirect()->route('admin.kursus.index')
                         ->with('success', 'Kursus berhasil ditambahkan!');
    }

    public function edit(Kursus $kursus)
    {
        return view('admin.kursus.edit', compact('kursus'));
    }

    public function update(Request $request, Kursus $kursus)
    {
        $request->validate([
            'judul'    => 'required|string|max:255|unique:kursus,judul,' . $kursus->id,
            'kategori' => 'nullable|string|max:100',
            'durasi'   => 'nullable|string|max:50',
            'harga'    => 'required',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        // 🧠 Hilangkan titik dari input harga agar bisa disimpan sebagai integer
        $harga = str_replace('.', '', $request->harga);

        $kursus->update([
            'judul'    => $request->judul,
            'kategori' => $request->kategori,
            'durasi'   => $request->durasi,
            'harga'    => $harga,
            'status'   => $request->status,
        ]);

        return redirect()->route('admin.kursus.index')
                         ->with('success', 'Kursus berhasil diperbarui!');
    }

    public function destroy(Kursus $kursus)
    {
        try {
            $judul = $kursus->judul;
            $kursus->delete();

            return response()->json([
                'success' => true,
                'message' => "Kursus '$judul' berhasil dihapus."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus kursus.'
            ], 500);
        }
    }
}
