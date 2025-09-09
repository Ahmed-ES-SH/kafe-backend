<?php

namespace Database\Seeders;

use App\Models\ServicePurchase;
use App\Models\ServiceReview;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $purchases = ServicePurchase::with(['service', 'buyer'])->take(15)->get();
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('service_reviews')->truncate();

        foreach ($purchases as $purchase) {
            // تأكد ألا يكون هناك تقييم سابق
            if (ServiceReview::where('purchase_id', $purchase->id)->exists()) {
                continue;
            }

            ServiceReview::create([
                'content' => 'خدمة ممتازة وأنصح بها.',
                'rating' => rand(4, 5),
                'recommend_rating' => rand(4, 5),
                'service_quality_rating' => rand(4, 5),
                'communication_rating' => rand(4, 5),
                'interactions_number' => rand(0, 20),
                'user_id' => $purchase->buyer_id,
                'provider_id' => 2,
                // 'service_id' => $purchase->service_id,
                'service_id' => 1,
                'purchase_id' => $purchase->id,
            ]);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
