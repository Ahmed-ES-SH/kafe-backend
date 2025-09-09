<?php

namespace Database\Seeders;

use App\Models\ProviderProject;
use App\Models\ProviderProjectImage;
use App\Models\ProviderProjectKeyword;
use App\Models\ProviderProjectTechnology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProviderProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        DB::table('provider_projects')->truncate(); // Uncomment this if needed

        $path = 'images/providers-projects'; // Folder inside public
        $fullPath = public_path($path);

        // Get images from public/images/orders
        $images = scandir($fullPath);
        $imagesArray = array_filter($images, function ($image) {
            return in_array(strtolower(pathinfo($image, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        });

        $categoriesIds = DB::table('categories')->pluck('id')->toArray();
        $keywords = DB::table('keywords')->select('id', 'keyword')->get();
        $technologies_used_ids = DB::table('technologies_useds')->pluck('id')->toArray();
        $providerIds = DB::table('users')->where('account_type', 'provider')->pluck('id')->toArray();

        $projects = [
            [
                'title' => 'E-Commerce Website',
                'description' => 'A complete online shopping platform built with Laravel and Vue.js.',
                'likes_number' => 120,
                'views_number' => 3500,
            ],
            [
                'title' => 'Portfolio Website',
                'description' => 'A personal portfolio to showcase skills and previous projects.',
                'likes_number' => 75,
                'views_number' => 2100,
            ],
            [
                'title' => 'Restaurant App',
                'description' => 'An app to browse menus, place orders, and track delivery.',
                'likes_number' => 98,
                'views_number' => 2850,
            ],
            [
                'title' => 'Social Media Dashboard',
                'description' => 'A dashboard for monitoring and scheduling posts on multiple platforms.',
                'likes_number' => 150,
                'views_number' => 4100,
            ],
            [
                'title' => 'Online Course Platform',
                'description' => 'A platform where instructors can upload and sell courses.',
                'likes_number' => 134,
                'views_number' => 3600,
            ],
            [
                'title' => 'Booking System',
                'description' => 'System for booking appointments with real-time availability.',
                'likes_number' => 87,
                'views_number' => 2450,
            ],
            [
                'title' => 'News Aggregator',
                'description' => 'A web app that collects and displays news articles by category.',
                'likes_number' => 112,
                'views_number' => 3200,
            ],
            [
                'title' => 'Task Management App',
                'description' => 'A Kanban-style task tracker for teams and individuals.',
                'likes_number' => 99,
                'views_number' => 2780,
            ],
            [
                'title' => 'Real Estate Directory',
                'description' => 'A searchable listing of real estate properties with filters and maps.',
                'likes_number' => 141,
                'views_number' => 3980,
            ],
            [
                'title' => 'Fitness Tracker',
                'description' => 'Mobile-friendly app to track workouts, calories, and goals.',
                'likes_number' => 88,
                'views_number' => 2600,
            ],
        ];

        foreach ($projects as $projectData) {
            $randomImage = $imagesArray[array_rand($imagesArray)];
            $randomImages = collect($imagesArray)->random(3)->values();
            $imageUrl = 'http://127.0.0.1:8000/' . $path . '/' . $randomImage;

            $project = ProviderProject::create([
                'title' => $projectData['title'],
                'description' => $projectData['description'],
                'image' => $imageUrl,
                'likes_number' => $projectData['likes_number'],
                'views_number' => $projectData['views_number'],
                'category_id' => $categoriesIds[array_rand($categoriesIds)],
                'provider_id' => $providerIds[array_rand($providerIds)],
            ]);

            foreach ($randomImages as $imgName) {
                $randomImage = $imagesArray[array_rand($imagesArray)];
                $imageUrl = 'http://127.0.0.1:8000/' . $path . '/' . $randomImage;

                ProviderProjectImage::create([
                    'project_id' => $project->id,
                    'image' => $imageUrl,
                ]);
            }


            foreach ($randomImages as $imgName) {
                $randomTechnologyId = $technologies_used_ids[array_rand($technologies_used_ids)];

                ProviderProjectTechnology::create([
                    'project_id' => $project->id,
                    'technology_id' => $randomTechnologyId,
                ]);
            }


            foreach ($randomImages as $imgName) {
                $randomKeyword = $keywords->random();

                ProviderProjectKeyword::create([
                    'project_id' => $project->id,
                    'keyword' => $randomKeyword->keyword,
                ]);
            }
        }
    }
}
