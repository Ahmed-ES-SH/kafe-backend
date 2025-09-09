<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\serviceImage;
use App\Models\ServiceKeyword;
use App\Models\ServiceTechnology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        DB::table('services')->truncate();

        $relativePath = 'images/services';
        $fullPath = public_path($relativePath);

        $images = scandir($fullPath);
        $imagesArray = array_values(array_filter($images, function ($image) {
            return in_array(pathinfo($image, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        }));

        $usersIds = DB::table('users')->pluck('id')->toArray();
        $categoriesIds = DB::table('categories')->pluck('id')->toArray();
        $technologies_used_ids = DB::table('technologies_useds')->pluck('id')->toArray();
        $keywords = DB::table('keywords')->pluck('keyword')->toArray();

        $servicesData = [
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Professional logo design tailored for your business identity.',
                'price' => 50,
                'delivery_time' => 3,
                'status' => 'approved',
            ],
            [
                'title' => 'Social Media Marketing',
                'description' => 'Boost your online presence with targeted social media campaigns.',
                'price' => 120,
                'delivery_time' => 7,
                'status' => 'approved',
            ],
            [
                'title' => 'WordPress Website',
                'description' => 'Build a responsive and SEO-friendly WordPress website.',
                'price' => 300,
                'delivery_time' => 14,
                'status' => 'approved',
            ],
        ];

        foreach ($servicesData as $serviceData) {
            // نختار 3 صور عشوائية (بدون تكرار)
            $randomImages = collect($imagesArray)->random(3)->values();

            // الصورة الرئيسية (الأولى فقط)
            $mainImageUrl = env('BACK_END_URL') . '/' . $relativePath . '/' . $randomImages[0];


            $feeValues = [10, 20]; // أمثلة لرسوم ثابتة
            $feePercentages = [5, 10, 20]; // أمثلة لنسب مئوية

            $feeType = ['fixed', 'percentage'][array_rand(['fixed', 'percentage'])];

            if ($feeType === 'fixed') {
                $platformFee = $feeValues[array_rand($feeValues)];
            } else {
                $platformFee = $feePercentages[array_rand($feePercentages)];
            }

            $maxOrder = Service::max('order') ?? 0;

            // إنشاء الخدمة
            $service = Service::create([
                'title' => $serviceData['title'],
                'description' => $serviceData['description'],
                'price' => $serviceData['price'],
                'delivery_time' => $serviceData['delivery_time'],
                'status' => $serviceData['status'],
                'category_id' => $categoriesIds[array_rand($categoriesIds)],
                'user_id' => $usersIds[array_rand($usersIds)],
                'image' => $mainImageUrl,
                'rating' => rand(1, 5),
                'order' => $maxOrder + 1,
                'contact_fee' => 10,
                'platform_fee' => $platformFee,
                'platform_fee_type' => $feeType,
                'revisions_numbers' => rand(100, 200),
                'orders_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // إضافة الصور الثلاثة للعلاقة
            foreach ($randomImages as $imgName) {
                $imgUrl = env('BACK_END_URL') . '/' . $relativePath . '/' . $imgName;

                serviceImage::create([
                    'service_id' => $service->id,
                    'image' => $imgUrl,
                ]);
            }

            foreach ($randomImages as $imgName) {
                $randomTechnologyId = $technologies_used_ids[array_rand($technologies_used_ids)];

                ServiceTechnology::create([
                    'service_id' => $service->id,
                    'technology_id' => $randomTechnologyId,
                ]);
            }


            foreach ($randomImages as $imgName) {
                $keyword = $keywords[array_rand($keywords)];

                ServiceKeyword::create([
                    'service_id' => $service->id,
                    'keyword' => $keyword,
                ]);
            }
        }



        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
