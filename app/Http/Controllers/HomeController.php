<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        // Get featured games for promotional section
        $featuredGames = Game::where('is_featured', true)
            ->where('is_active', true)
            ->get();
        
        // Get all active games
        $query = Game::where('is_active', true);
        
        // Filter by category if provided
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Search by game name if provided
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }
        
        $games = $query->with('category')->get();
        
        return view('home', compact('games', 'categories', 'featuredGames'));
    }
}
