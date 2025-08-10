<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh insert data default
        \DB::table('settings')->insert([
            'site_name' => 'LMS E-Course',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
