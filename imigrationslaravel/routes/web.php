<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/jogos/{id}', [GameController::class, 'search']);