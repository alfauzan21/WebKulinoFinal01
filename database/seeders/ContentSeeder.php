<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;

class ContentSeeder extends Seeder
{
    public function run()
    {
        // 1. Categories
        $categories = [
            ['id' => 'accessories', 'name' => 'Aksesoris', 'code' => '#CAT-AX', 'dot_color' => 'bg-indigo-400'],
            ['id' => 'boardgame', 'name' => 'Board Game', 'code' => '#CAT-BG', 'dot_color' => 'bg-blue-400'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['id' => $cat['id']], $cat);
        }

        // 2. Games
        $games = [
            [
                'title' => 'Kulino Arena',
                'description' => 'Multiplayer battle arena dengan reward KHC setiap match.',
                'thumbnail' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&auto=format&fit=crop',
                'status' => 'Live',
                'status_color' => 'bg-green-400',
                'mode' => 'PvP',
                'reward' => '50-500 KHC'
            ],
            [
                'title' => 'Crypto Dungeon',
                'description' => 'Roguelike adventure dengan NFT loot drops.',
                'thumbnail' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=600&auto=format&fit=crop',
                'status' => 'Live',
                'status_color' => 'bg-green-400',
                'mode' => 'PvE',
                'reward' => '100-1K KHC'
            ],
            [
                'title' => 'Party Royale',
                'description' => 'Casual party game untuk komunitas Kulino.',
                'thumbnail' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=600&auto=format&fit=crop',
                'status' => 'Beta',
                'status_color' => 'bg-yellow-400',
                'mode' => 'Party',
                'reward' => '20-200 KHC'
            ],
            [
                'title' => 'Tower Defense X',
                'description' => 'Strategy tower defense dengan blockchain rewards.',
                'thumbnail' => 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?w=600&auto=format&fit=crop',
                'status' => 'Live',
                'status_color' => 'bg-green-400',
                'mode' => 'Strategy',
                'reward' => '80-800 KHC'
            ],
            [
                'title' => 'Racing League',
                'description' => 'Competitive racing dengan NFT vehicles.',
                'thumbnail' => 'https://images.unsplash.com/photo-1511882150382-421056c89033?w=600&auto=format&fit=crop',
                'status' => 'Coming',
                'status_color' => 'bg-slate-400',
                'mode' => 'Racing',
                'reward' => 'TBA'
            ],
            [
                'title' => 'Card Masters',
                'description' => 'Trading card game dengan NFT deck building.',
                'thumbnail' => 'https://images.unsplash.com/photo-1518331647614-7a1f04cd34cf?w=600&auto=format&fit=crop',
                'status' => 'Beta',
                'status_color' => 'bg-yellow-400',
                'mode' => 'TCG',
                'reward' => '30-300 KHC'
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }

        // 3. Products
        $products = [
            [
                'name' => 'Kulino Hoodie Premium',
                'description' => 'Hoodie katun premium dengan logo Kulino House emboss 3D.',
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&auto=format&fit=crop',
                'category_id' => 'accessories',
                'price_khc' => 250,
                'price_usd' => 12.5,
                'is_kulino_merch' => true,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
            [
                'name' => 'KHC Cap Limited',
                'description' => 'Topi snapback edisi terbatas dengan patch metalik.',
                'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=600&auto=format&fit=crop',
                'category_id' => 'accessories',
                'price_khc' => 120,
                'price_usd' => 6,
                'is_kulino_merch' => true,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
            [
                'name' => 'Kulino Strategy Board',
                'description' => 'Board game eksklusif Kulino House dengan mekanik crypto-themed.',
                'image' => 'https://images.unsplash.com/photo-1606167668584-78701c57f13d?w=600&auto=format&fit=crop',
                'category_id' => 'boardgame',
                'price_khc' => 800,
                'price_usd' => 40,
                'is_kulino_merch' => false,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
            [
                'name' => 'Kulino Tote Bag',
                'description' => 'Canvas tote bag dengan print grafis Kulino House.',
                'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=600&auto=format&fit=crop',
                'category_id' => 'accessories',
                'price_khc' => 80,
                'price_usd' => 4,
                'is_kulino_merch' => true,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
            [
                'name' => 'Crypto Quest Cards',
                'description' => 'Trading card game dengan 200+ kartu unik bertema blockchain.',
                'image' => 'https://images.unsplash.com/photo-1606167668584-78701c57f13d?w=600&auto=format&fit=crop',
                'category_id' => 'boardgame',
                'price_khc' => 450,
                'price_usd' => 22.5,
                'is_kulino_merch' => false,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
            [
                'name' => 'Kulino Mousepad XL',
                'description' => 'Gaming mousepad ukuran XL dengan desain eksklusif Kulino.',
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=600&auto=format&fit=crop',
                'category_id' => 'accessories',
                'price_khc' => 150,
                'price_usd' => 7.5,
                'is_kulino_merch' => true,
                'image_ratio_class' => 'aspect-square object-cover'
            ],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        // 4. Articles
        $articles = [
            [
                'tag' => 'SEASON UPDATE',
                'title' => 'Season 3 Launch: New Rewards & Challenges',
                'excerpt' => 'Season baru dimulai dengan total prize pool 100K KHC dan exclusive NFTs.',
                'published_at' => now()->subDays(2),
            ],
            [
                'tag' => 'MERCH DROP',
                'title' => 'Limited Hoodie Collection Now Available',
                'excerpt' => 'Koleksi hoodie premium edisi terbatas hanya 500 pcs. First come first served!',
                'published_at' => now()->subDays(5),
            ],
            [
                'tag' => 'PARTNERSHIP',
                'title' => 'Kulino Partners with Magic Eden',
                'excerpt' => 'Official partnership untuk marketplace NFT dan exclusive drops.',
                'published_at' => now()->subWeeks(1),
            ],
        ];

        foreach ($articles as $art) {
            Article::create($art);
        }
    }
}
