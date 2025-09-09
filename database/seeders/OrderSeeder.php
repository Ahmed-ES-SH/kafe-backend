<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        DB::table('orders')->truncate(); // Uncomment this if needed

        $path = 'images/orders'; // Folder inside public
        $fullPath = public_path($path);

        // Get images from public/images/orders
        $images = scandir($fullPath);
        $imagesArray = array_filter($images, function ($image) {
            return in_array(strtolower(pathinfo($image, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        });


        $usersIds = DB::table('users')->pluck('id')->toArray();
        $technologies_used_ids = DB::table('technologies_useds')->pluck('id')->toArray();
        $providerIds = DB::table('users')->where('account_type', 'provider')->pluck('id')->toArray();
        $keywords_ids = DB::table('keywords')->pluck('id')->toArray();
        $possibleProviders = [...$providerIds, null];
        $categoriesIds = DB::table('categories')->pluck('id')->toArray();
        $faker = Faker::create();

        $ordersData = [
            [
                'title' => 'طلب تصميم شعار',
                'description' => 'أحتاج إلى تصميم شعار احترافي يعكس هوية علامتي التجارية ويكون قابلاً للاستخدام على المواقع والمواد المطبوعة.',
                'location' => json_encode([
                    'address' => 'Chicago, IL',
                    'coordinates' => [
                        'lat' => 41.8781,
                        'lng' => -87.6298,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 100,
                'max_budget' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تطوير موقع إلكتروني',
                'description' => 'أريد تطوير موقع إلكتروني تجاري متكامل مع لوحة تحكم وإدارة المنتجات ونظام دفع آمن.',
                'location' => json_encode([
                    'address' => 'New York, NY',
                    'coordinates' => [
                        'lat' => 40.7128,
                        'lng' => -74.0060,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 1500,
                'max_budget' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'كتابة محتوى تسويقي',
                'description' => 'أحتاج كاتب محتوى متخصص لكتابة مقالات تسويقية وإعلانات مبدعة لشركتي الناشئة.',
                'location' => json_encode([
                    'address' => 'Los Angeles, CA',
                    'coordinates' => [
                        'lat' => 34.0522,
                        'lng' => -118.2437,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 200,
                'max_budget' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم تطبيق جوال',
                'description' => 'أريد تصميم واجهة مستخدم لتطبيق جوال في مجال التوصيل مع تجربة مستخدم سلسة وجذابة.',
                'location' => json_encode([
                    'address' => 'Miami, FL',
                    'coordinates' => [
                        'lat' => 25.7617,
                        'lng' => -80.1918,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'in_progress',
                'min_budget' => 800,
                'max_budget' => 1500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'ترجمة وثائق قانونية',
                'description' => 'أحتاج ترجمة مجموعة من الوثائق القانونية من الإنجليزية إلى العربية بدقة عالية.',
                'location' => json_encode([
                    'address' => 'Houston, TX',
                    'coordinates' => [
                        'lat' => 29.7604,
                        'lng' => -95.3698,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 300,
                'max_budget' => 600,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم هوية بصرية كاملة',
                'description' => 'أريد تصميم هوية بصرية كاملة لمطعمي الجديد تشمل الشعار والألوان والخطوط وتصميم القوائم.',
                'location' => json_encode([
                    'address' => 'Phoenix, AZ',
                    'coordinates' => [
                        'lat' => 33.4484,
                        'lng' => -112.0740,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 400,
                'max_budget' => 800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تطوير نظام إدارة المخزون',
                'description' => 'أحتاج تطوير نظام إدارة مخزون متكامل لشركتي مع إمكانية التتبع والتقارير التفصيلية.',
                'location' => json_encode([
                    'address' => 'Philadelphia, PA',
                    'coordinates' => [
                        'lat' => 39.9526,
                        'lng' => -75.1652,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'completed',
                'min_budget' => 2000,
                'max_budget' => 4000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصوير فيديو دعائي',
                'description' => 'أريد تصوير فيديو دعائي قصير لخدماتي المهنية يكون مناسب لمواقع التواصل الاجتماعي.',
                'location' => json_encode([
                    'address' => 'San Antonio, TX',
                    'coordinates' => [
                        'lat' => 29.4241,
                        'lng' => -98.4936,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 500,
                'max_budget' => 1000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'إعداد حملة تسويقية رقمية',
                'description' => 'أحتاج خبير تسويق رقمي لإعداد حملة إعلانية شاملة على جوجل وفيسبوك لزيادة المبيعات.',
                'location' => json_encode([
                    'address' => 'San Diego, CA',
                    'coordinates' => [
                        'lat' => 32.7157,
                        'lng' => -117.1611,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 600,
                'max_budget' => 1200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'كتابة خطة عمل',
                'description' => 'أريد كاتب متخصص لإعداد خطة عمل شاملة لمشروعي التجاري الجديد تشمل دراسة السوق والتوقعات المالية.',
                'location' => json_encode([
                    'address' => 'Dallas, TX',
                    'coordinates' => [
                        'lat' => 32.7767,
                        'lng' => -96.7970,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'in_progress',
                'min_budget' => 400,
                'max_budget' => 800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم كتالوج منتجات',
                'description' => 'أحتاج تصميم كتالوج منتجات عصري وجذاب يعرض منتجاتي بطريقة احترافية للطباعة والعرض الرقمي.',
                'location' => json_encode([
                    'address' => 'San Jose, CA',
                    'coordinates' => [
                        'lat' => 37.3382,
                        'lng' => -121.8863,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 250,
                'max_budget' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تطوير تطبيق إدارة المهام',
                'description' => 'أريد تطوير تطبيق بسيط لإدارة المهام والمشاريع يعمل على الهاتف والحاسوب.',
                'location' => json_encode([
                    'address' => 'Austin, TX',
                    'coordinates' => [
                        'lat' => 30.2672,
                        'lng' => -97.7431,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 1000,
                'max_budget' => 2000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تحسين محركات البحث',
                'description' => 'أحتاج خبير SEO لتحسين موقعي الإلكتروني وزيادة ظهوره في نتائج البحث الأولى.',
                'location' => json_encode([
                    'address' => 'Jacksonville, FL',
                    'coordinates' => [
                        'lat' => 30.3322,
                        'lng' => -81.6557,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 300,
                'max_budget' => 700,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم منشورات وسائل التواصل',
                'description' => 'أريد مصمم لإنشاء منشورات جذابة ومبدعة لحساباتي على وسائل التواصل الاجتماعي.',
                'location' => json_encode([
                    'address' => 'Fort Worth, TX',
                    'coordinates' => [
                        'lat' => 32.7555,
                        'lng' => -97.3308,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'completed',
                'min_budget' => 150,
                'max_budget' => 350,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'برمجة متجر إلكتروني',
                'description' => 'أحتاج مطور لبرمجة متجر إلكتروني متكامل مع نظام دفع آمن وإدارة المخزون والطلبات.',
                'location' => json_encode([
                    'address' => 'Columbus, OH',
                    'coordinates' => [
                        'lat' => 39.9612,
                        'lng' => -82.9988,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 2500,
                'max_budget' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم عرض تقديمي',
                'description' => 'أريد تصميم عرض تقديمي احترافي لشركتي يعرض خدماتنا وإنجازاتنا بطريقة مقنعة.',
                'location' => json_encode([
                    'address' => 'Charlotte, NC',
                    'coordinates' => [
                        'lat' => 35.2271,
                        'lng' => -80.8431,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'in_progress',
                'min_budget' => 100,
                'max_budget' => 250,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تطوير نظام حجوزات',
                'description' => 'أحتاج تطوير نظام حجوزات أونلاين لصالوني التجميلي مع إمكانية اختيار الوقت والخدمة والدفع.',
                'location' => json_encode([
                    'address' => 'San Francisco, CA',
                    'coordinates' => [
                        'lat' => 37.7749,
                        'lng' => -122.4194,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 1200,
                'max_budget' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'كتابة سيناريو فيديو',
                'description' => 'أريد كاتب محتوى لكتابة سيناريو فيديو تعليمي عن خدماتي المهنية بأسلوب شيق وجذاب.',
                'location' => json_encode([
                    'address' => 'Indianapolis, IN',
                    'coordinates' => [
                        'lat' => 39.7684,
                        'lng' => -86.1581,
                    ],
                ]),
                'is_location_available' => false,
                'status' => 'open_for_offers',
                'min_budget' => 200,
                'max_budget' => 400,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تصميم تطبيق الواقع المعزز',
                'description' => 'أحتاج مطور متخصص لتطوير تطبيق واقع معزز يساعد العملاء على رؤية المنتجات في بيئتهم الحقيقية.',
                'location' => json_encode([
                    'address' => 'Seattle, WA',
                    'coordinates' => [
                        'lat' => 47.6062,
                        'lng' => -122.3321,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'open_for_offers',
                'min_budget' => 3000,
                'max_budget' => 6000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'إعداد نظام إدارة علاقات العملاء',
                'description' => 'أريد تطوير نظام CRM مخصص لإدارة عملائي وتتبع المبيعات والمتابعات بطريقة فعالة.',
                'location' => json_encode([
                    'address' => 'Denver, CO',
                    'coordinates' => [
                        'lat' => 39.7392,
                        'lng' => -104.9903,
                    ],
                ]),
                'is_location_available' => true,
                'status' => 'completed',
                'min_budget' => 1800,
                'max_budget' => 3500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];


        foreach ($ordersData as $orderData) {
            $randomImage = $imagesArray[array_rand($imagesArray)];
            $randomImages = collect($imagesArray)->random(3)->values();
            $imageUrl = 'http://127.0.0.1:8000/' . $path . '/' . $randomImage;

            $order = Order::create([
                'title' => $orderData['title'],
                'description' => $orderData['description'],
                'image' => $imageUrl,
                'location' => $orderData['location'] ? $orderData['location'] : null,
                'is_location_available' => $orderData['is_location_available'],
                'status' => $orderData['status'],
                'min_budget' => $orderData['min_budget'],
                'max_budget' => $orderData['max_budget'],
                'category_id' => $categoriesIds[array_rand($categoriesIds)],
                'user_id' => $usersIds[array_rand($usersIds)],
                'provider_id' => $possibleProviders[array_rand($possibleProviders)],
                'is_physical' => [1, 0][array_rand([1, 0])],
                'deadline' => [14, 20, 30, 40, 50, 10][array_rand([14, 20, 30, 40, 50, 10])],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($randomImages as $imgName) {
                $randomImage = $imagesArray[array_rand($imagesArray)];
                $imageUrl = 'http://127.0.0.1:8000/' . $path . '/' . $randomImage;

                OrderImage::create([
                    'order_id' => $order->id,
                    'image' => $imageUrl,
                ]);
            }


            foreach ($randomImages as $imgName) {
                $randomTechnologyId = $technologies_used_ids[array_rand($technologies_used_ids)];

                DB::table('required_skills')->insert([
                    'order_id' => $order->id,
                    'technology_id' => $randomTechnologyId,
                ]);
            }


            foreach ($randomImages as $imgName) {
                $keywords_id = $keywords_ids[array_rand($keywords_ids)];

                DB::table('order_tags')->insert([
                    'order_id' => $order->id,
                    'keyword_id' => $keywords_id,
                ]);
            }


            foreach (range(1, rand(1, 3)) as $i) {
                $additionalTypes = ['file', 'pdf', 'text'];
                $type = $faker->randomElement($additionalTypes);

                $filePath = match ($type) {
                    'file' => 'http://127.0.0.1:8000/files/sample-' . rand(1, 5) . '.zip',
                    'pdf' => 'http://127.0.0.1:8000/files/sample-' . rand(1, 5) . '.pdf',
                    'text' => null,
                };

                DB::table('order_additionals_detailes')->insert([
                    'additional_type' => $type,
                    'title' => $faker->sentence(3),
                    'description' => $faker->paragraph(2),
                    'file_path' => $filePath,
                    'order_id' => $order->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }


            foreach (range(1, 10) as $i) {
                DB::table('proposals')->insert([
                    'order_id' => $order->id,
                    'user_id' => $faker->randomElement($providerIds),
                    'description' => $faker->paragraph(2),
                    'price' => $faker->numberBetween(50, 1000),
                    'delivery_time' => $faker->numberBetween(1, 30), // بالأيام
                    'status' => $faker->randomElement(['pending', 'accepted', 'rejected']),
                    'decision_at' => now()->addDays($faker->numberBetween(1, 10)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }


        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
