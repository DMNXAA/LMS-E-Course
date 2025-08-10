<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kursus;

class KursusController extends Controller
{
    public function index()
    {
        $kursus = Kursus::where('status', 'aktif')->latest()->get();
        return view('user.kursus.index', compact('kursus'));
    }

    public function show(Kursus $kursus)
    {
        if ($kursus->status !== 'aktif') {
            abort(404);
        }

        return view('user.kursus.show', compact('kursus'));
    }
}
