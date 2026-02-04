<?php

namespace App\Http\Controllers; // <-- Must match the directory structure

use App\Domain\Orderus;
use App\Http\Controllers\Controller;
use App\Domain\Kratos;
use App\Domain\WildMonster;
use App\Service\Battle;
use Illuminate\Http\JsonResponse;

class BattleController extends Controller
{
    public function startBattle(): JsonResponse
    {
        // 1. Instantiate the characters (this is where initial stats are generated)
        $hero = new Kratos();
        $enemy = new WildMonster();

        // 2. Run the battle service
        $battleService = new Battle($hero, $enemy);
        $results = $battleService->startBattle(); // Returns an array

        // 3. Return the array wrapped in Laravel's JSON response helper
        return response()->json($results);
    }
}
