<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    public function show($slug)
    {
        $game = Game::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();
        
        return view('game.show', compact('game'));
    }

    public function checkId(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'zone_id' => 'nullable',
            'game_slug' => 'required'
        ]);

        // Mock username response
        // In production, this would call an external API provider
        $mockUsernames = ['Sultan_TopUp', 'Pro_Player99', 'Mythic_Carry', 'TopGlobal_1', 'VocaUser_2024'];
        $randomName = $mockUsernames[array_rand($mockUsernames)];

        return response()->json([
            'status' => 'success',
            'username' => $randomName
        ]);
    }
}
