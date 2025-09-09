<?php

namespace Database\Seeders;

use App\Models\mainPages;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات السطر الأول
        $row1Data = [
            'column_1' => 'Find the Perfect Service',
            'column_2' => 'ابحث عن الخدمة المثالية',
            'column_3' => 'Online & Locally',
            'column_4' => 'أونلاين وداخل منطقتك',
            'column_5' => "Connect with talented freelancers worldwide and skilled professionals in your neighborhood. From digital services to hands-on local work, we've got you covered.",
            'column_6' => 'تواصل مع مستقلين موهوبين حول العالم ومحترفين مهرة في منطقتك. من الخدمات الرقمية إلى الأعمال الواقعية، نحن نوفر كل ما تحتاج.',
            'column_7' => 'http://127.0.0.1:8000/images/sections/hero_img_6861ac60bbdab.png',
        ];

        // إنشاء أو تحديث السطر الأول
        MainPages::updateOrCreate(['id' => 1], $row1Data);

        // بيانات السطر الثاني (steps)
        $steps = [
            [
                'column' => 'one',
                'iconName' => 'FaSearch',
                'title' => [
                    'en' => 'Browse Services',
                    'ar' => 'تصفح الخدمات',
                ],
                'description' => [
                    'en' => 'Explore thousands of services from talented freelancers and local professionals',
                    'ar' => 'استكشف آلاف الخدمات من المستقلين والمحترفين المحليين',
                ],
            ],
            [
                'column' => 'two',
                'iconName' => 'FaHandshake',
                'title' => [
                    'en' => 'Connect & Hire',
                    'ar' => 'تواصل وتوظيف',
                ],
                'description' => [
                    'en' => 'Chat with service providers, compare offers, and choose the perfect match',
                    'ar' => 'تحدث مع مقدمي الخدمات وقارن العروض واختر الأنسب',
                ],
            ],
            [
                'column' => 'three',
                'iconName' => 'FaCheckCircle',
                'title' => [
                    'en' => 'Get It Done',
                    'ar' => 'أنجز العمل',
                ],
                'description' => [
                    'en' => 'Collaborate securely and get your project completed on time and budget',
                    'ar' => 'تعاون بأمان وأتمم مشروعك في الوقت والميزانية المحددين',
                ],
            ],
        ];

        $row2Data = [];
        $columnIndex = 1;

        foreach ($steps as $step) {
            $row2Data["column_{$columnIndex}"] = $step['iconName'];
            $columnIndex++;

            $row2Data["column_{$columnIndex}"] = $step['title']['en'];
            $columnIndex++;

            $row2Data["column_{$columnIndex}"] = $step['title']['ar'];
            $columnIndex++;

            $row2Data["column_{$columnIndex}"] = $step['description']['en'];
            $columnIndex++;

            $row2Data["column_{$columnIndex}"] = $step['description']['ar'];
            $columnIndex++;
        }

        // إنشاء أو تحديث السطر الثاني
        mainPages::updateOrCreate(['id' => 2], $row2Data);
    }
}
