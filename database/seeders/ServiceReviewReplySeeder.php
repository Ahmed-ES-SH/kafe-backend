<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServicePurchase;
use App\Models\ServiceReview;
use App\Models\ServiceReviewReply;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceReviewReplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // جلب كل التقييمات
        $reviews = ServiceReview::all();

        foreach ($reviews as $review) {
            // التأكد من عدم وجود رد مسبق
            if (ServiceReviewReply::where('review_id', $review->id)->exists()) {
                continue;
            }

            // الحصول على عملية الشراء المرتبطة
            $purchase = ServicePurchase::find($review->purchase_id);
            if (!$purchase) continue;

            // الحصول على الخدمة
            $service = Service::find($purchase->service_id);
            if (!$service) continue;

            // إنشاء الرد
            ServiceReviewReply::create([
                'content'     => 'Thank you for your feedback!',
                'service_id'  => $service->id,
                'provider_id' => $service->user_id ?? $purchase->seller_id, // حسب البنية عندك
                'purchase_id' => $purchase->id,
                'review_id'   => $review->id,
            ]);
        }
    }
}
