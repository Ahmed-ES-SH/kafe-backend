<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // احضر كل المستخدمين اللي نوع حسابهم provider
        $providers = User::where('account_type', 'provider')->get();

        foreach ($providers as $provider) {
            Wallet::updateOrCreate(
                ['user_id' => $provider->id], // لو موجود يحدث، لو مش موجود ينشئ
                [
                    'available_balance' => fake()->randomFloat(2, 0, 1000), // رصيد عشوائي
                    'pending_balance'   => fake()->randomFloat(2, 0, 500),  // رصيد معلق عشوائي
                ]
            );
        }
    }
}
