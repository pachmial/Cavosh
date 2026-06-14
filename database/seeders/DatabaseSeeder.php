<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->insert([
            // FOOD
            ['name' => 'Nasi Goreng', 'category' => 'food', 'price' => 35000, 'description' => 'Nasi goreng spesial bumbu tradisional', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nugget & Kentang', 'category' => 'food', 'price' => 30000, 'description' => 'Nugget crispy dengan kentang goreng', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mie Bangladesh', 'category' => 'food', 'price' => 15000, 'description' => 'Mie pedas ala Bangladesh', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chocolate Banana', 'category' => 'food', 'price' => 32000, 'description' => 'Waffle pisang coklat premium', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],

            // DRINK
            ['name' => 'Caramel Macchiato', 'category' => 'drink', 'price' => 32000, 'description' => 'Espresso dengan susu dan karamel', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Americano', 'category' => 'drink', 'price' => 22000, 'description' => 'Espresso dengan air panas', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vanilla Latte', 'category' => 'drink', 'price' => 35000, 'description' => 'Latte dengan sirup vanilla premium', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dark Chocolate', 'category' => 'drink', 'price' => 35000, 'description' => 'Minuman coklat pekat berkualitas tinggi', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Matcha Latte', 'category' => 'drink', 'price' => 35000, 'description' => 'Matcha Jepang premium dengan susu oat', 'image' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
