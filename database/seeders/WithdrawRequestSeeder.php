<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WithdrawRequest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WithdrawRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ✅ الحصول على جميع المستخدمين من نوع provider
        $providers = User::where('account_type', 'provider')->pluck('id')->toArray();

        if (empty($providers)) {
            $this->command->warn('⚠️ لا يوجد مستخدمين من نوع provider في قاعدة البيانات.');
            return;
        }

        // ✅ إنشاء 30 طلب سحب
        for ($i = 0; $i < 30; $i++) {
            WithdrawRequest::create([
                'user_id'     => $providers[array_rand($providers)], // اختيار معرف عشوائي
                'amount'      => fake()->randomFloat(2, 50, 1000), // مبلغ عشوائي من 50 إلى 1000
                'status'      => fake()->randomElement(['pending', 'approved', 'rejected']),
                'bank_number' => fake()->bankAccountNumber,
                'note'        => fake()->optional()->sentence,
                'meta'        => json_encode([
                    'ip'       => fake()->ipv4,
                    'location' => fake()->city,
                ]),
            ]);
        }

        $this->command->info('✅ تم إنشاء 30 طلب سحب بنجاح.');
    }
}
