<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UpdateAdminPasswordSeeder extends Seeder
{
    public function run(): void
    {
        // Update email & password admin pertama (misalnya ID = 1)
        User::where('id', 1)->update([
            'email' => 'admin@example.com',
            'password' => Hash::make('rahasia123') // Password: rahasia123
        ]);
    }
}
