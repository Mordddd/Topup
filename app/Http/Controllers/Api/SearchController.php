<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;

class SearchController extends Controller
{
    public function autocomplete(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $games = Game::where('is_active', true)
            ->where('name', 'LIKE', "{$query}%")
            ->with('category')
            ->limit(5)
            ->get()
            ->map(function ($game) {
                return [
                    'id' => $game->id,
                    'name' => $game->name,
                    'slug' => $game->slug,
                    'category' => $game->category->name,
                    'image' => asset($game->image_url),
                    'url' => route('game.show', $game->slug)
                ];
            });
        
        return response()->json($games);
    }
}
