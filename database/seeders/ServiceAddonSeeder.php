<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceAddonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // أمثلة لإضافات منطقية
        $addons = [
            [
                'title' => 'Extra Fast Delivery',
                'description' => 'Get your service delivered 24 hours earlier.',
                'price' => 20,
                'extra_days' => 1, // تقليل وقت التسليم
            ],
            [
                'title' => 'Additional Revision',
                'description' => 'Request one more revision after delivery.',
                'price' => 10,
                'extra_days' => 2,
            ],
            [
                'title' => 'Premium Support',
                'description' => 'Get priority support and faster responses.',
                'price' => 15,
                'extra_days' => 5,
            ],
            [
                'title' => 'Extended Delivery Time',
                'description' => 'Need more time? Extend delivery by 2 days.',
                'price' => 5,
                'extra_days' => 2,
            ],
            [
                'title' => 'Source Files',
                'description' => 'Receive the editable source files with your delivery.',
                'price' => 25,
                'extra_days' => 1,
            ],
        ];

        $services = Service::all();

        foreach ($services as $service) {
            foreach ($addons as $addon) {
                DB::table('service_addons')->insert([
                    'title' => $addon['title'],
                    'description' => $addon['description'],
                    'price' => $addon['price'],
                    'extra_days' => $addon['extra_days'],
                    'service_id' => $service->id, // ربط الإضافة بالخدمة
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
