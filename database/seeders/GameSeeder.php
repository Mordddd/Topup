<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Category;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'description' => 'Top up Diamond Mobile Legends dengan harga termurah dan proses tercepat!',
                'image_url' => 'images/games/mobile-legends.png',
                'category_id' => Category::where('slug', 'moba')->first()->id,
                'currency' => 'Diamond',
                'base_price' => 15000,
                'discount_percentage' => 10,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'description' => 'Top up UC PUBG Mobile murah, aman, dan cepat. Dapatkan UC untuk battle royale!',
                'image_url' => 'images/games/pubg.png',
                'category_id' => Category::where('slug', 'battle-royale')->first()->id,
                'currency' => 'UC',
                'base_price' => 18000,
                'discount_percentage' => 0,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'description' => 'Top up Genesis Crystal dan Blessing of Welkin Moon untuk adventure RPG terbaik!',
                'image_url' => 'images/games/genshin-impact.png',
                'category_id' => Category::where('slug', 'pc-mobile')->first()->id,
                'currency' => 'Genesis Crystal',
                'base_price' => 16000,
                'discount_percentage' => 5,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'description' => 'Top up Diamond Free Fire dengan harga terjangkau. Booyah!',
                'image_url' => 'images/games/free-fire.jpg',
                'category_id' => Category::where('slug', 'battle-royale')->first()->id,
                'currency' => 'Diamond',
                'base_price' => 10000,
                'discount_percentage' => 15,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'description' => 'Top up Valorant Points untuk skin dan battle pass premium!',
                'image_url' => 'images/games/valorant.jpg',
                'category_id' => Category::where('slug', 'fps')->first()->id,
                'currency' => 'VP',
                'base_price' => 25000,
                'discount_percentage' => 0,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Honkai Star Rail',
                'slug' => 'honkai-star-rail',
                'description' => 'Top up Oneiric Shard untuk gacha karakter terbaru!',
                'image_url' => 'images/games/honkai-star-rail.jpg',
                'category_id' => Category::where('slug', 'rpg')->first()->id,
                'currency' => 'Oneiric Shard',
                'base_price' => 16000,
                'discount_percentage' => 5,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Call of Duty Mobile',
                'slug' => 'call-of-duty-mobile',
                'description' => 'Top up CP Call of Duty Mobile untuk beli Battle Pass premium!',
                'image_url' => 'images/games/codm.jpg',
                'category_id' => Category::where('slug', 'fps')->first()->id,
                'currency' => 'CP',
                'base_price' => 15000,
                'discount_percentage' => 0,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Higgs Domino',
                'slug' => 'higgs-domino',
                'description' => 'Top up Koin Emas Higgs Domino Island termurah!',
                'image_url' => 'images/games/higgs-domino.jpg',
                'category_id' => Category::where('slug', 'pc-mobile')->first()->id,
                'currency' => 'Koin',
                'base_price' => 10000,
                'discount_percentage' => 5,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Ragnarok Origin',
                'slug' => 'ragnarok-origin',
                'description' => 'Top up Nyan Berry untuk petualangan di Midgard!',
                'image_url' => 'images/games/ragnarok.jpg',
                'category_id' => Category::where('slug', 'rpg')->first()->id,
                'currency' => 'Nyan Berry',
                'base_price' => 20000,
                'discount_percentage' => 10,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'League of Legends: WR',
                'slug' => 'wild-rift',
                'description' => 'Top up Wild Cores untuk skin champion favoritmu!',
                'image_url' => 'images/games/wild-rift.jpg',
                'category_id' => Category::where('slug', 'moba')->first()->id,
                'currency' => 'Wild Cores',
                'base_price' => 15000,
                'discount_percentage' => 0,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'EA FC Mobile',
                'slug' => 'fifa-mobile',
                'description' => 'Top up FC Points untuk bangun tim impianmu!',
                'image_url' => 'images/games/fifa.jpg',
                'category_id' => Category::where('slug', 'pc-mobile')->first()->id,
                'currency' => 'FC Points',
                'base_price' => 18000,
                'discount_percentage' => 0,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']], 
                $game
            );
        }
    }
}
