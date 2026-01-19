<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $games = Game::all();
        $categories = Category::all();
        $products = Product::with('images')->get();
        $news = Article::orderBy('published_at', 'desc')->take(3)->get();

        // Transform to match JS camelCase expectations
        $gamesData = $games->map(function ($g) {
            return [
                'id' => $g->id,
                'title' => $g->title,
                'description' => $g->description,
                'thumbnail' => $g->thumbnail,
                'status' => $g->status,
                'statusColor' => $g->status_color,
                'mode' => $g->mode,
                'reward' => $g->reward
            ];
        });

        $categoriesData = $categories->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'code' => $c->code,
                'dot' => $c->dot_color
            ];
        });

        $productsData = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'description' => $p->description,
                'image' => $p->image, // Main thumbnail
                'images' => $p->images->pluck('image_path')->prepend($p->image)->values(), // All images including thumbnail
                'category_id' => $p->category_id,
                'price_khc' => $p->price_khc,
                'price_usd' => (float)$p->price_usd,
                'isKulinoMerch' => (bool)$p->is_kulino_merch,
                'imageRatioClass' => $p->image_ratio_class
            ];
        });

        $newsData = $news->map(function ($n) {
            return [
                'id' => $n->id,
                'tag' => $n->tag,
                'title' => $n->title,
                'excerpt' => $n->excerpt,
                'date' => $n->published_at->diffForHumans()
            ];
        });

        return view('home', compact('gamesData', 'categoriesData', 'productsData', 'newsData'));
    }
}
