<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('index');
Route::post('/', [GameController::class, 'store'])->name('store');
Route::get('/{game}', [GameController::class, 'show'])
    ->whereNumber('game')
    ->missing(function () {
        return redirect()->route('index')->with('error', 'Invalid game. This game does not exist.');
    })
    ->name('show');
Route::post('/{game}/guess', [GameController::class, 'guess'])
    ->whereNumber('game')
    ->middleware('throttle:30,1')
    ->missing(function () {
        return redirect()->route('index')->with('error', 'Game not found.');
    })
    ->name('guess');
Route::post('/{game}/restart', [GameController::class, 'restart'])
    ->whereNumber('game')
    ->name('restart');    
