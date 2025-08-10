<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'E-Course LMS'],
            ['key' => 'app_description', 'value' => 'Platform belajar online terbaik untuk mengembangkan skill digital Anda.'],
            ['key' => 'contact_email', 'value' => 'admin@ecourse.test'],
            ['key' => 'contact_phone', 'value' => '+62 812-3456-7890'],
            ['key' => 'contact_address', 'value' => 'Jl. Teknologi No. 99, Bandung, Indonesia'],
            ['key' => 'footer_text', 'value' => '© 2025 E-Course LMS. All rights reserved.'],
            ['key' => 'maintenance', 'value' => 'off'],
            ['key' => 'logo_url', 'value' => '/storage/images/logo.png'],
            ['key' => 'favicon_url', 'value' => '/storage/images/favicon.ico'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
