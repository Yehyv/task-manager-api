<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
    [
        'name' => 'Work',
        'color' => '#FF5733',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/1995/1995574.png',
        'image_filter' => 'none',
        'image_seed_offset' => 10,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Personal',
        'color' => '#33C1FF',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/747/747376.png',
        'image_filter' => 'grayscale',
        'image_seed_offset' => 25,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Fitness',
        'color' => '#28A745',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2964/2964514.png',
        'image_filter' => 'blur',
        'image_seed_offset' => 7,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Health',
        'color' => '#FF9F1C',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2965/2965567.png',
        'image_filter' => 'none',
        'image_seed_offset' => 15,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Education',
        'color' => '#6C63FF',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/906/906175.png',
        'image_filter' => 'none',
        'image_seed_offset' => 30,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Shopping',
        'color' => '#FF6F61',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/3523/3523063.png',
        'image_filter' => 'grayscale',
        'image_seed_offset' => 4,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Finance',
        'color' => '#2E8B57',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2331/2331943.png',
        'image_filter' => 'none',
        'image_seed_offset' => 12,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Travel',
        'color' => '#00A8E8',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/201/201623.png',
        'image_filter' => 'blur',
        'image_seed_offset' => 9,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Home',
        'color' => '#A0522D',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/1946/1946433.png',
        'image_filter' => 'none',
        'image_seed_offset' => 14,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Creativity',
        'color' => '#FF007F',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2907/2907253.png',
        'image_filter' => 'none',
        'image_seed_offset' => 40,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Social',
        'color' => '#00C49A',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/1384/1384063.png',
        'image_filter' => 'grayscale',
        'image_seed_offset' => 18,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Errands',
        'color' => '#FFB400',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2910/2910013.png',
        'image_filter' => 'none',
        'image_seed_offset' => 5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Hobbies',
        'color' => '#8A2BE2',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/3075/3075977.png',
        'image_filter' => 'none',
        'image_seed_offset' => 17,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Mindfulness',
        'color' => '#00A86B',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2913/2913139.png',
        'image_filter' => 'blur',
        'image_seed_offset' => 11,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Others',
        'color' => '#9E9E9E',
        'icon_url' => 'https://cdn-icons-png.flaticon.com/512/1828/1828961.png',
        'image_filter' => 'none',
        'image_seed_offset' => 2,
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
    }
}
