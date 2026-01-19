<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::firstOrCreate(
            ['id' => 'aksesoris'],
            ['name' => 'Aksesoris', 'code' => 'ACC', 'dot_color' => 'bg-pink-400']
        );
        \App\Models\Category::firstOrCreate(
            ['id' => 'board-game'],
            ['name' => 'Board Game', 'code' => 'BG', 'dot_color' => 'bg-orange-400']
        );
    }
}
