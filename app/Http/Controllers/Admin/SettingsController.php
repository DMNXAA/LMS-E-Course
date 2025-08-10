<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            // Handle file upload
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $filename = $key . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('public/images', $filename);
                $value = Storage::url($path); // Simpan sebagai URL agar bisa dipakai langsung di web
            }

            // Handle checkbox (misalnya untuk toggle maintenance)
            if ($key === 'maintenance') {
                $value = $value === 'on' ? 'on' : 'off';
            }

            // Simpan atau perbarui setting
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
