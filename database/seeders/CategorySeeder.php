<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'MOBA',
                'slug' => 'moba',
            ],
            [
                'name' => 'Battle Royale',
                'slug' => 'battle-royale',
            ],
            [
                'name' => 'RPG',
                'slug' => 'rpg',
            ],
            [
                'name' => 'FPS',
                'slug' => 'fps',
            ],
            [
                'name' => 'PC/MOBILE',
                'slug' => 'pc-mobile',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
