<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Kursus;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $kursus = Kursus::first();

        Transaction::create([
            'kode' => 'TRX-' . strtoupper(uniqid()),
            'user_id' => $user->id,
            'kursus_id' => $kursus->id,
            'metode' => 'transfer',
            'status' => 'success'
        ]);
    }
}
