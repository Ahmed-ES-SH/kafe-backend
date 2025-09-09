<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        Tag::truncate();

        $tags = [
            ['title_en' => 'Health', 'title_ar' => 'الصحة'],
            ['title_en' => 'Science', 'title_ar' => 'العلوم'],
            ['title_en' => 'Technology', 'title_ar' => 'التكنولوجيا'],
            ['title_en' => 'Education', 'title_ar' => 'التعليم'],
            ['title_en' => 'Design', 'title_ar' => 'التصميم'],
            ['title_en' => 'Laravel', 'title_ar' => 'لارافيل'],
            ['title_en' => 'Medicine', 'title_ar' => 'الطب'],
            ['title_en' => 'AI', 'title_ar' => 'الذكاء الاصطناعي'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
