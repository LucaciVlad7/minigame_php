<?php

use App\Http\Controllers\BattleController; // <-- MUST BE PRESENT
use Illuminate\Support\Facades\Route;

Route::post('/start-battle', [BattleController::class, 'startBattle']);
