<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        DB::table('users')->truncate();

        $faker = Faker::create();
        $path = 'images/users'; // Folder inside public
        $fullpath = public_path($path);

        // Get images from public/images/users
        $images = scandir($fullpath);
        $imagesArray = array_filter($images, function ($image) {
            return in_array(pathinfo($image, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        });

        // Country options
        $countries = ['USA', 'UK', 'Germany', 'France', 'Italy', 'Canada', 'Spain', 'Egypt', 'Brazil', 'India'];

        foreach (range(1, 50) as $index) {
            $randomImage = $imagesArray[array_rand($imagesArray)];

            // Direct public URL (no Storage facade)
            $imageUrl = 'http://127.0.0.1:8000/' . $path . '/' . $randomImage;

            DB::table('users')->insert([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('asd'),
                'image' => $imageUrl,
                'account_type' => ['user', 'provider'][array_rand(['user', 'provider'])],
                'country' => $faker->randomElement($countries),
                'gender' => $faker->randomElement(['male', 'female']),
                'birth_date' => $faker->date('Y-m-d'),
                'phone' => $faker->phoneNumber,
                'rating' => rand(1, 5),
                // 'role' => $faker->randomElement(['admin', 'user']),
                'role' => 'user',
                'created_at' => $faker->dateTimeBetween('-1 years', 'now'),
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
