<?php

namespace Database\Seeders;

use App\Models\BalanceHistory;
use App\Models\BalanceModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        BalanceModel::create([
            'user_id' => 1,
            'amount' => 1000000 // 1 Juta
        ]);

        BalanceHistory::create([
            'user_id' => 1,
            'type' => 'debit',
            'amount' => 1000000,
            'description' => 'Top Up Awal',
            'reference_id' => 'TOPUP-001'
        ]);
    }
}
