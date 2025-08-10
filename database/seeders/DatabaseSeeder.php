<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kursus;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan seeder lain
        $this->call([
            SettingsSeeder::class,
            AdminSeeder::class,
        ]);

        // Buat atau update admin
        User::updateOrCreate(
    ['email' => 'admin@example.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('admin123'), // ganti sesuai yang kamu mau
        'role' => 'admin',
    ]
);

        // Data kursus dummy
        $kursusData = [
            [
                'judul' => 'Belajar Laravel Dasar',
                'kategori' => 'Web Development',
                'durasi' => '10 Jam',
                'harga' => 150000,
                'status' => 'aktif',
            ],
            [
                'judul' => 'Desain UI dengan Figma',
                'kategori' => 'Desain',
                'durasi' => '8 Jam',
                'harga' => 100000,
                'status' => 'aktif',
            ],
            [
                'judul' => 'JavaScript untuk Pemula',
                'kategori' => 'Pemrograman',
                'durasi' => '12 Jam',
                'harga' => 120000,
                'status' => 'aktif',
            ],
        ];

        foreach ($kursusData as $data) {
            Kursus::updateOrCreate(['judul' => $data['judul']], $data);
        }
    }
}
