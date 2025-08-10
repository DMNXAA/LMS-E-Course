<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicKursusController extends Controller
{
    public function index() {
        return view('kursus.list'); // Buat view kursus/list.blade.php nanti
    }

    public function show($id) {
        return view('kursus.show', ['id' => $id]);
    }

    public function enroll($id) {
        // Logic untuk enroll user ke kursus
        return redirect()->route('kursus.list')->with('success', 'Berhasil mendaftar!');
    }
}
