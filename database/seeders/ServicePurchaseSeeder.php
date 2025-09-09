<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServicePurchase;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServicePurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = Service::with('owner')->get(); // تأكد أن كل خدمة لها seller
        $buyers = User::where('account_type', 'user')->get(); // أو حسب ما تعرف المشترين في مشروعك

        if ($services->isEmpty() || $buyers->isEmpty()) {
            $this->command->warn('⚠️ لا توجد خدمات أو مشترين. تأكد من وجود بيانات في جداول users و services.');
            return;
        }

        foreach ($services as $service) {
            // اختيار مشترين عشوائيًا لشراء هذه الخدمة
            $randomBuyers = $buyers->random(min(3, $buyers->count()));

            foreach ($randomBuyers as $buyer) {
                // منع شراء البائع لنفس خدمته
                if ($buyer->id === $service->seller_id) {
                    continue;
                }

                ServicePurchase::create([
                    'service_id' => $service->id,
                    'buyer_id' => $buyer->id,
                    'seller_id' => $service->user_id,
                    'status' => 'completed', // لإتاحة التقييم لاحقًا
                ]);
            }
        }
    }
}
